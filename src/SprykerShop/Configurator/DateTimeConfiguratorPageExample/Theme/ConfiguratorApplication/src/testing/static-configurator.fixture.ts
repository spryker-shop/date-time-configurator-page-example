import { MockConfigurator } from '../services/types';

export const STATIC_CONFIGURATOR: MockConfigurator = {
    data: {
        name: 'Sony SmartWatch 3',
        image: 'https://images.icecat.biz/img/norm/high/24495843-7844.jpg',
        logo: './logo.svg',
    },
    configuration: [
        {
            id: 'option-1',
            label: 'Option One',
            tooltip: 'Tooltip for option one',
            icon: '',
            data: [
                { value: '1', title: 'Option title 1', price: { EUR: 38950, CHF: 36613 } },
                {
                    value: '2',
                    title: 'Option title 2',
                    price: { EUR: 51700, CHF: 48598 },
                    availableQuantity: [{ condition: { store_name: 'DE' }, quantity: 5 }],
                },
                { value: '3', title: 'Option title 3', price: { EUR: 60700, CHF: 57058 } },
            ],
        },
        {
            id: 'option-2',
            label: 'Option Two',
            tooltip: '',
            icon: '',
            data: [
                { value: '1', title: 'Option Two title 1', price: { EUR: 16700, CHF: 15698 } },
                { value: '2', title: 'Option Two title 2', price: { EUR: 21000, CHF: 19740 }, availableQuantity: 0 },
                { value: '3', title: 'Option Two title 3', price: { EUR: 24900, CHF: 23406 } },
                { value: '4', title: 'Option Two title 4', price: { EUR: 27500, CHF: 25850 } },
                {
                    value: '5',
                    title: 'Option Two title 5',
                    price: { EUR: 47300, CHF: 44462 },
                    disabled: {
                        'option-1': {
                            condition: ['1', '3'],
                            tooltip: 'This option is not compatible with the selected Option One',
                        },
                    },
                },
            ],
        },
    ],
    defaults: { 'option-1': '1', 'option-2': '1' },
    volumePrices: [
        {
            condition: { 'option-1': '3', 'option-2': '4' },
            prices: {
                GROSS_MODE: [
                    {
                        quantity: 5,
                        net_price: { EUR: 58500, CHF: 54990 },
                        gross_price: { EUR: 59000, CHF: 55460 },
                    },
                ],
                NET_MODE: [
                    {
                        quantity: 5,
                        net_price: { EUR: 53500, CHF: 50290 },
                        gross_price: { EUR: 54000, CHF: 50760 },
                    },
                ],
            },
        },
    ],
} as unknown as MockConfigurator;
