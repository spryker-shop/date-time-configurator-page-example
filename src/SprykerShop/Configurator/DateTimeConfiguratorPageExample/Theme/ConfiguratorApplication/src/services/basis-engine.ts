import {
    AvailabilityLimitOffer,
    FlatVolumePriceTier,
    PRICE_MODE_GROSS,
    PRICE_MODE_NET,
    PriceContext,
    UnavailabilityReason,
    VolumePriceOffer,
    buildDisplayData,
    findVolumePriceTier,
    getAvailabilityLimitOffers,
    getAvailableQuantity,
    getDefaultSelection,
    getDisplayDataLocales,
    getMissingRequiredGroups,
    getOptionSurcharge,
    getSelectionPrice,
    getTierPrice,
    getUnavailabilityReasons,
    getUnitPrice,
    getVolumePriceOffers,
    getVolumePriceTiers,
    isSelectionComplete,
    resolveText,
} from '../basis/basis-evaluator';
import { Group } from '../basis/basis-v1.types';
import { Basis, Selection, createConfigurationDocumentSerializer } from '../basis/configuration-document';
import {
    ConfiguratorAvailabilityLimitOfferView,
    ConfiguratorGroupView,
    ConfiguratorState,
    ConfiguratorVolumePriceOfferView,
    ConfiguratorVolumePriceView,
    SelectionUpdate,
    ServerData,
} from './types';

export const TRANSLATION_KEY_OPTION_UNAVAILABLE = 'product.optionUnavailable';

const REGULAR_PRICE_QUANTITY = 1;

const OPTION_TITLE_SEPARATOR = ' · ';

export type Translate = (key: string, parameters: Record<string, string>) => string;

export function createBasisStateFactory(
    basis: Basis,
    basisHash: string | null,
    productData: ServerData,
    logo: string,
    translate: Translate,
): (selection: Selection) => ConfiguratorState {
    const serializeConfiguration = createConfigurationDocumentSerializer(basis, basisHash);
    const displayDataLocales = getDisplayDataLocales(basis);

    return (selection) =>
        createBasisState(basis, selection, productData, logo, translate, serializeConfiguration, displayDataLocales);
}

function createBasisState(
    basis: Basis,
    selection: Selection,
    productData: ServerData,
    logo: string,
    translate: Translate,
    serializeConfiguration: (selection: Selection) => string,
    displayDataLocales: string[],
): ConfiguratorState {
    const localeName = productData.locale_name || basis.defaultLocale;
    const context = createPriceContext(productData);
    const volumePriceTiers = getVolumePriceTiers(basis, selection, context);
    const grossPrice = getSelectionPrice(basis, selection, context, PRICE_MODE_GROSS);
    const netPrice = getSelectionPrice(basis, selection, context, PRICE_MODE_NET);
    const availableQuantity = getAvailableQuantity(basis, selection, productData.store_name);
    const hasPrices = grossPrice !== null || netPrice !== null;

    return {
        mode: 'basis',
        productData,
        product: {
            name: resolveText(basis.product.name, localeName, basis.defaultLocale) ?? productData.sku,
            image: resolveImageUrl(basis.product.image, productData.back_url),
            logo,
        },
        groups: basis.groups.map((group) => createGroupView(basis, group, selection, context, localeName, translate)),
        selection,
        defaults: getDefaultSelection(basis),
        price: hasPrices ? getUnitPrice(basis, selection, context) : null,
        isIndicativePrice: true,
        volumePrices: hasPrices ? createVolumePriceViews(basis, selection, context, volumePriceTiers ?? []) : [],
        volumePriceOffers:
            !hasPrices || volumePriceTiers?.length
                ? []
                : getVolumePriceOffers(basis, context).map((offer) =>
                      createVolumePriceOfferView(basis, selection, offer, localeName),
                  ),
        availabilityLimitOffers:
            availableQuantity === null
                ? getAvailabilityLimitOffers(basis, selection, productData.store_name).map((offer) =>
                      createAvailabilityLimitOfferView(basis, offer, localeName),
                  )
                : [],
        availableQuantity,
        missingRequiredGroupLabels: getMissingRequiredGroups(basis, selection).map(
            (group) => resolveText(group.label, localeName, basis.defaultLocale) ?? group.key,
        ),
        submission: {
            configuration: serializeConfiguration(selection),
            displayData: JSON.stringify(buildDisplayData(basis, selection, displayDataLocales)),
            grossPrice,
            netPrice,
            priceData: hasPrices && volumePriceTiers ? JSON.stringify({ volume_prices: volumePriceTiers }) : null,
            isComplete: isSelectionComplete(basis, selection),
            availableQuantity,
        },
        debug: false,
    };
}

function createVolumePriceViews(
    basis: Basis,
    selection: Selection,
    context: PriceContext,
    volumePriceTiers: FlatVolumePriceTier[],
): ConfiguratorVolumePriceView[] {
    if (!volumePriceTiers.length) {
        return [];
    }

    const activeTier = findVolumePriceTier(volumePriceTiers, context.quantity);
    const regularPrice = getSelectionPrice(basis, selection, context, context.priceMode);
    const tierViews = [...volumePriceTiers]
        .sort((first, second) => first.quantity - second.quantity)
        .map((tier) => ({
            quantity: tier.quantity,
            price: getTierPrice(tier, context.priceMode),
            isActive: tier.quantity === activeTier?.quantity,
        }));

    if (regularPrice === null || tierViews[0].quantity <= REGULAR_PRICE_QUANTITY) {
        return tierViews;
    }

    return [{ quantity: REGULAR_PRICE_QUANTITY, price: regularPrice, isActive: activeTier === null }, ...tierViews];
}

function createVolumePriceOfferView(
    basis: Basis,
    selection: Selection,
    volumePriceOffer: VolumePriceOffer,
    localeName: string,
): ConfiguratorVolumePriceOfferView {
    return {
        title: basis.groups
            .filter((group) => volumePriceOffer.selection[group.key] !== undefined)
            .map((group) => getOptionTitle(basis, group.key, volumePriceOffer.selection[group.key], localeName))
            .join(OPTION_TITLE_SEPARATOR),
        quantity: volumePriceOffer.quantity,
        price: volumePriceOffer.price,
        selectionUpdate: createSelectionUpdate(selection, volumePriceOffer.selection),
    };
}

function createAvailabilityLimitOfferView(
    basis: Basis,
    availabilityLimitOffer: AvailabilityLimitOffer,
    localeName: string,
): ConfiguratorAvailabilityLimitOfferView {
    const otherGroupChanges = availabilityLimitOffer.otherGroupChanges;
    const otherOptionTitles = basis.groups
        .filter((group) => otherGroupChanges[group.key] !== undefined)
        .map((group) => getOptionTitle(basis, group.key, otherGroupChanges[group.key], localeName));

    return {
        title: [
            getOptionTitle(basis, availabilityLimitOffer.groupKey, availabilityLimitOffer.optionKey, localeName),
            ...otherOptionTitles,
        ].join(OPTION_TITLE_SEPARATOR),
        availableQuantity: availabilityLimitOffer.availableQuantity,
        selectionUpdate: { ...otherGroupChanges, [availabilityLimitOffer.groupKey]: availabilityLimitOffer.optionKey },
    };
}

function getOptionTitle(basis: Basis, groupKey: string, optionKey: string, localeName: string): string {
    const group = basis.groups.find((candidate) => candidate.key === groupKey);
    const option = group?.options.find((candidate) => candidate.key === optionKey);

    return resolveText(option?.label, localeName, basis.defaultLocale) ?? optionKey;
}

function createSelectionUpdate(selection: Selection, targetSelection: Selection): SelectionUpdate {
    const selectionUpdate: SelectionUpdate = { ...targetSelection };

    for (const groupKey of Object.keys(selection)) {
        if (!(groupKey in targetSelection)) {
            selectionUpdate[groupKey] = null;
        }
    }

    return selectionUpdate;
}

function resolveImageUrl(image: string | undefined, shopUrl: string): string {
    if (!image) {
        return '';
    }

    return URL.canParse(image, shopUrl) ? new URL(image, shopUrl).href : image;
}

function createPriceContext(productData: ServerData): PriceContext {
    return {
        currency: productData.currency_code,
        priceMode: productData.price_mode,
        quantity: Number(productData.quantity) || 1,
        baseGrossPrice: productData.base_gross_price ?? null,
        baseNetPrice: productData.base_net_price ?? null,
    };
}

function createGroupView(
    basis: Basis,
    group: Group,
    selection: Selection,
    context: PriceContext,
    localeName: string,
    translate: Translate,
): ConfiguratorGroupView {
    return {
        id: group.key,
        label: resolveText(group.label, localeName, basis.defaultLocale) ?? group.key,
        tooltip: resolveText(group.tooltip, localeName, basis.defaultLocale),
        isRequired: group.required,
        isClearable: !group.required,
        options: group.options.map((option) => {
            const surcharge = getOptionSurcharge(option, context.currency, context.priceMode);
            const reasons = getUnavailabilityReasons(basis, selection, group.key, option.key, localeName);

            return {
                value: option.key,
                title: resolveText(option.label, localeName, basis.defaultLocale) ?? option.key,
                price: surcharge === 0 ? null : surcharge,
                unavailableReason: reasons.length ? describeReasons(basis, reasons, localeName, translate) : null,
            };
        }),
    };
}

function describeReasons(
    basis: Basis,
    reasons: UnavailabilityReason[],
    localeName: string,
    translate: Translate,
): string {
    return reasons
        .map(
            (reason) =>
                reason.message ??
                translate(TRANSLATION_KEY_OPTION_UNAVAILABLE, {
                    group: getGroupLabel(basis, reason.conflictingGroupKey, localeName),
                }),
        )
        .filter((message, index, messages) => messages.indexOf(message) === index)
        .join(' ');
}

function getGroupLabel(basis: Basis, groupKey: string, localeName: string): string {
    const group = basis.groups.find((candidate) => candidate.key === groupKey);

    return resolveText(group?.label, localeName, basis.defaultLocale) ?? groupKey;
}
