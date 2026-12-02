import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { TranslateService } from '@ngx-translate/core';
import { Observable, Subject, catchError, defer, map, merge, of, scan, shareReplay, startWith, switchMap } from 'rxjs';
import { environment } from '../environments/environment';
import { getDefaultSelection, sanitizeSelection } from '../basis/basis-evaluator';
import { Basis, Selection, parseConfiguration } from '../basis/configuration-document';
import { createBasisStateFactory } from './basis-engine';
import { ProductService } from './product.service';
import { createStaticFileState } from './static-file-engine';
import { ConfiguratorState, MockConfigurator, SelectionUpdate, ServerData } from './types';

export const ASSETS = !environment.production ? '' : './dist';
const CONFIGURATOR = !environment.production ? `${ASSETS}/assets/data/configurator.json` : './configurator.json';
const LOGO = `${ASSETS}/assets/logo.svg`;

// Glossary shipped inside the application bundle.
export const APP_I18N_PREFIX = `${ASSETS}/assets/i18n/`;

// Optional project glossary located next to configurator.json. Keys defined here
// override the bundled glossary, letting projects extend translations without a rebuild.
export const PROJECT_I18N_PREFIX = !environment.production ? `${ASSETS}/assets/data/i18n/` : './i18n/';

interface ConfiguratorSource {
    initialSelection: Record<string, string>;
    createState(selection: Record<string, string>): ConfiguratorState;
}

@Injectable({ providedIn: 'root' })
export class ConfiguratorService {
    constructor(
        private http: HttpClient,
        private product: ProductService,
        private translate: TranslateService,
    ) {}

    private readonly selectionUpdates$ = new Subject<SelectionUpdate>();

    readonly state$: Observable<ConfiguratorState> = this.product.getData().pipe(
        switchMap((productData) =>
            defer(() => this.loadSource(productData as ServerData)).pipe(
                switchMap((source) => this.createStates(source)),
                catchError((error: unknown) => {
                    console.error('The configurator cannot show the configuration of the request.', error);

                    return of(createInvalidState(productData as ServerData));
                }),
            ),
        ),
        shareReplay({ bufferSize: 1, refCount: true }),
    );

    readonly loading$ = merge(this.product.getData().pipe(map(() => true)), this.state$.pipe(map(() => false))).pipe(
        startWith(true),
    );

    readonly dirty$ = this.state$.pipe(
        map((state) => JSON.stringify(state.selection) !== JSON.stringify(state.defaults)),
    );

    updateSelection(groupId: string, optionValue: string | null): void {
        this.updateSelections({ [groupId]: optionValue });
    }

    updateSelections(selectionUpdate: SelectionUpdate): void {
        this.selectionUpdates$.next(selectionUpdate);
    }

    private createStates(source: ConfiguratorSource): Observable<ConfiguratorState> {
        const initialState = source.createState(source.initialSelection);

        return this.selectionUpdates$.pipe(
            scan((state, update) => source.createState(applySelectionUpdate(state.selection, update)), initialState),
            startWith(initialState),
        );
    }

    private loadSource(productData: ServerData): Observable<ConfiguratorSource> {
        const parsedConfiguration = parseConfiguration(productData.configuration);

        switch (parsedConfiguration.kind) {
            case 'document': {
                const { basis, basisHash, selection } = parsedConfiguration.document;

                return of(
                    this.createBasisSource(basis, basisHash, () => sanitizeSelection(basis, selection), productData),
                );
            }
            case 'basis':
                return of(
                    this.createBasisSource(
                        parsedConfiguration.basis,
                        productData.configuration_hash ?? null,
                        () => getDefaultSelection(parsedConfiguration.basis),
                        productData,
                    ),
                );
            case 'invalid':
                return of(createInvalidSource(productData));
            case 'static':
                return this.http.get<MockConfigurator>(CONFIGURATOR).pipe(
                    map((configurator) => ({
                        initialSelection: parsedConfiguration.selection,
                        createState: (selection: Record<string, string>) =>
                            createStaticFileState(configurator, selection, productData),
                    })),
                );
        }
    }

    private createBasisSource(
        basis: Basis,
        basisHash: string | null,
        resolveInitialSelection: () => Selection,
        productData: ServerData,
    ): ConfiguratorSource {
        try {
            const createState = createBasisStateFactory(basis, basisHash, productData, LOGO, (key, parameters) =>
                this.translate.instant(key, parameters),
            );
            let isBroken = false;

            return {
                initialSelection: resolveInitialSelection(),
                createState: (selection: Selection) => {
                    if (isBroken) {
                        return createInvalidState(productData);
                    }

                    try {
                        return createState(selection);
                    } catch (error) {
                        console.error('The basis of the configuration cannot be evaluated.', error);
                        isBroken = true;

                        return createInvalidState(productData);
                    }
                },
            };
        } catch (error) {
            console.error('The basis of the configuration cannot be evaluated.', error);

            return createInvalidSource(productData);
        }
    }
}

function createInvalidSource(productData: ServerData): ConfiguratorSource {
    return { initialSelection: {}, createState: () => createInvalidState(productData) };
}

function applySelectionUpdate(selection: Record<string, string>, update: SelectionUpdate): Record<string, string> {
    const updatedSelection = { ...selection };

    for (const [groupId, optionValue] of Object.entries(update)) {
        if (optionValue === null) {
            delete updatedSelection[groupId];

            continue;
        }

        updatedSelection[groupId] = optionValue;
    }

    return updatedSelection;
}

function createInvalidState(productData: ServerData): ConfiguratorState {
    return {
        mode: 'invalid',
        productData,
        product: { name: productData.sku, image: '', logo: LOGO },
        groups: [],
        selection: {},
        defaults: {},
        price: null,
        isIndicativePrice: false,
        volumePrices: [],
        volumePriceOffers: [],
        availabilityLimitOffers: [],
        availableQuantity: null,
        missingRequiredGroupLabels: [],
        submission: {
            configuration: '',
            displayData: '',
            grossPrice: null,
            netPrice: null,
            priceData: null,
            isComplete: false,
            availableQuantity: null,
        },
        debug: false,
    };
}
