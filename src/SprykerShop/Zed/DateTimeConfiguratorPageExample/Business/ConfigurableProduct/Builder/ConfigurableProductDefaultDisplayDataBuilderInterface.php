<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder;

use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ConfigurableProductDefaultDisplayDataBuilderInterface
{
    public function buildDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string;
}
