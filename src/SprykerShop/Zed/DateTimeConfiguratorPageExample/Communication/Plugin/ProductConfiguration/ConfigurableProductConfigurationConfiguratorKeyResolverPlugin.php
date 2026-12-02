<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationConfiguratorKeyResolverPluginInterface;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleBusinessFactory getBusinessFactory()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class ConfigurableProductConfigurationConfiguratorKeyResolverPlugin extends AbstractPlugin implements ProductConfigurationConfiguratorKeyResolverPluginInterface
{
    /**
     * {@inheritDoc}
     * - Recognizes a JSON object with a `schemaVersion` property as a basis configuration of the configurable product configurator.
     * - Returns the configurator key `CONFIGURABLE_PRODUCT` for a basis configuration.
     *
     * @api
     */
    public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string
    {
        return $this->getBusinessFactory()
            ->createConfigurableProductConfiguratorKeyResolver()
            ->findConfiguratorKey($productConfigurationTransfer);
    }
}
