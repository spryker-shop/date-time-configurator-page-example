<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder;

use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ConfigurableProductSummaryTemplateBuilderInterface
{
    public function buildSummaryTemplate(
        ProductConfigurationTransfer $productConfigurationTransfer,
        string $localeName
    ): ProductConfigurationSummaryTemplateTransfer;
}
