<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample\Builder;

use Generated\Shared\Transfer\ProductConfigurationTemplateTransfer;

interface ProductConfigurationTemplateBuilderInterface
{
    public function buildProductConfigurationTemplate(string $displayData, string $localeName): ProductConfigurationTemplateTransfer;
}
