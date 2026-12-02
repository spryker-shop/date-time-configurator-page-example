import { ChangeDetectionStrategy, Component, EventEmitter, Input, Output } from '@angular/core';
import { TranslatePipe } from '@ngx-translate/core';
import { ConfiguratorGroupView, ConfiguratorOptionView } from '../../services/types';
import { ConfiguratorItemComponent } from '../configurator-item/configurator-item.component';

@Component({
    selector: 'app-configurator-group',
    templateUrl: './configurator-group.component.html',
    styleUrl: './configurator-group.component.scss',
    changeDetection: ChangeDetectionStrategy.OnPush,
    standalone: true,
    imports: [TranslatePipe, ConfiguratorItemComponent],
})
export class ConfiguratorGroupComponent {
    @Input({ required: true }) currency: string;
    @Input({ required: true }) group: ConfiguratorGroupView;
    @Input({ required: true }) selection: Record<string, string>;
    @Output() selectionChange = new EventEmitter<string | null>();

    isChecked(option: ConfiguratorOptionView): boolean {
        return this.selection[this.group.id] === option.value;
    }

    onOptionSelect(option: ConfiguratorOptionView): void {
        if (!this.isChecked(option)) {
            this.selectionChange.emit(option.value);

            return;
        }

        if (this.group.isClearable) {
            this.selectionChange.emit(null);
        }
    }
}
