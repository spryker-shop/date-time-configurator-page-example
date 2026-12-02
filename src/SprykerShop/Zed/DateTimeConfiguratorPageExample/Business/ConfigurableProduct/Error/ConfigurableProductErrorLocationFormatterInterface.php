<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error;

use Generated\Shared\Transfer\ErrorCollectionTransfer;

interface ConfigurableProductErrorLocationFormatterInterface
{
    /**
     * @param array<mixed> $basis
     */
    public function formatErrorLocations(ErrorCollectionTransfer $errorCollectionTransfer, array $basis): ErrorCollectionTransfer;
}
