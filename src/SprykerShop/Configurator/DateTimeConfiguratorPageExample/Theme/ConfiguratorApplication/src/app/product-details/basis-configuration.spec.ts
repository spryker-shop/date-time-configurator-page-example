import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { TestBed } from '@angular/core/testing';
import { TranslateService } from '@ngx-translate/core';
import seawaterDesalinationSkid from '../../../../../../../../../resources/configurable-product/seawater-desalination-skid.basis.json';
import englishTranslations from '../../assets/i18n/en_US.json';
import {
    ConfiguratorPage,
    STATIC_CONFIGURATOR_URL,
    TOKEN_DATA,
    createConfiguratorPage,
    flushTokenData,
    getFormValue,
    getGroupHeadings,
    getItem,
    getText,
    hasFormField,
    isItemChecked,
    isItemDisabled,
    selectItem,
} from '../../testing/configurator-test-bed';
import { ServerData } from '../../services/types';

const BASIS = JSON.stringify(seawaterDesalinationSkid);
const BASIS_HASH = 'a1b2c3';

const SHOP_RELATIVE_IMAGE = '/assets/static/images/seawater-desalination-skid.webp';

const SKID_TOKEN_DATA: Partial<ServerData> = {
    sku: 'SDS-SYSTEM-1',
    configurator_key: 'CONFIGURABLE_PRODUCT',
    configuration: BASIS,
    configuration_hash: BASIS_HASH,
    base_gross_price: 1245000,
    base_net_price: 1046218,
};

const VALID_TITANIUM_SELECTION = {
    flowRate: '200',
    filtration: 'sediment',
    tank: 'titanium',
    control: 'fully_automatic',
    inlet: 'DN65',
    power: '400v',
};

const HIGH_END_SELECTION = {
    flowRate: '200',
    filtration: 'reverse_osmosis',
    tank: 'ss316l',
    control: 'fully_automatic',
    inlet: 'DN65',
    power: '400v',
};

const OPTIONAL_GROUP_BASIS = {
    schemaVersion: '1.0',
    defaultLocale: 'en_US',
    product: { name: { en_US: 'Pump' } },
    currencies: ['EUR'],
    priceUnit: 'cent',
    groups: [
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
    rules: [],
};

function createDocument(selection: Record<string, string>): string {
    return JSON.stringify({
        documentVersion: '1.0',
        basisHash: 'saved-hash',
        basis: seawaterDesalinationSkid,
        selection,
    });
}

describe('configurator with the basis of the product', () => {
    let page: ConfiguratorPage;

    beforeEach(() => {
        page = createConfiguratorPage();
    });

    afterEach(() => {
        page.httpTesting.expectNone(STATIC_CONFIGURATOR_URL);
        page.httpTesting.verify();
    });

    it('renders the groups of the basis in the locale of the shopper and marks the required ones', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, locale_name: 'de_DE' });

        expect(getGroupHeadings(page)).toEqual([
            'Durchflussrate (m³/h)',
            'Filtrationsart',
            'Behältermaterial',
            'Steuerung',
            'Zulaufanschluss (DN)',
            'Stromversorgung',
        ]);
        expect(page.element.querySelectorAll('[data-qa="configurator-group-required"]').length).toBe(6);
    });

    it('preselects the defaults and shows the catalog price of the buyer as indicative price', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        expect(isItemChecked(getItem(page, 0, '5 m³/h'))).toBe(true);
        expect(isItemChecked(getItem(page, 3, 'Manual'))).toBe(true);
        expect(getText(page, 'product-details-price-label')).not.toBeNull();
        expect(getText(page, 'product-details-price')).toBe('€12,450.00');
    });

    it('greys out the options that a rule excludes and shows the reason of the rule', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        const reverseOsmosis = getItem(page, 1, 'Reverse Osmosis');

        expect(isItemDisabled(reverseOsmosis)).toBe(true);
        expect(reverseOsmosis.querySelector('[data-qa="configurator-item-tooltip"]').textContent.trim()).toBe(
            seawaterDesalinationSkid.rules.find((rule) => rule.id === 'R08').if.message.en_US,
        );
        expect(isItemDisabled(getItem(page, 1, 'Activated Carbon'))).toBe(false);
    });

    it('updates the price and the excluded options with the selection', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        selectItem(page, 3, 'Fully Automatic');
        selectItem(page, 4, 'DN65');
        selectItem(page, 0, '200 m³/h');

        expect(getText(page, 'product-details-price')).toBe('€18,450.00');
        expect(isItemDisabled(getItem(page, 3, 'Manual'))).toBe(true);

        selectItem(page, 1, 'Reverse Osmosis');

        expect(getText(page, 'product-details-price')).toBe('€21,650.00');
        expect(isItemDisabled(getItem(page, 2, 'Carbon Steel Lined'))).toBe(true);
    });

    it('posts the configuration document, the display data per locale, both prices and a complete configuration', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        const configurationDocument = JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]'));

        expect(configurationDocument.documentVersion).toBe('1.0');
        expect(configurationDocument.basisHash).toBe(BASIS_HASH);
        expect(configurationDocument.basis).toEqual(seawaterDesalinationSkid);
        expect(configurationDocument.selection).toEqual({
            flowRate: '5',
            filtration: 'sediment',
            tank: 'ss304',
            control: 'manual',
            inlet: 'DN25',
            power: '230v',
        });
        expect(Object.keys(JSON.parse(getFormValue(page, 'productConfigurationInstance[displayData]')))).toEqual([
            'en_US',
            'de_DE',
        ]);
        expect(getFormValue(page, 'productConfigurationInstance[prices][EUR][GROSS_MODE][DEFAULT]')).toBe('1245000');
        expect(getFormValue(page, 'productConfigurationInstance[prices][EUR][NET_MODE][DEFAULT]')).toBe('1046218');
        expect(hasFormField(page, 'productConfigurationInstance[isComplete]')).toBe(true);
        expect(getFormValue(page, 'productConfigurationInstance[configuratorKey]')).toBe('CONFIGURABLE_PRODUCT');
    });

    it('shows and posts the volume prices of the selection when the quantity reaches a tier', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, quantity: 3 });

        expect(getText(page, 'product-details-price')).toBe('€11,950.00');
        expect(getVolumePriceRows(page)).toEqual([
            { price: '€12,450.00', isActive: false },
            { price: '€11,950.00', isActive: true },
            { price: '€11,450.00', isActive: false },
        ]);
        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[prices][EUR][priceData]'))).toEqual({
            volume_prices: [
                { quantity: 3, net_price: 1004202, gross_price: 1195000 },
                { quantity: 5, net_price: 962185, gross_price: 1145000 },
            ],
        });
    });

    it('reopens a configuration document with its selection and its basis hash', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: createDocument(VALID_TITANIUM_SELECTION) });

        expect(isItemChecked(getItem(page, 2, 'Titanium'))).toBe(true);
        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]')).basisHash).toBe(
            'saved-hash',
        );
    });

    it('limits the quantity to the lowest available quantity of the selected options', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: createDocument(VALID_TITANIUM_SELECTION) });

        expect(getFormValue(page, 'productConfigurationInstance[availableQuantity]')).toBe('2');
        expect(page.element.querySelector('[data-qa="product-details-availability-notification"]')).not.toBeNull();
    });

    it('lists the required groups without selection and posts an incomplete configuration', () => {
        const selectionWithoutPower = Object.fromEntries(
            Object.entries(VALID_TITANIUM_SELECTION).filter(([groupKey]) => groupKey !== 'power'),
        );

        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: createDocument(selectionWithoutPower) });

        expect(getText(page, 'product-details-incomplete-notification')).not.toBeNull();
        expect(hasFormField(page, 'productConfigurationInstance[isComplete]')).toBe(false);
    });

    it('posts no prices without a catalog price of the buyer and a base price of the basis', () => {
        const basisWithoutBasePrice = Object.fromEntries(
            Object.entries(seawaterDesalinationSkid).filter(([key]) => key !== 'basePrice'),
        );

        flushTokenData(page, {
            ...SKID_TOKEN_DATA,
            configuration: JSON.stringify(basisWithoutBasePrice),
            base_gross_price: null,
            base_net_price: null,
        });

        expect(hasFormField(page, 'productConfigurationInstance[prices][EUR][GROSS_MODE][DEFAULT]')).toBe(false);
        expect(getText(page, 'product-details-price')).toBeNull();
    });

    it('shows no price and no volume prices without a catalog price of the buyer and a base price of the basis', () => {
        const basisWithoutBasePrice = Object.fromEntries(
            Object.entries(seawaterDesalinationSkid).filter(([key]) => key !== 'basePrice'),
        );

        flushTokenData(page, {
            ...SKID_TOKEN_DATA,
            configuration: JSON.stringify(basisWithoutBasePrice),
            base_gross_price: null,
            base_net_price: null,
            quantity: 3,
        });

        expect(getText(page, 'product-details-price')).toBeNull();
        expect(page.element.querySelector('[data-qa="product-details-volume-prices"]')).toBeNull();
        expect(page.element.querySelector('[data-qa="product-details-volume-price-offers"]')).toBeNull();
        expect(hasFormField(page, 'productConfigurationInstance[prices][EUR][priceData]')).toBe(false);
    });

    it('clears the selection of an optional group when its selected option is clicked again', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: JSON.stringify(OPTIONAL_GROUP_BASIS) });

        selectItem(page, 0, 'Epoxy');

        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]')).selection).toEqual({
            coating: 'epoxy',
        });

        selectItem(page, 0, 'Epoxy');

        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]')).selection).toEqual({});
        expect(page.element.querySelector('[data-qa="configurator-group-required"]')).toBeNull();
    });

    it('shows an error instead of the configurator for a basis without groups', () => {
        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: '{"schemaVersion":"1.0"}' });

        expect(getText(page, 'product-details-invalid-configuration')).not.toBeNull();
        expect(page.element.querySelector('form')).toBeNull();
    });

    it('shows an error instead of a blank page for a configuration document whose basis cannot be evaluated', () => {
        const consoleError = vi.spyOn(console, 'error').mockImplementation(() => undefined);
        const basisWithoutRules = { ...seawaterDesalinationSkid, rules: undefined };
        const configuration = JSON.stringify({
            documentVersion: '1.0',
            basisHash: 'saved-hash',
            basis: basisWithoutRules,
            selection: VALID_TITANIUM_SELECTION,
        });

        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration });

        expect(getText(page, 'product-details-invalid-configuration')).not.toBeNull();
        expect(page.element.querySelector('form')).toBeNull();
        expect(consoleError).toHaveBeenCalledWith(
            'The basis of the configuration cannot be evaluated.',
            expect.any(TypeError),
        );
    });

    it('shows an error instead of the configurator for a basis that cannot be evaluated and logs it', () => {
        const consoleError = vi.spyOn(console, 'error').mockImplementation(() => undefined);
        const basisWithoutOptionPrice = structuredClone(seawaterDesalinationSkid) as Record<string, unknown> & {
            groups: { options: Record<string, unknown>[] }[];
        };
        delete basisWithoutOptionPrice.groups[0].options[0]['price'];

        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: JSON.stringify(basisWithoutOptionPrice) });

        expect(getText(page, 'product-details-invalid-configuration')).not.toBeNull();
        expect(page.element.querySelector('form')).toBeNull();
        expect(consoleError).toHaveBeenCalledWith(
            'The basis of the configuration cannot be evaluated.',
            expect.any(TypeError),
        );
    });

    it('shows the volume prices of the selection and marks the price of one item for a single item', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        expect(getVolumePriceRows(page)).toEqual([
            { price: '€12,450.00', isActive: true },
            { price: '€11,950.00', isActive: false },
            { price: '€11,450.00', isActive: false },
        ]);
        expect(page.element.querySelector('[data-qa="product-details-volume-price-offers"]')).toBeNull();
    });

    it('suggests the configurations with volume prices for a selection without them and applies the chosen one', () => {
        flushTokenData(page, SKID_TOKEN_DATA);
        selectItem(page, 0, '10 m³/h');

        expect(page.element.querySelector('[data-qa="product-details-volume-prices"]')).toBeNull();
        expect(getVolumePriceOfferTitles(page)).toEqual([
            '5 m³/h · Sediment · Stainless Steel 304 · Manual · DN25 · 230V / 50Hz',
            '200 m³/h · Reverse Osmosis · Stainless Steel 316L · Fully Automatic · DN65 · 400V / 50Hz',
        ]);

        selectVolumePriceOffer(page, 1);

        expect(getVolumePriceRows(page).map((row) => row.price)).toEqual(['€23,150.00', '€22,450.00', '€21,750.00']);
        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]')).selection).toEqual(
            HIGH_END_SELECTION,
        );
    });

    it('suggests the limited options with the changes they need and replaces them by the limit once one is chosen', () => {
        useEnglishTranslations();
        flushTokenData(page, SKID_TOKEN_DATA);

        expect(getAvailabilityLimitOfferTexts(page)).toEqual([
            { title: '750 m³/h · Semi-Automatic · DN65', availability: 'Only 1 item available' },
            { title: 'Duplex Steel · 20 m³/h', availability: 'Only 5 items available' },
            { title: 'Titanium · 20 m³/h · 400V / 50Hz', availability: 'Only 2 items available' },
            { title: 'SCADA-Integrated · 20 m³/h', availability: 'Only 3 items available' },
        ]);

        selectAvailabilityLimitOffer(page, 2);

        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]')).selection).toEqual({
            flowRate: '20',
            filtration: 'sediment',
            tank: 'titanium',
            control: 'manual',
            inlet: 'DN25',
            power: '400v',
        });
        expect(getText(page, 'product-details-availability-notification')).toBe('Only 2 items available');
        expect(page.element.querySelector('[data-qa="product-details-availability-limit-offers"]')).toBeNull();
    });

    it('shows an absolute product image of the basis as it is', () => {
        flushTokenData(page, SKID_TOKEN_DATA);

        expect(getImageSource(page)).toBe(seawaterDesalinationSkid.product.image);
    });

    it('shows a product image of the basis relative to the shop from the shop of the buyer', () => {
        const basis = {
            ...seawaterDesalinationSkid,
            product: { ...seawaterDesalinationSkid.product, image: SHOP_RELATIVE_IMAGE },
        };

        flushTokenData(page, { ...SKID_TOKEN_DATA, configuration: JSON.stringify(basis) });

        expect(getImageSource(page)).toBe(`${new URL(TOKEN_DATA.back_url).origin}${SHOP_RELATIVE_IMAGE}`);
    });
});

function getVolumePriceRows(page: ConfiguratorPage): { price: string; isActive: boolean }[] {
    return Array.from(page.element.querySelectorAll('[data-qa="product-details-volume-price-row"]')).map((row) => ({
        price: row.querySelectorAll('td')[1].textContent.trim(),
        isActive: row.classList.contains('volume-prices__row--active'),
    }));
}

function getVolumePriceOfferTitles(page: ConfiguratorPage): string[] {
    return Array.from(page.element.querySelectorAll('[data-qa="product-details-volume-price-offer-title"]')).map(
        (title) => title.textContent.trim(),
    );
}

function selectVolumePriceOffer(page: ConfiguratorPage, offerIndex: number): void {
    const selectButtons = page.element.querySelectorAll<HTMLElement>(
        '[data-qa="product-details-volume-price-offer-select"]',
    );

    selectButtons[offerIndex].click();
    page.fixture.detectChanges();
}

function useEnglishTranslations(): void {
    TestBed.inject(TranslateService).setTranslation('en_US', englishTranslations);
}

function getAvailabilityLimitOfferTexts(page: ConfiguratorPage): { title: string; availability: string }[] {
    return Array.from(page.element.querySelectorAll('[data-qa="product-details-availability-limit-offer"]')).map(
        (offer) => ({
            title: offer.querySelector('[data-qa="product-details-availability-limit-offer-title"]').textContent.trim(),
            availability: offer
                .querySelector('[data-qa="product-details-availability-limit-offer-quantity"]')
                .textContent.trim(),
        }),
    );
}

function selectAvailabilityLimitOffer(page: ConfiguratorPage, offerIndex: number): void {
    const selectButtons = page.element.querySelectorAll<HTMLElement>(
        '[data-qa="product-details-availability-limit-offer-select"]',
    );

    selectButtons[offerIndex].click();
    page.fixture.detectChanges();
}

function getImageSource(page: ConfiguratorPage): string | null {
    return page.element.querySelector('[data-qa="product-details-image"]')?.getAttribute('src') ?? null;
}
