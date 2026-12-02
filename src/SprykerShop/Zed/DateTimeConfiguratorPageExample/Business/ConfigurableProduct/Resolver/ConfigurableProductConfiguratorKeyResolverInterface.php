<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ConfigurableProductConfiguratorKeyResolverInterface
{
    public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string;
}
