<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;

interface ConfigurableProductBasisValidatorInterface
{
    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer;
}
