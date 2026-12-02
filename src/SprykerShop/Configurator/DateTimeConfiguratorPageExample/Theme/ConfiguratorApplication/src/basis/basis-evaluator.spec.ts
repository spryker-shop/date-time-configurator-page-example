import { describe, expect, it } from 'vitest';
import seawaterDesalinationSkid from '../../../../../../../../resources/configurable-product/seawater-desalination-skid.basis.json';
import basisSchema from '../../../../../../../../resources/configurable-product/basis-v1.schema.json';
import { Basis, Selection } from './configuration-document';
import {
    AvailabilityLimitOffer,
    PriceContext,
    SUPPORTED_RULE_TYPES,
    buildDisplayData,
    getAvailabilityLimitOffers,
    getAvailableQuantity,
    getDefaultSelection,
    getMissingRequiredGroups,
    getUnavailabilityReasons,
    getUnitPrice,
    getVolumePriceOffers,
    isSelectionComplete,
    sanitizeSelection,
} from './basis-evaluator';

const SEAWATER_DESALINATION_SKID = seawaterDesalinationSkid as unknown as Basis;

const GROSS_EUR_CONTEXT: PriceContext = {
    currency: 'EUR',
    priceMode: 'GROSS_MODE',
    quantity: 1,
    baseGrossPrice: 1245000,
    baseNetPrice: 1046218,
};

const REQUIRE_RULE_BASIS = {
    schemaVersion: '1.0',
    defaultLocale: 'en_US',
    product: { name: { en_US: 'Pump' } },
    currencies: ['EUR'],
    priceUnit: 'cent',
    groups: [
        {
            key: 'motor',
            label: { en_US: 'Motor' },
            type: 'single_select',
            required: true,
            default: 'standard',
            options: [
                { key: 'standard', label: { en_US: 'Standard' }, price: { EUR: { GROSS_MODE: 0, NET_MODE: 0 } } },
                { key: 'atex', label: { en_US: 'ATEX' }, price: { EUR: { GROSS_MODE: 50000, NET_MODE: 42017 } } },
            ],
        },
        {
            key: 'housing',
            label: { en_US: 'Housing' },
            type: 'single_select',
            required: true,
            default: 'cast_iron',
            options: [
                { key: 'cast_iron', label: { en_US: 'Cast iron' }, price: { EUR: { GROSS_MODE: 0, NET_MODE: 0 } } },
                {
                    key: 'stainless',
                    label: { en_US: 'Stainless' },
                    price: { EUR: { GROSS_MODE: 20000, NET_MODE: 16807 } },
                },
            ],
        },
        {
            key: 'coating',
            label: { en_US: 'Coating' },
            type: 'single_select',
            required: false,
            options: [
                { key: 'epoxy', label: { en_US: 'Epoxy' }, price: { EUR: { GROSS_MODE: 5000, NET_MODE: 4202 } } },
            ],
        },
    ],
    rules: [
        {
            id: 'R01',
            type: 'require',
            description: 'ATEX motors need a stainless housing',
            if: { group: 'motor', options: ['atex'], message: { en_US: 'Needs a stainless housing' } },
            then: { group: 'housing', options: ['stainless'], message: { en_US: 'Not available with an ATEX motor' } },
        },
    ],
} as unknown as Basis;

const NO_SURCHARGE = { EUR: { GROSS_MODE: 0, NET_MODE: 0 } };

function createConflictingPartsBasis(conflictingPartCount: number): Basis {
    const parts = Array.from({ length: conflictingPartCount }, (_, index) => ({
        key: `part${index}`,
        label: { en_US: `Part ${index}` },
        type: 'single_select',
        required: true,
        default: 'standard',
        options: [
            { key: 'standard', label: { en_US: 'Standard' }, price: NO_SURCHARGE },
            { key: 'sold_out', label: { en_US: 'Sold out' }, price: NO_SURCHARGE, availableQuantity: 0 },
            { key: 'compatible', label: { en_US: 'Compatible' }, price: NO_SURCHARGE },
        ],
    }));

    return {
        schemaVersion: '1.0',
        defaultLocale: 'en_US',
        product: { name: { en_US: 'Pump' } },
        currencies: ['EUR'],
        priceUnit: 'cent',
        groups: [
            {
                key: 'edition',
                label: { en_US: 'Edition' },
                type: 'single_select',
                required: true,
                default: 'standard',
                options: [
                    { key: 'standard', label: { en_US: 'Standard' }, price: NO_SURCHARGE },
                    { key: 'limited', label: { en_US: 'Limited' }, price: NO_SURCHARGE, availableQuantity: 2 },
                    { key: 'sold_out', label: { en_US: 'Sold out' }, price: NO_SURCHARGE, availableQuantity: 0 },
                ],
            },
            ...parts,
        ],
        rules: parts.map((part, index) => ({
            id: `R0${index}`,
            type: 'exclude',
            if: { group: 'edition', options: ['limited'] },
            then: { group: part.key, options: ['standard'] },
        })),
    } as unknown as Basis;
}

function getOfferedLimits(offers: AvailabilityLimitOffer[]): string[] {
    return offers.map((offer) => `${offer.optionKey}: ${offer.availableQuantity}`);
}

function getUnavailableOptionKeys(basis: Basis, selection: Selection): Record<string, string[]> {
    const unavailableOptionKeys: Record<string, string[]> = {};

    for (const group of basis.groups) {
        const optionKeys = group.options
            .filter((option) => getUnavailabilityReasons(basis, selection, group.key, option.key, 'en_US').length > 0)
            .map((option) => option.key);

        if (optionKeys.length > 0) {
            unavailableOptionKeys[group.key] = optionKeys;
        }
    }

    return unavailableOptionKeys;
}

function selectFromDefaults(basis: Basis, selection: Selection): Selection {
    return { ...getDefaultSelection(basis), ...selection };
}

describe('basis evaluator with the Seawater Desalination Skid', () => {
    const defaults = getDefaultSelection(SEAWATER_DESALINATION_SKID);
    const fullyAutomaticDn65At200 = selectFromDefaults(SEAWATER_DESALINATION_SKID, {
        control: 'fully_automatic',
        inlet: 'DN65',
        flowRate: '200',
    });
    const withReverseOsmosis = { ...fullyAutomaticDn65At200, filtration: 'reverse_osmosis' };

    it('selects the default option of every group', () => {
        expect(defaults).toEqual({
            flowRate: '5',
            filtration: 'sediment',
            tank: 'ss304',
            control: 'manual',
            inlet: 'DN25',
            power: '230v',
        });
    });

    it('makes the options unavailable that a rule excludes together with the defaults', () => {
        expect(getUnavailableOptionKeys(SEAWATER_DESALINATION_SKID, defaults)).toEqual({
            flowRate: ['100', '120', '150', '175', '200', '250', '300', '350', '400', '450', '500', '600', '750'],
            filtration: ['reverse_osmosis', 'nanofiltration'],
            tank: ['duplex', 'titanium'],
            control: ['scada'],
            inlet: ['DN150', 'DN200', 'DN250', 'DN300'],
            power: ['690v'],
        });
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, GROSS_EUR_CONTEXT)).toBe(1245000);
    });

    it('makes the options unavailable that Fully Automatic, DN65 and 200 m³/h exclude', () => {
        expect(getUnavailableOptionKeys(SEAWATER_DESALINATION_SKID, fullyAutomaticDn65At200)).toEqual({
            tank: ['frp', 'titanium'],
            control: ['manual'],
            inlet: ['DN25', 'DN32', 'DN40', 'DN50'],
        });
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, fullyAutomaticDn65At200, GROSS_EUR_CONTEXT)).toBe(1845000);
    });

    it('also makes Carbon Steel Lined unavailable after adding Reverse Osmosis', () => {
        expect(getUnavailableOptionKeys(SEAWATER_DESALINATION_SKID, withReverseOsmosis)).toEqual({
            tank: ['frp', 'carbon_steel_lined', 'titanium'],
            control: ['manual'],
            inlet: ['DN25', 'DN32', 'DN40', 'DN50'],
        });
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, withReverseOsmosis, GROSS_EUR_CONTEXT)).toBe(2165000);
    });

    it('explains an unavailable option with the message of its own side of the rule', () => {
        const rule = SEAWATER_DESALINATION_SKID.rules.find((candidate) => candidate.id === 'R04');

        expect(
            getUnavailabilityReasons(SEAWATER_DESALINATION_SKID, defaults, 'flowRate', '200', 'en_US'),
        ).toContainEqual(expect.objectContaining({ ruleId: 'R04', message: rule.if.message.en_US }));
        expect(
            getUnavailabilityReasons(SEAWATER_DESALINATION_SKID, fullyAutomaticDn65At200, 'control', 'manual', 'de_DE'),
        ).toEqual([expect.objectContaining({ ruleId: 'R04', message: rule.then.message.de_DE })]);
    });

    it('uses the volume price of the default selection from the quantity of its tiers', () => {
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, { ...GROSS_EUR_CONTEXT, quantity: 2 })).toBe(1245000);
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, { ...GROSS_EUR_CONTEXT, quantity: 3 })).toBe(1195000);
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, { ...GROSS_EUR_CONTEXT, quantity: 5 })).toBe(1145000);
    });

    it('offers each configuration with volume prices at the lowest unit price of its tiers', () => {
        expect(getVolumePriceOffers(SEAWATER_DESALINATION_SKID, GROSS_EUR_CONTEXT)).toEqual([
            { selection: defaults, quantity: 5, price: 1145000 },
            {
                selection: {
                    flowRate: '200',
                    filtration: 'reverse_osmosis',
                    tank: 'ss316l',
                    control: 'fully_automatic',
                    inlet: 'DN65',
                    power: '400v',
                },
                quantity: 4,
                price: 2175000,
            },
        ]);
        expect(
            getVolumePriceOffers(SEAWATER_DESALINATION_SKID, {
                ...GROSS_EUR_CONTEXT,
                currency: 'CHF',
                priceMode: 'NET_MODE',
            }),
        ).toEqual([
            expect.objectContaining({ quantity: 5, price: 918487 }),
            expect.objectContaining({ quantity: 4, price: 1745378 }),
        ]);
    });

    it('limits the available quantity to the lowest limit of the selected options in the store', () => {
        expect(getAvailableQuantity(SEAWATER_DESALINATION_SKID, defaults, 'DE')).toBeNull();
        expect(getAvailableQuantity(SEAWATER_DESALINATION_SKID, { ...defaults, tank: 'titanium' }, 'DE')).toBe(2);
        expect(getAvailableQuantity(SEAWATER_DESALINATION_SKID, { ...defaults, control: 'scada' }, 'DE')).toBe(3);
        expect(getAvailableQuantity(SEAWATER_DESALINATION_SKID, { ...defaults, control: 'scada' }, 'AT')).toBe(1);
        expect(getAvailableQuantity(SEAWATER_DESALINATION_SKID, { ...defaults, control: 'scada' }, 'US')).toBeNull();
        expect(
            getAvailableQuantity(SEAWATER_DESALINATION_SKID, { ...defaults, control: 'scada', tank: 'titanium' }, 'AT'),
        ).toBe(1);
    });

    it('offers each limited option of the store with the fewest changes of other groups that keep the rules', () => {
        expect(getAvailabilityLimitOffers(SEAWATER_DESALINATION_SKID, defaults, 'DE')).toEqual([
            {
                groupKey: 'flowRate',
                optionKey: '750',
                otherGroupChanges: { control: 'semi_automatic', inlet: 'DN65' },
                availableQuantity: 1,
            },
            { groupKey: 'tank', optionKey: 'duplex', otherGroupChanges: { flowRate: '20' }, availableQuantity: 5 },
            {
                groupKey: 'tank',
                optionKey: 'titanium',
                otherGroupChanges: { flowRate: '20', power: '400v' },
                availableQuantity: 2,
            },
            { groupKey: 'control', optionKey: 'scada', otherGroupChanges: { flowRate: '20' }, availableQuantity: 3 },
        ]);
    });

    it('offers the limited options with the limits of the store only', () => {
        expect(getOfferedLimits(getAvailabilityLimitOffers(SEAWATER_DESALINATION_SKID, defaults, 'AT'))).toEqual([
            '750: 1',
            'duplex: 5',
            'titanium: 2',
            'scada: 1',
        ]);
        expect(getOfferedLimits(getAvailabilityLimitOffers(SEAWATER_DESALINATION_SKID, defaults, 'US'))).toEqual([
            '750: 1',
            'duplex: 5',
            'titanium: 2',
        ]);
    });

    it('builds the display data of the selection in every locale of the labels, the default locale first', () => {
        const displayData = buildDisplayData(SEAWATER_DESALINATION_SKID, defaults);

        expect(Object.keys(displayData)).toEqual(['en_US', 'de_DE']);
        expect(displayData).toEqual({
            en_US: {
                'Flow Rate (m³/h)': '5 m³/h',
                'Filtration Type': 'Sediment',
                'Vessel Material': 'Stainless Steel 304',
                'Control System': 'Manual',
                'Intake Connection (DN)': 'DN25',
                'Power Supply': '230V / 50Hz',
            },
            de_DE: {
                'Durchflussrate (m³/h)': '5 m³/h',
                Filtrationsart: 'Sediment',
                Behältermaterial: 'Edelstahl 304',
                Steuerung: 'Manuell',
                'Zulaufanschluss (DN)': 'DN25',
                Stromversorgung: '230V / 50Hz',
            },
        });
    });

    it('takes the price of the basis without a catalog price of the buyer', () => {
        const context = { ...GROSS_EUR_CONTEXT, baseGrossPrice: null, baseNetPrice: null };

        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, context)).toBe(1245000);
        expect(getUnitPrice(SEAWATER_DESALINATION_SKID, defaults, { ...context, priceMode: 'NET_MODE' })).toBe(1046218);
    });
});

describe('basis evaluator rules', () => {
    it('supports exactly the rule types of the basis schema', () => {
        expect([...SUPPORTED_RULE_TYPES]).toEqual(basisSchema.definitions.rule.properties.type.enum);
    });

    const defaults = getDefaultSelection(REQUIRE_RULE_BASIS);

    it('makes an option unavailable whose required option is not selected', () => {
        expect(getUnavailableOptionKeys(REQUIRE_RULE_BASIS, defaults)).toEqual({ motor: ['atex'] });
    });

    it('makes the other options of the required group unavailable once the requiring option is selected', () => {
        expect(getUnavailableOptionKeys(REQUIRE_RULE_BASIS, { motor: 'atex', housing: 'stainless' })).toEqual({
            housing: ['cast_iron'],
        });
    });

    it('treats a selection that breaks a rule as incomplete', () => {
        expect(isSelectionComplete(REQUIRE_RULE_BASIS, { motor: 'atex', housing: 'cast_iron' })).toBe(false);
        expect(isSelectionComplete(REQUIRE_RULE_BASIS, { motor: 'atex', housing: 'stainless' })).toBe(true);
    });

    it('treats a selection without a required group as incomplete and leaves optional groups out', () => {
        expect(getMissingRequiredGroups(REQUIRE_RULE_BASIS, { motor: 'standard' }).map((group) => group.key)).toEqual([
            'housing',
        ]);
        expect(isSelectionComplete(REQUIRE_RULE_BASIS, defaults)).toBe(true);
        expect(defaults).toEqual({ motor: 'standard', housing: 'cast_iron' });
    });

    it('drops groups and options of a selection that the basis does not know', () => {
        expect(
            sanitizeSelection(REQUIRE_RULE_BASIS, {
                motor: 'atex',
                housing: 'bronze',
                pump: 'large',
                coating: 'epoxy',
            }),
        ).toEqual({ motor: 'atex', coating: 'epoxy' });
    });

    it('has no price without a catalog price of the buyer and a base price of the basis', () => {
        expect(getUnitPrice(REQUIRE_RULE_BASIS, defaults, { ...GROSS_EUR_CONTEXT, baseGrossPrice: null })).toBeNull();
        expect(
            getUnitPrice(
                REQUIRE_RULE_BASIS,
                { ...defaults, motor: 'atex' },
                { ...GROSS_EUR_CONTEXT, baseGrossPrice: 100000 },
            ),
        ).toBe(150000);
    });
});

describe('basis evaluator availability limit offers', () => {
    it('changes the conflicting groups to their first option that is not sold out and offers no sold-out option', () => {
        const basis = createConflictingPartsBasis(3);

        expect(getAvailabilityLimitOffers(basis, getDefaultSelection(basis), 'DE')).toEqual([
            {
                groupKey: 'edition',
                optionKey: 'limited',
                otherGroupChanges: { part0: 'compatible', part1: 'compatible', part2: 'compatible' },
                availableQuantity: 2,
            },
        ]);
    });

    it('leaves out a limited option that needs more than three changes of other groups', () => {
        const basis = createConflictingPartsBasis(4);

        expect(getAvailabilityLimitOffers(basis, getDefaultSelection(basis), 'DE')).toEqual([]);
    });

    it('leaves out a limited option whose valid selection is not found within the search steps', () => {
        const basis = createConflictingPartsBasis(3);

        expect(getAvailabilityLimitOffers(basis, getDefaultSelection(basis), 'DE', 3)).toEqual([]);
    });

    it('leaves out the selected limited option', () => {
        const basis = createConflictingPartsBasis(1);

        expect(getAvailabilityLimitOffers(basis, { edition: 'limited', part0: 'compatible' }, 'DE')).toEqual([]);
    });
});
