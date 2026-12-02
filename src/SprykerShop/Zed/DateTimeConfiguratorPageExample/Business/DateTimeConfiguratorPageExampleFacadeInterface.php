<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business;

use Generated\Shared\Transfer\ProductAvailabilityCriteriaTransfer;
use Generated\Shared\Transfer\ProductConcreteAvailabilityTransfer;
use Generated\Shared\Transfer\StoreTransfer;
use Psr\Log\LoggerInterface;

interface DateTimeConfiguratorPageExampleFacadeInterface
{
    /**
     * Specification:
     * - Calculates availability for product configuration.
     * - Returns the availability of the product when the product configuration has no available quantity.
     * - Returns the lower of the product's availability and the available quantity of the product configuration.
     * - Returns the available quantity of the product configuration for a product that is never out of stock or has no availability.
     *
     * @api
     */
    public function findProductConcreteAvailability(
        string $sku,
        StoreTransfer $storeTransfer,
        ?ProductAvailabilityCriteriaTransfer $productAvailabilityCriteriaTransfer = null
    ): ?ProductConcreteAvailabilityTransfer;

    /**
     * Specification:
     * - Copies frontend dist directory to the configurator public folder.
     * - Returns true on success.
     * - Logs errors and returns false on error.
     *
     * @api
     */
    public function buildProductConfigurationFrontend(LoggerInterface $logger): bool;
}
