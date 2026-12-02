import { afterEach, describe, expect, it } from 'vitest';
import { TestBed } from '@angular/core/testing';
import { provideHttpClient } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { provideTranslateService } from '@ngx-translate/core';
import seawaterDesalinationSkid from '../../../../../../../../../resources/configurable-product/seawater-desalination-skid.basis.json';
import { TOKEN_DATA } from '../../testing/configurator-test-bed';
import { HeaderComponent } from './header.component';

describe('header', () => {
    afterEach(() => {
        TestBed.inject(HttpTestingController).verify();
    });

    it('shows the product name of the basis in the locale of the shopper', () => {
        TestBed.configureTestingModule({
            imports: [HeaderComponent],
            providers: [
                provideHttpClient(),
                provideHttpClientTesting(),
                provideTranslateService({ fallbackLang: 'en_US' }),
            ],
        });
        const fixture = TestBed.createComponent(HeaderComponent);
        fixture.detectChanges();

        TestBed.inject(HttpTestingController)
            .expectOne((request) => request.url === '/' && request.params.has('getConfigurationByToken'))
            .flush({
                data: { ...TOKEN_DATA, locale_name: 'de_DE', configuration: JSON.stringify(seawaterDesalinationSkid) },
            });
        fixture.detectChanges();

        expect(fixture.nativeElement.querySelector('[data-qa="header-heading"]').textContent).toContain(
            'Meerwasserentsalzungsanlage (Skid)',
        );
    });
});
