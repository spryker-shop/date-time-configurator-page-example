<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\ProductConfigurationCartWidget;

use Generated\Shared\Transfer\ProductConfigurationInstanceTransfer;
use Generated\Shared\Transfer\ProductConfigurationTemplateTransfer;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Yves\ProductConfigurationCartWidgetExtension\Dependency\Plugin\CartProductConfigurationRenderStrategyPluginInterface;

/**
 * @method \SprykerShop\Yves\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleFactory getFactory()
 */
class ExampleDateTimeCartProductConfigurationRenderStrategyPlugin extends AbstractPlugin implements CartProductConfigurationRenderStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Applicable to the configurations of the configurator keys of this module.
     *
     * @api
     */
    public function isApplicable(ProductConfigurationInstanceTransfer $productConfigurationInstance): bool
    {
        return in_array($productConfigurationInstance->getConfiguratorKey(), DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS, true);
    }

    /**
     * {@inheritDoc}
     * - Renders the display data as a list of options.
     * - Display data indexed by locale name renders the entry of the current locale.
     *
     * @api
     */
    public function getTemplate(ProductConfigurationInstanceTransfer $productConfigurationInstance): ProductConfigurationTemplateTransfer
    {
        return $this->getFactory()
            ->createProductConfigurationTemplateBuilder()
            ->buildProductConfigurationTemplate($productConfigurationInstance->getDisplayDataOrFail(), $this->getLocale());
    }
}
