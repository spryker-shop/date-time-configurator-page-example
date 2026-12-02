import { ChangeDetectionStrategy, Component, ElementRef, OnDestroy, OnInit, ViewChild } from '@angular/core';
import { AsyncPipe } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { Subject } from 'rxjs';
import { delay, switchMap, takeUntil, tap } from 'rxjs/operators';
import { ProductService } from '../../services/product.service';
import { ConfiguratorService } from '../../services/configurator.service';
import { PRICE_MODE_GROSS, PRICE_MODE_NET } from '../../basis/basis-evaluator';
import { ConfiguratorGroupComponent } from '../configurator-group/configurator-group.component';

@Component({
    selector: 'app-product-configurator',
    templateUrl: './product-configurator.component.html',
    changeDetection: ChangeDetectionStrategy.OnPush,
    standalone: true,
    imports: [AsyncPipe, FormsModule, ConfiguratorGroupComponent],
})
export class ProductConfiguratorComponent implements OnInit, OnDestroy {
    constructor(
        private productService: ProductService,
        private configuratorService: ConfiguratorService,
    ) {}

    @ViewChild('form') form: ElementRef<HTMLFormElement>;

    protected readonly priceModeGross = PRICE_MODE_GROSS;

    protected readonly priceModeNet = PRICE_MODE_NET;

    state$ = this.configuratorService.state$;

    sendMetaData$ = new Subject<void>();
    metaData$ = this.sendMetaData$.pipe(
        switchMap(() => {
            const formData = new FormData(this.form.nativeElement);

            return this.productService.getMetaData(formData);
        }),
    );

    destroy$ = new Subject<void>();
    submitForm$ = this.metaData$.pipe(
        takeUntil(this.destroy$),
        delay(50),
        tap(() => this.form.nativeElement.submit()),
    );

    ngOnInit(): void {
        this.submitForm$.subscribe();
    }

    ngOnDestroy(): void {
        this.destroy$.next();
        this.destroy$.complete();
    }

    onSelectionChange(value: string | null, groupId: string): void {
        this.configuratorService.updateSelection(groupId, value);
    }
}
