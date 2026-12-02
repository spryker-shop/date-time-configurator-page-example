import {
    ConfiguratorGroupView,
    ConfiguratorState,
    CurrencyPrices,
    MockConfigurator,
    MockData,
    MockDataItem,
    MockVolumePricesConfig,
    ServerData,
} from './types';

const FALLBACK_CURRENCY = 'EUR';

interface FlatVolumePrices {
    volume_prices: { quantity: number; net_price: number; gross_price: number }[];
}

export function createStaticFileState(
    configurator: MockConfigurator,
    selection: Record<string, string>,
    productData: ServerData,
): ConfiguratorState {
    const currency = productData.currency_code;
    const configuration: Record<string, string> = { ...configurator.defaults, ...selection };
    const volumePrices = findVolumePrices(configurator.volumePrices, configuration, productData);
    const displayData: Record<string, string> = {};
    let availableQuantity: number | null = null;

    const price = Object.entries(configuration).reduce(
        (sum, [key, value]) => {
            const entry = configurator.configuration.find((group) => group.id === key);
            const active = entry?.data?.find((item) => item.value === value);
            const isExcluded = active?.disabled
                ? Object.entries(active.disabled).some(([disabledKey, disabledValue]) =>
                      disabledValue.condition.includes(configuration[disabledKey]),
                  )
                : false;
            availableQuantity = getLowerAvailableQuantity(active, productData, availableQuantity);

            if (isExcluded) {
                delete configuration[key];
                delete displayData[entry.label];
            }

            if (active && !isExcluded) {
                displayData[entry.label] = active.title;
            }

            return active && !isExcluded ? resolvePrice(active.price, currency) + sum : sum;
        },
        resolvePrice(configurator.data.defaultPrice, currency),
    );

    return {
        mode: 'static',
        productData,
        product: { name: configurator.data.name, image: configurator.data.image, logo: configurator.data.logo },
        groups: configurator.configuration.map((group) => createGroupView(group, configuration, currency)),
        selection: configuration,
        defaults: configurator.defaults,
        price,
        isIndicativePrice: false,
        volumePrices: [],
        volumePriceOffers: [],
        availabilityLimitOffers: [],
        availableQuantity,
        missingRequiredGroupLabels: [],
        submission: {
            configuration: JSON.stringify(configuration),
            displayData: JSON.stringify(displayData),
            grossPrice: price ? price : null,
            netPrice: price ? price : null,
            priceData: price ? JSON.stringify(volumePrices) : null,
            isComplete: true,
            availableQuantity,
        },
        debug: Boolean(configurator.debug),
    };
}

function createGroupView(
    group: MockData,
    configuration: Record<string, string>,
    currency: string,
): ConfiguratorGroupView {
    return {
        id: group.id,
        label: group.label,
        tooltip: group.tooltip || null,
        isRequired: false,
        isClearable: false,
        options: group.data.map((item) => ({
            value: item.value,
            title: item.title,
            price: resolvePrice(item.price, currency),
            unavailableReason: findExclusionTooltip(item, configuration),
        })),
    };
}

function findExclusionTooltip(item: MockDataItem, configuration: Record<string, string>): string | null {
    if (!item.disabled) {
        return null;
    }

    return (
        Object.entries(item.disabled).find(([key, value]) => value.condition.includes(configuration[key]))?.[1]
            ?.tooltip ?? null
    );
}

function resolvePrice(prices: CurrencyPrices | number | undefined, currency: string): number {
    if (prices === undefined) {
        return 0;
    }

    if (typeof prices === 'number') {
        return prices;
    }

    return prices[currency] ?? prices[FALLBACK_CURRENCY] ?? Object.values(prices)[0] ?? 0;
}

function getLowerAvailableQuantity(
    item: MockDataItem | undefined,
    productData: ServerData,
    availableQuantity: number | null,
): number | null {
    if (item?.availableQuantity === undefined) {
        return availableQuantity;
    }

    const itemAvailableQuantity =
        typeof item.availableQuantity === 'number'
            ? item.availableQuantity
            : item.availableQuantity.find((condition) =>
                  Object.entries(condition.condition).every(([key, value]) => productData[key] === value),
              )?.quantity;

    if (availableQuantity === null || itemAvailableQuantity < availableQuantity) {
        return itemAvailableQuantity;
    }

    return availableQuantity;
}

function findVolumePrices(
    volumePrices: MockVolumePricesConfig[] | undefined,
    configuration: Record<string, string>,
    productData: ServerData,
): FlatVolumePrices | null {
    const volumePrice = volumePrices?.find((candidate) => isSameConfiguration(candidate.condition, configuration));
    const tiers = volumePrice?.prices[productData.price_mode];

    if (!tiers) {
        return null;
    }

    return {
        volume_prices: tiers.map((tier) => ({
            quantity: tier.quantity,
            net_price: resolvePrice(tier.net_price as CurrencyPrices | number, productData.currency_code),
            gross_price: resolvePrice(tier.gross_price as CurrencyPrices | number, productData.currency_code),
        })),
    };
}

function isSameConfiguration(condition: Record<string, string>, configuration: Record<string, string>): boolean {
    const conditionKeys = Object.keys(condition);

    return (
        conditionKeys.length === Object.keys(configuration).length &&
        conditionKeys.every((key) => condition[key] === configuration[key])
    );
}
