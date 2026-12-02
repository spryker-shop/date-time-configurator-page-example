<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Client\DateTimeConfiguratorPageExample;

use Spryker\Client\Kernel\AbstractFactory;
use Spryker\Client\PriceProductStorage\PriceProductStorageClientInterface;
use Spryker\Client\ProductStorage\ProductStorageClientInterface;
use SprykerShop\Client\DateTimeConfiguratorPageExample\Expander\ProductConfiguratorRequestBasePriceExpander;
use SprykerShop\Client\DateTimeConfiguratorPageExample\Expander\ProductConfiguratorRequestBasePriceExpanderInterface;

class DateTimeConfiguratorPageExampleFactory extends AbstractFactory
{
    public function createProductConfiguratorRequestBasePriceExpander(): ProductConfiguratorRequestBasePriceExpanderInterface
    {
        return new ProductConfiguratorRequestBasePriceExpander(
            $this->getProductStorageClient(),
            $this->getPriceProductStorageClient(),
        );
    }

    public function getProductStorageClient(): ProductStorageClientInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::CLIENT_PRODUCT_STORAGE);
    }

    public function getPriceProductStorageClient(): PriceProductStorageClientInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::CLIENT_PRICE_PRODUCT_STORAGE);
    }
}
