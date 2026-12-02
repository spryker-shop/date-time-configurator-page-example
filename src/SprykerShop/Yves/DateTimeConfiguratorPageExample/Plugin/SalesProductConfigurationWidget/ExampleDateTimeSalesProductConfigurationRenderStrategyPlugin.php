<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\SalesProductConfigurationWidget;

use Generated\Shared\Transfer\ProductConfigurationTemplateTransfer;
use Generated\Shared\Transfer\SalesOrderItemConfigurationTransfer;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Yves\SalesProductConfigurationWidgetExtension\Dependency\Plugin\SalesProductConfigurationRenderStrategyPluginInterface;

/**
 * @method \SprykerShop\Yves\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleFactory getFactory()
 */
class ExampleDateTimeSalesProductConfigurationRenderStrategyPlugin extends AbstractPlugin implements SalesProductConfigurationRenderStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Applicable to the configurations of the configurator keys of this module.
     *
     * @api
     */
    public function isApplicable(SalesOrderItemConfigurationTransfer $salesOrderItemConfigurationTransfer): bool
    {
        return in_array($salesOrderItemConfigurationTransfer->getConfiguratorKey(), DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS, true);
    }

    /**
     * {@inheritDoc}
     * - Renders the display data as a list of options.
     * - Display data indexed by locale name renders the entry of the current locale.
     *
     * @api
     */
    public function getTemplate(SalesOrderItemConfigurationTransfer $salesOrderItemConfigurationTransfer): ProductConfigurationTemplateTransfer
    {
        return $this->getFactory()
            ->createProductConfigurationTemplateBuilder()
            ->buildProductConfigurationTemplate($salesOrderItemConfigurationTransfer->getDisplayDataOrFail(), $this->getLocale());
    }
}
