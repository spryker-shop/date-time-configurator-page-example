<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;

interface ConfigurableProductSchemaValidatorInterface
{
    public function validate(mixed $decodedBasis): ErrorCollectionTransfer;
}
