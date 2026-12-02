import { PriceMode } from '../basis/basis-evaluator';

export interface VolumePrices {
    quantity: number;
    net_price: number;
    gross_price: number;
}

/**
 * Per-currency prices keyed by ISO currency code (e.g. EUR, CHF, USD).
 * Values are integer amounts in the currency's minor unit (cents).
 */
export type CurrencyPrices = Record<string, number>;

export interface MockDataItemDisabledRule {
    condition: string[];
    tooltip: string;
}

/**
 * Cross-blocking rules keyed by the group id whose selected value can disable this option.
 * The option becomes unavailable when the selected value of `<groupId>` is in `condition`.
 */
export type MockDataItemDisabled = Record<string, MockDataItemDisabledRule>;

export interface MockAvailabilityQuantity {
    condition: Partial<ProductData>;
    quantity: number;
}

export interface MockVolumePrices {
    condition: Partial<ProductData>;
    quantity: number;
}

export interface MockVolumePricesConfig {
    condition: Record<string, string>;
    prices: Record<PriceMode, VolumePrices>;
}

export interface MockDataItem {
    value: string;
    title: string;
    price: CurrencyPrices;
    disabled?: MockDataItemDisabled;
    availableQuantity?: number | MockAvailabilityQuantity[];
}

export interface MockData {
    id: string;
    label: string;
    tooltip: string;
    icon: string;
    data: MockDataItem[];
}

export interface MockProductInfo {
    name: string;
    image: string;
    logo: string;
    defaultPrice?: CurrencyPrices;
}

export interface MockConfigurator {
    configuration: MockData[];
    data: MockProductInfo;
    defaults: Record<string, string>;
    volumePrices?: MockVolumePricesConfig[];
    debug?: boolean;
}

export interface ProductMetaData {
    timestamp?: string;
    checkSum?: string;
}

export interface ProductData {
    sku: string;
    item_group_key: string;
    quantity: number;
    configurator_key: string;
    customer_reference: string;
    store_name: string;
    currency_code: string;
    locale_name: string;
    price_mode: string;
    source_type: string;
    back_url: string;
    submit_url: string;
    id_wishlist_item: string;
    shopping_list_item_uuid: string;
}

export interface ServerData extends ProductData {
    configuration: string;
    display_data: string;
    base_gross_price?: number | null;
    base_net_price?: number | null;
    configuration_hash?: string | null;
}

export type ConfiguratorMode = 'static' | 'basis' | 'invalid';

export interface ConfiguratorOptionView {
    value: string;
    title: string;
    price: number | null;
    unavailableReason: string | null;
}

export interface ConfiguratorGroupView {
    id: string;
    label: string;
    tooltip: string | null;
    isRequired: boolean;
    isClearable: boolean;
    options: ConfiguratorOptionView[];
}

export type SelectionUpdate = Record<string, string | null>;

export interface ConfiguratorVolumePriceView {
    quantity: number;
    price: number;
    isActive: boolean;
}

export interface ConfiguratorVolumePriceOfferView {
    title: string;
    quantity: number;
    price: number;
    selectionUpdate: SelectionUpdate;
}

export interface ConfiguratorAvailabilityLimitOfferView {
    title: string;
    availableQuantity: number;
    selectionUpdate: SelectionUpdate;
}

export interface ConfiguratorProductView {
    name: string;
    image: string;
    logo: string;
}

export interface ConfiguratorSubmission {
    configuration: string;
    displayData: string;
    grossPrice: number | null;
    netPrice: number | null;
    priceData: string | null;
    isComplete: boolean;
    availableQuantity: number | null;
}

export interface ConfiguratorState {
    mode: ConfiguratorMode;
    productData: ServerData;
    product: ConfiguratorProductView;
    groups: ConfiguratorGroupView[];
    selection: Record<string, string>;
    defaults: Record<string, string>;
    price: number | null;
    isIndicativePrice: boolean;
    volumePrices: ConfiguratorVolumePriceView[];
    volumePriceOffers: ConfiguratorVolumePriceOfferView[];
    availabilityLimitOffers: ConfiguratorAvailabilityLimitOfferView[];
    availableQuantity: number | null;
    missingRequiredGroupLabels: string[];
    submission: ConfiguratorSubmission;
    debug: boolean;
}

export interface ConfiguredProduct extends ProductData {
    price: number;
    configuration: Record<string, string>;
    display_data: Record<string, string>;
    available_quantity: number | null;
    volume_prices?: {
        volume_prices?: VolumePrices[];
    };
}
