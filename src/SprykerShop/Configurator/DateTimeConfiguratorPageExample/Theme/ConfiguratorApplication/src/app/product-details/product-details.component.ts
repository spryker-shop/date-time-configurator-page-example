import { ChangeDetectionStrategy, Component, ViewChild } from '@angular/core';
import { AsyncPipe, CurrencyPipe } from '@angular/common';
import { TranslatePipe } from '@ngx-translate/core';
import { ConfiguratorService } from '../../services/configurator.service';
import { ConfiguratorAvailabilityLimitOfferView, ConfiguratorVolumePriceOfferView } from '../../services/types';
import { ConfigurePricePipe } from '../../utils/configure-price.pipe';
import { ProductConfiguratorComponent } from '../product-configurator/product-configurator.component';

const TRANSLATION_KEY_AVAILABLE_QUANTITY = 'product.availableQuantity';
const TRANSLATION_KEY_AVAILABLE_QUANTITY_ONE = 'product.availableQuantityOne';
const SINGLE_ITEM_QUANTITY = 1;

@Component({
    selector: 'app-product-details',
    templateUrl: './product-details.component.html',
    styleUrl: './product-details.component.scss',
    changeDetection: ChangeDetectionStrategy.OnPush,
    standalone: true,
    imports: [AsyncPipe, CurrencyPipe, TranslatePipe, ConfigurePricePipe, ProductConfiguratorComponent],
})
export class ProductDetailsComponent {
    constructor(private configuratorService: ConfiguratorService) {}

    @ViewChild('configurator') configurator: ProductConfiguratorComponent;

    state$ = this.configuratorService.state$;

    onSubmit(): void {
        this.configurator.sendMetaData$.next();
    }

    onVolumePriceOfferSelect(volumePriceOffer: ConfiguratorVolumePriceOfferView): void {
        this.configuratorService.updateSelections(volumePriceOffer.selectionUpdate);
    }

    onAvailabilityLimitOfferSelect(availabilityLimitOffer: ConfiguratorAvailabilityLimitOfferView): void {
        this.configuratorService.updateSelections(availabilityLimitOffer.selectionUpdate);
    }

    getAvailableQuantityTranslationKey(availableQuantity: number): string {
        return availableQuantity === SINGLE_ITEM_QUANTITY
            ? TRANSLATION_KEY_AVAILABLE_QUANTITY_ONE
            : TRANSLATION_KEY_AVAILABLE_QUANTITY;
    }
}
