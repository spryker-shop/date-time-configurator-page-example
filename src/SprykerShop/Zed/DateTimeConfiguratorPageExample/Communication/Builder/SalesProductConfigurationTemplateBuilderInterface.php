<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Builder;

use Generated\Shared\Transfer\SalesProductConfigurationTemplateTransfer;

interface SalesProductConfigurationTemplateBuilderInterface
{
    public function buildSalesProductConfigurationTemplate(string $displayData): SalesProductConfigurationTemplateTransfer;
}
