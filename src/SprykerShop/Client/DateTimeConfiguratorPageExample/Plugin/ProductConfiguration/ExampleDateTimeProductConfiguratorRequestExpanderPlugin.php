<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Client\DateTimeConfiguratorPageExample\Plugin\ProductConfiguration;

use Generated\Shared\Transfer\ProductConfiguratorRequestTransfer;
use Spryker\Client\Kernel\AbstractPlugin;
use Spryker\Client\ProductConfigurationExtension\Dependency\Plugin\ProductConfiguratorRequestExpanderPluginInterface;

/**
 * @method \SprykerShop\Client\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleFactory getFactory()
 */
class ExampleDateTimeProductConfiguratorRequestExpanderPlugin extends AbstractPlugin implements ProductConfiguratorRequestExpanderPluginInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     */
    public function expand(
        ProductConfiguratorRequestTransfer $productConfiguratorRequestTransfer
    ): ProductConfiguratorRequestTransfer {
        $productConfiguratorRequestTransfer->setAccessTokenRequestUrl($this->createConfiguratorUrl());

        return $this->getFactory()
            ->createProductConfiguratorRequestBasePriceExpander()
            ->expand($productConfiguratorRequestTransfer);
    }

    protected function createConfiguratorUrl(): string
    {
        return sprintf(
            '%s://%s',
            getenv('SPRYKER_PRODUCT_CONFIGURATOR_PORT') === '443' ? 'https' : 'http',
            getenv('SPRYKER_PRODUCT_CONFIGURATOR_HOST') ?: '',
        );
    }
}
