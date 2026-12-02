<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection;

use Generated\Shared\Transfer\ErrorCollectionTransfer;

interface ConfigurableProductSelectionValidatorInterface
{
    /**
     * @param array<string, string> $selection Option keys by group key.
     * @param list<array<string, mixed>> $rules
     * @param array<string, string> $pathsByGroupKey The path a violation is reported at, by the group the violated rule targets.
     */
    public function validateSelection(
        array $selection,
        array $rules,
        array $pathsByGroupKey,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer;
}
