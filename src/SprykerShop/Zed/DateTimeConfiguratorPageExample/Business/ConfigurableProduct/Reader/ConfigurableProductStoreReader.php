<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

use Generated\Shared\Transfer\StoreTransfer;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use Spryker\Zed\Store\Business\StoreFacadeInterface;

class ConfigurableProductStoreReader implements ConfigurableProductStoreReaderInterface
{
    public function __construct(
        protected ProductFacadeInterface $productFacade,
        protected StoreFacadeInterface $storeFacade
    ) {
    }

    /**
     * @return list<string>
     */
    public function getStoreNames(): array
    {
        return array_values(array_map(
            fn (StoreTransfer $storeTransfer): string => $storeTransfer->getNameOrFail(),
            $this->storeFacade->getAllStores(),
        ));
    }

    /**
     * @return array<string, list<string>>|null
     */
    public function findCurrencyCodesByStoreName(int $idProductConcrete): ?array
    {
        $idProductAbstract = $this->productFacade->findProductAbstractIdByConcreteId($idProductConcrete);
        if ($idProductAbstract === null) {
            return null;
        }

        $productAbstractTransfer = $this->productFacade->findProductAbstractById($idProductAbstract);
        if ($productAbstractTransfer === null) {
            return null;
        }

        $storeRelationTransfer = $productAbstractTransfer->getStoreRelation();
        if ($storeRelationTransfer === null) {
            return [];
        }

        $currencyCodesByStoreName = [];
        foreach ($storeRelationTransfer->getStores() as $storeTransfer) {
            $currencyCodesByStoreName[$storeTransfer->getNameOrFail()] = array_values($storeTransfer->getAvailableCurrencyIsoCodes());
        }

        return $currencyCodesByStoreName;
    }
}
