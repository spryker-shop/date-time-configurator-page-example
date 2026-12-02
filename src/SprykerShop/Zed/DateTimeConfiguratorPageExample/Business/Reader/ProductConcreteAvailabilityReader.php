<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Reader;

use Generated\Shared\Transfer\ProductAvailabilityCriteriaTransfer;
use Generated\Shared\Transfer\ProductConcreteAvailabilityTransfer;
use Generated\Shared\Transfer\StoreTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Dependency\Facade\DateTimeConfiguratorPageExampleToAvailabilityFacadeInterface;

class ProductConcreteAvailabilityReader implements ProductConcreteAvailabilityReaderInterface
{
    /**
     * @var \SprykerShop\Zed\DateTimeConfiguratorPageExample\Dependency\Facade\DateTimeConfiguratorPageExampleToAvailabilityFacadeInterface
     */
    protected $availabilityFacade;

    public function __construct(DateTimeConfiguratorPageExampleToAvailabilityFacadeInterface $availabilityFacade)
    {
        $this->availabilityFacade = $availabilityFacade;
    }

    public function findProductConcreteAvailabilityForStore(
        string $sku,
        StoreTransfer $storeTransfer,
        ?ProductAvailabilityCriteriaTransfer $productAvailabilityCriteriaTransfer = null
    ): ?ProductConcreteAvailabilityTransfer {
        if (!$productAvailabilityCriteriaTransfer) {
            return null;
        }

        return $this->resolveProductConfigurationAvailability($sku, $storeTransfer, $productAvailabilityCriteriaTransfer);
    }

    protected function resolveProductConfigurationAvailability(
        string $sku,
        StoreTransfer $storeTransfer,
        ProductAvailabilityCriteriaTransfer $productAvailabilityCriteriaTransfer
    ): ?ProductConcreteAvailabilityTransfer {
        $productConfigurationAvailabilityQuantity = $productAvailabilityCriteriaTransfer->getProductConfigurationInstanceOrFail()
            ->getAvailableQuantity();

        $productConcreteAvailabilityTransfer = $this->availabilityFacade->findOrCreateProductConcreteAvailabilityBySkuForStore(
            $sku,
            $storeTransfer,
            $this->createProductAvailabilityCriteriaCopyWithoutProductConfigurationInstance($productAvailabilityCriteriaTransfer),
        );

        if ($productConfigurationAvailabilityQuantity === null) {
            return $productConcreteAvailabilityTransfer;
        }

        $productConfigurationAvailabilityQuantity = (int)$productConfigurationAvailabilityQuantity;

        if (!$productConcreteAvailabilityTransfer || $productConcreteAvailabilityTransfer->getIsNeverOutOfStock()) {
            return $this->createProductConcreteAvailabilityTransfer($sku, $productConfigurationAvailabilityQuantity);
        }

        if ($productConcreteAvailabilityTransfer->getAvailabilityOrFail()->lessThan($productConfigurationAvailabilityQuantity)) {
            return $productConcreteAvailabilityTransfer;
        }

        return $this->createProductConcreteAvailabilityTransfer($sku, $productConfigurationAvailabilityQuantity);
    }

    protected function createProductConcreteAvailabilityTransfer(
        string $sku,
        int $productConfigurationAvailabilityQuantity
    ): ProductConcreteAvailabilityTransfer {
        return (new ProductConcreteAvailabilityTransfer())
            ->setAvailability($productConfigurationAvailabilityQuantity)
            ->setSku($sku);
    }

    protected function createProductAvailabilityCriteriaCopyWithoutProductConfigurationInstance(
        ProductAvailabilityCriteriaTransfer $productAvailabilityCriteriaTransfer
    ): ProductAvailabilityCriteriaTransfer {
        $productAvailabilityCriteriaTransferCopy = (new ProductAvailabilityCriteriaTransfer())
            ->fromArray($productAvailabilityCriteriaTransfer->toArray());

        return $productAvailabilityCriteriaTransferCopy->setProductConfigurationInstance(null);
    }
}
