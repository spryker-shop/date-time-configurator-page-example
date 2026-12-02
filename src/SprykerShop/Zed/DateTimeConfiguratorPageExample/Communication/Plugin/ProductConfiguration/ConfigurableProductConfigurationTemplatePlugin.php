<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationTemplatePluginInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class ConfigurableProductConfigurationTemplatePlugin extends AbstractPlugin implements ProductConfigurationTemplatePluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns the configurator key `CONFIGURABLE_PRODUCT`.
     *
     * @api
     */
    public function getConfiguratorKey(): string
    {
        return DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY;
    }

    /**
     * {@inheritDoc}
     * - Returns the path of the Seawater Desalination Skid basis configuration shipped with the module.
     *
     * @api
     */
    public function getTemplateFilePath(): string
    {
        return $this->getConfig()->getConfigurableProductTemplateFilePath();
    }
}
