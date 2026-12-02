<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationDefaultDisplayDataStrategyPluginInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleBusinessFactory getBusinessFactory()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class ConfigurableProductConfigurationDefaultDisplayDataStrategyPlugin extends AbstractPlugin implements ProductConfigurationDefaultDisplayDataStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Applicable to product configurations with the configurator key `CONFIGURABLE_PRODUCT`.
     *
     * @api
     */
    public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
    {
        return $productConfigurationTransfer->getConfiguratorKey() === DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY;
    }

    /**
     * {@inheritDoc}
     * - Returns a JSON object of the group labels and the labels of their default options, in the default locale of the basis.
     *
     * @api
     */
    public function getDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string
    {
        return $this->getBusinessFactory()
            ->createConfigurableProductDefaultDisplayDataBuilder()
            ->buildDefaultDisplayData($productConfigurationTransfer);
    }
}
