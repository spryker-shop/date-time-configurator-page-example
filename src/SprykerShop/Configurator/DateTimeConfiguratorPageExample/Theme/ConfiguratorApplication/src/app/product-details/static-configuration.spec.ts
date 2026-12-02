import { afterEach, beforeEach, describe, expect, it } from 'vitest';
import { STATIC_CONFIGURATOR } from '../../testing/static-configurator.fixture';
import {
    ConfiguratorPage,
    createConfiguratorPage,
    flushStaticConfiguration,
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

describe('configurator with the static configuration file', () => {
    let page: ConfiguratorPage;

    beforeEach(() => {
        page = createConfiguratorPage();
    });

    afterEach(() => {
        page.httpTesting.verify();
    });

    function openStaticConfiguration(configuration = ''): void {
        flushTokenData(page, { configuration });
        flushStaticConfiguration(page, STATIC_CONFIGURATOR);
    }

    it('renders the groups of the configuration file', () => {
        openStaticConfiguration();

        expect(getGroupHeadings(page)).toEqual(['Option One', 'Option Two']);
    });

    it('shows the option prices in the currency of the request', () => {
        openStaticConfiguration();

        expect(
            getItem(page, 0, 'Option title 3').querySelector('[data-qa="configurator-item-price"]').textContent,
        ).toContain('€607.00');
    });

    it('preselects the defaults and shows the sum of their prices', () => {
        openStaticConfiguration();

        expect(isItemChecked(getItem(page, 0, 'Option title 1'))).toBe(true);
        expect(isItemChecked(getItem(page, 1, 'Option Two title 1'))).toBe(true);
        expect(getText(page, 'product-details-price')).toBe('€556.50');
    });

    it('disables an option excluded by the selection of another group and shows its tooltip', () => {
        openStaticConfiguration();

        const excludedItem = getItem(page, 1, 'Option Two title 5');

        expect(isItemDisabled(excludedItem)).toBe(true);
        expect(excludedItem.querySelector('[data-qa="configurator-item-tooltip"]').textContent.trim()).toBe(
            'This option is not compatible with the selected Option One',
        );
    });

    it('posts the selection, the display data, the price and a complete configuration', () => {
        openStaticConfiguration();

        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[configuration]'))).toEqual({
            'option-1': '1',
            'option-2': '1',
        });
        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[displayData]'))).toEqual({
            'Option One': 'Option title 1',
            'Option Two': 'Option Two title 1',
        });
        expect(getFormValue(page, 'productConfigurationInstance[prices][EUR][GROSS_MODE][DEFAULT]')).toBe('55650');
        expect(getFormValue(page, 'productConfigurationInstance[prices][EUR][NET_MODE][DEFAULT]')).toBe('55650');
        expect(getFormValue(page, 'productConfigurationInstance[prices][EUR][priceData]')).toBe('null');
        expect(hasFormField(page, 'productConfigurationInstance[isComplete]')).toBe(true);
        expect(getFormValue(page, 'productConfigurationInstance[configuratorKey]')).toBe('DATE_TIME_CONFIGURATOR');
    });

    it('posts the volume prices of a matching selection as amounts of the request currency', () => {
        openStaticConfiguration();

        selectItem(page, 0, 'Option title 3');
        selectItem(page, 1, 'Option Two title 4');

        expect(JSON.parse(getFormValue(page, 'productConfigurationInstance[prices][EUR][priceData]'))).toEqual({
            volume_prices: [{ quantity: 5, net_price: 58500, gross_price: 59000 }],
        });
    });

    it('posts the lowest available quantity of the selected options for the store of the request', () => {
        openStaticConfiguration();

        selectItem(page, 0, 'Option title 2');

        expect(getFormValue(page, 'productConfigurationInstance[availableQuantity]')).toBe('5');
        expect(page.element.querySelector('[data-qa="product-details-availability-notification"]')).not.toBeNull();
    });

    it('blocks saving a selection without available quantity', () => {
        openStaticConfiguration();

        selectItem(page, 1, 'Option Two title 2');

        expect(page.element.querySelector('[data-qa="product-details-unavailability-notification"]')).not.toBeNull();
        expect(
            page.element.querySelector<HTMLButtonElement>('[data-qa="product-details-submit-button"]').disabled,
        ).toBe(true);
    });

    it('preselects the selection of a reopened configuration', () => {
        openStaticConfiguration('{"option-1":"3","option-2":"4"}');

        expect(isItemChecked(getItem(page, 0, 'Option title 3'))).toBe(true);
        expect(isItemChecked(getItem(page, 1, 'Option Two title 4'))).toBe(true);
        expect(getText(page, 'product-details-price')).toBe('€882.00');
    });
});
