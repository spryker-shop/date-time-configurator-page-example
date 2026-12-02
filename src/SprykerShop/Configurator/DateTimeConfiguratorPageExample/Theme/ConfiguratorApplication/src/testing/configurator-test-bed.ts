import { ComponentFixture, TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { provideTranslateService } from '@ngx-translate/core';
import { ProductDetailsComponent } from '../app/product-details/product-details.component';
import { ServerData } from '../services/types';

export const TOKEN_DATA: ServerData = {
    sku: '093_24495843',
    item_group_key: '',
    quantity: 1,
    configurator_key: 'DATE_TIME_CONFIGURATOR',
    customer_reference: 'DE--1',
    store_name: 'DE',
    currency_code: 'EUR',
    locale_name: 'en_US',
    price_mode: 'GROSS_MODE',
    source_type: 'SOURCE_TYPE_PDP',
    back_url: 'https://yves.eu.spryker.local/en/sony-smartwatch-3-93',
    submit_url: 'https://yves.eu.spryker.local/product-configurator-gateway/response',
    id_wishlist_item: '',
    shopping_list_item_uuid: '',
    configuration: '',
    display_data: '',
};

export const STATIC_CONFIGURATOR_URL = '/assets/data/configurator.json';

export interface ConfiguratorPage {
    fixture: ComponentFixture<ProductDetailsComponent>;
    element: HTMLElement;
    httpTesting: HttpTestingController;
}

export function createConfiguratorPage(): ConfiguratorPage {
    TestBed.configureTestingModule({
        imports: [ProductDetailsComponent],
        providers: [
            provideHttpClient(),
            provideHttpClientTesting(),
            provideTranslateService({ fallbackLang: 'en_US' }),
        ],
    });

    const fixture = TestBed.createComponent(ProductDetailsComponent);

    return {
        fixture,
        element: fixture.nativeElement as HTMLElement,
        httpTesting: TestBed.inject(HttpTestingController),
    };
}

export function flushTokenData(page: ConfiguratorPage, tokenData: Partial<ServerData>): void {
    page.fixture.detectChanges();
    page.httpTesting
        .expectOne((request) => request.url === '/' && request.params.has('getConfigurationByToken'))
        .flush({ data: { ...TOKEN_DATA, ...tokenData } });
    page.fixture.detectChanges();
}

export function flushStaticConfiguration(page: ConfiguratorPage, configuration: unknown): void {
    page.httpTesting.expectOne(STATIC_CONFIGURATOR_URL).flush(configuration);
    page.fixture.detectChanges();
}

export function getGroups(page: ConfiguratorPage): HTMLElement[] {
    return Array.from(page.element.querySelectorAll<HTMLElement>('app-configurator-group'));
}

export function getGroupHeadings(page: ConfiguratorPage): string[] {
    return Array.from(page.element.querySelectorAll('[data-qa="configurator-group-heading"]')).map((heading) =>
        heading.textContent.trim(),
    );
}

export function getItems(group: HTMLElement): HTMLElement[] {
    return Array.from(group.querySelectorAll<HTMLElement>('app-configurator-item'));
}

export function getItem(page: ConfiguratorPage, groupIndex: number, title: string): HTMLElement {
    const item = getItems(getGroups(page)[groupIndex]).find((candidate) =>
        candidate.querySelector('[data-qa="configurator-item-label"]').textContent.includes(title),
    );

    if (!item) {
        throw new Error(`No option "${title}" in group ${groupIndex}.`);
    }

    return item;
}

export function selectItem(page: ConfiguratorPage, groupIndex: number, title: string): void {
    getItem(page, groupIndex, title).querySelector<HTMLElement>('[data-qa="configurator-item-label"]').click();
    page.fixture.detectChanges();
}

export function isItemDisabled(item: HTMLElement): boolean {
    return item.querySelector<HTMLInputElement>('[data-qa="configurator-item-input"]').disabled;
}

export function isItemChecked(item: HTMLElement): boolean {
    return item.querySelector<HTMLInputElement>('[data-qa="configurator-item-input"]').hasAttribute('checked');
}

export function getText(page: ConfiguratorPage, dataQa: string): string | null {
    return page.element.querySelector(`[data-qa="${dataQa}"]`)?.textContent.trim() ?? null;
}

export function getFormValue(page: ConfiguratorPage, name: string): string | null {
    return page.element.querySelector<HTMLInputElement>(`form input[name="${name}"]`)?.value ?? null;
}

export function hasFormField(page: ConfiguratorPage, name: string): boolean {
    return page.element.querySelector(`form input[name="${name}"]`) !== null;
}
