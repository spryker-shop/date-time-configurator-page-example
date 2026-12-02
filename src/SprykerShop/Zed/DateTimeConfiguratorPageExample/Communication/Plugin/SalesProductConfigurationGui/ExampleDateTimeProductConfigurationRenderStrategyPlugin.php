<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\SalesProductConfigurationGui;

use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\SalesProductConfigurationTemplateTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\SalesProductConfigurationGuiExtension\Dependency\Plugin\ProductConfigurationRenderStrategyPluginInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacade getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\DateTimeConfiguratorPageExampleCommunicationFactory getFactory()
 */
class ExampleDateTimeProductConfigurationRenderStrategyPlugin extends AbstractPlugin implements ProductConfigurationRenderStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Applicable to items with a configuration of the configurator keys of this module.
     *
     * @api
     */
    public function isApplicable(ItemTransfer $itemTransfer): bool
    {
        return $itemTransfer->getSalesOrderItemConfiguration() !== null
            && in_array($itemTransfer->getSalesOrderItemConfiguration()->getConfiguratorKey(), DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS, true);
    }

    /**
     * {@inheritDoc}
     * - Renders the display data as a list of options.
     * - Display data indexed by locale name renders the entry of the current locale.
     *
     * @api
     */
    public function getTemplate(ItemTransfer $itemTransfer): SalesProductConfigurationTemplateTransfer
    {
        return $this->getFactory()
            ->createSalesProductConfigurationTemplateBuilder()
            ->buildSalesProductConfigurationTemplate($itemTransfer->getSalesOrderItemConfigurationOrFail()->getDisplayDataOrFail());
    }
}
