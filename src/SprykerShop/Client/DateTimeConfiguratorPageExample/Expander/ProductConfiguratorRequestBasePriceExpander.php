<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Client\DateTimeConfiguratorPageExample\Expander;

use Generated\Shared\Transfer\PriceProductFilterTransfer;
use Generated\Shared\Transfer\ProductConfiguratorRequestDataTransfer;
use Generated\Shared\Transfer\ProductConfiguratorRequestTransfer;
use Spryker\Client\PriceProductStorage\PriceProductStorageClientInterface;
use Spryker\Client\ProductStorage\ProductStorageClientInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

class ProductConfiguratorRequestBasePriceExpander implements ProductConfiguratorRequestBasePriceExpanderInterface
{
    protected const string PRODUCT_CONCRETE_MAPPING_TYPE_SKU = 'sku';

    protected const string KEY_ID_PRODUCT_CONCRETE = 'id_product_concrete';

    protected const string KEY_ID_PRODUCT_ABSTRACT = 'id_product_abstract';

    /**
     * @uses \Spryker\Shared\Price\PriceConfig::PRICE_MODE_GROSS
     */
    protected const string PRICE_MODE_GROSS = 'GROSS_MODE';

    /**
     * @uses \Spryker\Shared\Price\PriceConfig::PRICE_MODE_NET
     */
    protected const string PRICE_MODE_NET = 'NET_MODE';

    protected const int QUANTITY = 1;

    public function __construct(
        protected ProductStorageClientInterface $productStorageClient,
        protected PriceProductStorageClientInterface $priceProductStorageClient
    ) {
    }

    public function expand(ProductConfiguratorRequestTransfer $productConfiguratorRequestTransfer): ProductConfiguratorRequestTransfer
    {
        $productConfiguratorRequestDataTransfer = $productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail();

        if (!$this->isBasePriceResolvable($productConfiguratorRequestDataTransfer)) {
            return $productConfiguratorRequestTransfer;
        }

        $productConcreteStorageData = $this->productStorageClient->findProductConcreteStorageDataByMapping(
            static::PRODUCT_CONCRETE_MAPPING_TYPE_SKU,
            $productConfiguratorRequestDataTransfer->getSkuOrFail(),
            $productConfiguratorRequestDataTransfer->getLocaleNameOrFail(),
        );

        if (!isset($productConcreteStorageData[static::KEY_ID_PRODUCT_CONCRETE], $productConcreteStorageData[static::KEY_ID_PRODUCT_ABSTRACT])) {
            return $productConfiguratorRequestTransfer;
        }

        $idProductConcrete = (int)$productConcreteStorageData[static::KEY_ID_PRODUCT_CONCRETE];
        $idProductAbstract = (int)$productConcreteStorageData[static::KEY_ID_PRODUCT_ABSTRACT];

        $productConfiguratorRequestDataTransfer
            ->setBaseGrossPrice($this->findCatalogPrice($idProductConcrete, $idProductAbstract, static::PRICE_MODE_GROSS))
            ->setBaseNetPrice($this->findCatalogPrice($idProductConcrete, $idProductAbstract, static::PRICE_MODE_NET));

        return $productConfiguratorRequestTransfer;
    }

    protected function isBasePriceResolvable(ProductConfiguratorRequestDataTransfer $productConfiguratorRequestDataTransfer): bool
    {
        return $productConfiguratorRequestDataTransfer->getConfiguratorKey() === DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY
            && $productConfiguratorRequestDataTransfer->getSku();
    }

    protected function findCatalogPrice(int $idProductConcrete, int $idProductAbstract, string $priceMode): ?int
    {
        $priceProductFilterTransfer = (new PriceProductFilterTransfer())
            ->setIdProduct($idProductConcrete)
            ->setIdProductAbstract($idProductAbstract)
            ->setQuantity(static::QUANTITY)
            ->setPriceMode($priceMode);

        return $this->priceProductStorageClient->getResolvedCurrentProductPriceTransfer($priceProductFilterTransfer)->getPrice();
    }
}
