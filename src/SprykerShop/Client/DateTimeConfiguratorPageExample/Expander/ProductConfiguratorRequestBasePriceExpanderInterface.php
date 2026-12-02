<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Client\DateTimeConfiguratorPageExample\Expander;

use Generated\Shared\Transfer\ProductConfiguratorRequestTransfer;

interface ProductConfiguratorRequestBasePriceExpanderInterface
{
    public function expand(ProductConfiguratorRequestTransfer $productConfiguratorRequestTransfer): ProductConfiguratorRequestTransfer;
}
