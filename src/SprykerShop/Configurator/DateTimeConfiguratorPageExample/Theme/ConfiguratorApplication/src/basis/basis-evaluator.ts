import { Group, LocalizedText, Option, Rule, VolumePrice } from './basis-v1.types';
import { Basis, Selection } from './configuration-document';

export const RULE_TYPE_EXCLUDE = 'exclude' satisfies Rule['type'];
export const RULE_TYPE_REQUIRE = 'require' satisfies Rule['type'];
export const SUPPORTED_RULE_TYPES: readonly Rule['type'][] = [RULE_TYPE_EXCLUDE, RULE_TYPE_REQUIRE];

export const PRICE_MODE_GROSS = 'GROSS_MODE';
export const PRICE_MODE_NET = 'NET_MODE';
export type PriceMode = typeof PRICE_MODE_GROSS | typeof PRICE_MODE_NET;

const AVAILABILITY_LIMIT_OFFER_MAX_CHANGE_COUNT = 3;

/**
 * Upper bound of the selections the search of one availability limit offer evaluates. The search branches over
 * the options of the conflicting groups on every change, so without a bound a large basis freezes the page on
 * every click; an option whose valid selection is not found within the bound is not offered.
 */
export const AVAILABILITY_LIMIT_OFFER_MAX_SEARCH_STEPS = 200;

interface SearchBudget {
    remainingSteps: number;
}

export interface PriceContext {
    currency: string;
    priceMode: string;
    quantity: number;
    baseGrossPrice: number | null;
    baseNetPrice: number | null;
}

export interface UnavailabilityReason {
    ruleId: string;
    message: string | null;
    conflictingGroupKey: string;
}

export interface FlatVolumePriceTier {
    quantity: number;
    net_price: number;
    gross_price: number;
}

export interface VolumePriceOffer {
    selection: Selection;
    quantity: number;
    price: number;
}

export interface AvailabilityLimitOffer {
    groupKey: string;
    optionKey: string;
    otherGroupChanges: Selection;
    availableQuantity: number;
}

export type DisplayData = Record<string, Record<string, string>>;

export function resolveText(text: LocalizedText | undefined, localeName: string, defaultLocale: string): string | null {
    return text?.[localeName] ?? text?.[defaultLocale] ?? null;
}

export function getDefaultSelection(basis: Basis): Selection {
    const selection: Selection = {};

    for (const group of basis.groups) {
        if (group.default !== undefined) {
            selection[group.key] = group.default;
        }
    }

    return selection;
}

export function sanitizeSelection(basis: Basis, selection: Record<string, unknown>): Selection {
    const sanitizedSelection: Selection = {};

    for (const group of basis.groups) {
        const optionKey = selection[group.key];

        if (typeof optionKey === 'string' && findOption(group, optionKey)) {
            sanitizedSelection[group.key] = optionKey;
        }
    }

    return sanitizedSelection;
}

export function isRuleViolated(rule: Rule, selection: Selection): boolean {
    if (!SUPPORTED_RULE_TYPES.includes(rule.type)) {
        return false;
    }

    const ifOptionKey = selection[rule.if.group];

    if (ifOptionKey === undefined || !rule.if.options.includes(ifOptionKey)) {
        return false;
    }

    const thenOptionKey = selection[rule.then.group];
    const isThenOptionSelected = thenOptionKey !== undefined && rule.then.options.includes(thenOptionKey);

    return rule.type === RULE_TYPE_REQUIRE ? !isThenOptionSelected : isThenOptionSelected;
}

export function getUnavailabilityReasons(
    basis: Basis,
    selection: Selection,
    groupKey: string,
    optionKey: string,
    localeName: string,
): UnavailabilityReason[] {
    const candidateSelection = { ...selection, [groupKey]: optionKey };

    return basis.rules
        .filter(
            (rule) =>
                (rule.if.group === groupKey || rule.then.group === groupKey) &&
                isRuleViolated(rule, candidateSelection),
        )
        .map((rule) => {
            const isIfSide = rule.if.group === groupKey;
            const ownSide = isIfSide ? rule.if : rule.then;

            return {
                ruleId: rule.id,
                message: resolveText(ownSide.message, localeName, basis.defaultLocale) ?? rule.description ?? null,
                conflictingGroupKey: isIfSide ? rule.then.group : rule.if.group,
            };
        });
}

export function getMissingRequiredGroups(basis: Basis, selection: Selection): Group[] {
    return basis.groups.filter((group) => group.required && selection[group.key] === undefined);
}

export function isSelectionComplete(basis: Basis, selection: Selection): boolean {
    return (
        getMissingRequiredGroups(basis, selection).length === 0 &&
        !basis.rules.some((rule) => isRuleViolated(rule, selection))
    );
}

export function getOptionSurcharge(option: Option, currency: string, priceMode: string): number {
    return option.price[currency]?.[priceMode] ?? 0;
}

export function getBasePrice(basis: Basis, context: PriceContext, priceMode: string): number | null {
    const catalogPrice = priceMode === PRICE_MODE_NET ? context.baseNetPrice : context.baseGrossPrice;

    return catalogPrice ?? basis.basePrice?.[context.currency]?.[priceMode] ?? null;
}

export function getSelectionPrice(
    basis: Basis,
    selection: Selection,
    context: PriceContext,
    priceMode: string,
): number | null {
    const basePrice = getBasePrice(basis, context, priceMode);

    if (basePrice === null) {
        return null;
    }

    return basis.groups.reduce((price, group) => {
        const option = findOption(group, selection[group.key]);

        return option ? price + getOptionSurcharge(option, context.currency, priceMode) : price;
    }, basePrice);
}

export function getVolumePriceTiers(
    basis: Basis,
    selection: Selection,
    context: PriceContext,
): FlatVolumePriceTier[] | null {
    const volumePrice = (basis.volumePrices ?? []).find((candidate) => isSameSelection(candidate.condition, selection));

    return volumePrice ? flattenVolumePriceTiers(volumePrice, context) : null;
}

export function getTierPrice(tier: FlatVolumePriceTier, priceMode: string): number {
    return priceMode === PRICE_MODE_NET ? tier.net_price : tier.gross_price;
}

export function getVolumePriceOffers(basis: Basis, context: PriceContext): VolumePriceOffer[] {
    return (basis.volumePrices ?? [])
        .filter((volumePrice) => isSelectionComplete(basis, volumePrice.condition))
        .flatMap((volumePrice) => {
            const lowestPriceTier = findLowestPriceTier(
                flattenVolumePriceTiers(volumePrice, context) ?? [],
                context.priceMode,
            );

            if (!lowestPriceTier) {
                return [];
            }

            return [
                {
                    selection: { ...volumePrice.condition },
                    quantity: lowestPriceTier.quantity,
                    price: getTierPrice(lowestPriceTier, context.priceMode),
                },
            ];
        });
}

export function findVolumePriceTier(tiers: FlatVolumePriceTier[], quantity: number): FlatVolumePriceTier | null {
    return (
        tiers
            .filter((tier) => tier.quantity <= quantity)
            .sort((first, second) => second.quantity - first.quantity)[0] ?? null
    );
}

export function getUnitPrice(basis: Basis, selection: Selection, context: PriceContext): number | null {
    const tier = findVolumePriceTier(getVolumePriceTiers(basis, selection, context) ?? [], context.quantity);

    if (tier) {
        return getTierPrice(tier, context.priceMode);
    }

    return getSelectionPrice(basis, selection, context, context.priceMode);
}

export function getAvailableQuantity(basis: Basis, selection: Selection, storeName: string): number | null {
    let availableQuantity: number | null = null;

    for (const group of basis.groups) {
        const option = findOption(group, selection[group.key]);
        const optionAvailableQuantity = option ? getOptionAvailableQuantity(option, storeName) : null;

        if (
            optionAvailableQuantity !== null &&
            (availableQuantity === null || optionAvailableQuantity < availableQuantity)
        ) {
            availableQuantity = optionAvailableQuantity;
        }
    }

    return availableQuantity;
}

export function getAvailabilityLimitOffers(
    basis: Basis,
    selection: Selection,
    storeName: string,
    maxSearchSteps: number = AVAILABILITY_LIMIT_OFFER_MAX_SEARCH_STEPS,
): AvailabilityLimitOffer[] {
    return basis.groups.flatMap((group) =>
        group.options
            .filter(
                (option) =>
                    option.key !== selection[group.key] && (getOptionAvailableQuantity(option, storeName) ?? 0) > 0,
            )
            .flatMap((option) =>
                createAvailabilityLimitOffers(basis, selection, group.key, option.key, storeName, maxSearchSteps),
            ),
    );
}

export function getDisplayDataLocales(basis: Basis): string[] {
    const localeNames = new Set<string>();

    for (const group of basis.groups) {
        Object.keys(group.label).forEach((localeName) => localeNames.add(localeName));
        group.options.forEach((option) =>
            Object.keys(option.label).forEach((localeName) => localeNames.add(localeName)),
        );
    }

    localeNames.delete(basis.defaultLocale);

    return [basis.defaultLocale, ...[...localeNames].sort()];
}

export function buildDisplayData(
    basis: Basis,
    selection: Selection,
    localeNames: string[] = getDisplayDataLocales(basis),
): DisplayData {
    const displayData: DisplayData = {};

    for (const localeName of localeNames) {
        displayData[localeName] = buildLocalizedDisplayData(basis, selection, localeName);
    }

    return displayData;
}

function buildLocalizedDisplayData(basis: Basis, selection: Selection, localeName: string): Record<string, string> {
    const localizedDisplayData: Record<string, string> = {};

    for (const group of basis.groups) {
        const option = findOption(group, selection[group.key]);

        if (!option) {
            continue;
        }

        const groupLabel = resolveText(group.label, localeName, basis.defaultLocale) ?? group.key;
        localizedDisplayData[groupLabel] = resolveText(option.label, localeName, basis.defaultLocale) ?? option.key;
    }

    return localizedDisplayData;
}

function findOption(group: Group, optionKey: string | undefined): Option | undefined {
    return optionKey === undefined ? undefined : group.options.find((option) => option.key === optionKey);
}

function getOptionAvailableQuantity(option: Option, storeName: string): number | null {
    if (option.availableQuantity === undefined) {
        return null;
    }

    if (typeof option.availableQuantity === 'number') {
        return option.availableQuantity;
    }

    return (
        option.availableQuantity.find((storeQuantity) => storeQuantity.condition.store_name === storeName)?.quantity ??
        null
    );
}

function createAvailabilityLimitOffers(
    basis: Basis,
    selection: Selection,
    groupKey: string,
    optionKey: string,
    storeName: string,
    maxSearchSteps: number,
): AvailabilityLimitOffer[] {
    const offerSelection = findValidSelection(
        basis,
        { ...selection, [groupKey]: optionKey },
        groupKey,
        storeName,
        maxSearchSteps,
    );
    const availableQuantity = offerSelection ? getAvailableQuantity(basis, offerSelection, storeName) : null;

    if (!offerSelection || !availableQuantity) {
        return [];
    }

    return [
        {
            groupKey,
            optionKey,
            otherGroupChanges: getOtherGroupChanges(basis, selection, offerSelection, groupKey),
            availableQuantity,
        },
    ];
}

function findValidSelection(
    basis: Basis,
    selection: Selection,
    fixedGroupKey: string,
    storeName: string,
    maxSearchSteps: number,
): Selection | null {
    const budget: SearchBudget = { remainingSteps: maxSearchSteps };

    for (let changeCount = 0; changeCount <= AVAILABILITY_LIMIT_OFFER_MAX_CHANGE_COUNT; changeCount++) {
        const validSelection = findValidSelectionWithinChanges(
            basis,
            selection,
            [fixedGroupKey],
            storeName,
            changeCount,
            budget,
        );

        if (validSelection) {
            return validSelection;
        }
    }

    return null;
}

function findValidSelectionWithinChanges(
    basis: Basis,
    selection: Selection,
    fixedGroupKeys: string[],
    storeName: string,
    changeCount: number,
    budget: SearchBudget,
): Selection | null {
    if (budget.remainingSteps <= 0) {
        return null;
    }

    budget.remainingSteps--;

    const violatedRule = basis.rules.find((rule) => isRuleViolated(rule, selection));

    if (!violatedRule) {
        return selection;
    }

    if (changeCount === 0) {
        return null;
    }

    for (const groupKey of [violatedRule.if.group, violatedRule.then.group]) {
        if (fixedGroupKeys.includes(groupKey)) {
            continue;
        }

        const validSelection = findValidSelectionWithGroupChange(
            basis,
            selection,
            groupKey,
            fixedGroupKeys,
            storeName,
            changeCount,
            budget,
        );

        if (validSelection) {
            return validSelection;
        }
    }

    return null;
}

function findValidSelectionWithGroupChange(
    basis: Basis,
    selection: Selection,
    groupKey: string,
    fixedGroupKeys: string[],
    storeName: string,
    changeCount: number,
    budget: SearchBudget,
): Selection | null {
    const options = basis.groups.find((group) => group.key === groupKey)?.options ?? [];

    for (const option of options) {
        if (option.key === selection[groupKey] || getOptionAvailableQuantity(option, storeName) === 0) {
            continue;
        }

        const validSelection = findValidSelectionWithinChanges(
            basis,
            { ...selection, [groupKey]: option.key },
            [...fixedGroupKeys, groupKey],
            storeName,
            changeCount - 1,
            budget,
        );

        if (validSelection) {
            return validSelection;
        }
    }

    return null;
}

function getOtherGroupChanges(
    basis: Basis,
    selection: Selection,
    offerSelection: Selection,
    groupKey: string,
): Selection {
    const otherGroupChanges: Selection = {};

    for (const group of basis.groups) {
        if (group.key !== groupKey && offerSelection[group.key] !== selection[group.key]) {
            otherGroupChanges[group.key] = offerSelection[group.key];
        }
    }

    return otherGroupChanges;
}

function flattenVolumePriceTiers(volumePrice: VolumePrice, context: PriceContext): FlatVolumePriceTier[] | null {
    const tiers = volumePrice.prices[context.priceMode];

    if (!tiers) {
        return null;
    }

    return tiers
        .map((tier) => ({
            quantity: tier.quantity,
            net_price: tier.net_price[context.currency],
            gross_price: tier.gross_price[context.currency],
        }))
        .filter((tier) => tier.net_price !== undefined && tier.gross_price !== undefined);
}

function findLowestPriceTier(tiers: FlatVolumePriceTier[], priceMode: string): FlatVolumePriceTier | null {
    return (
        [...tiers].sort((first, second) => getTierPrice(first, priceMode) - getTierPrice(second, priceMode))[0] ?? null
    );
}

function isSameSelection(condition: Record<string, string>, selection: Selection): boolean {
    const conditionGroupKeys = Object.keys(condition);

    return (
        conditionGroupKeys.length === Object.keys(selection).length &&
        conditionGroupKeys.every((groupKey) => selection[groupKey] === condition[groupKey])
    );
}
