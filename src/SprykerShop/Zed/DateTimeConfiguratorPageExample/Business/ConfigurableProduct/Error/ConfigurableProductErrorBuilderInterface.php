<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error;

use Generated\Shared\Transfer\ErrorTransfer;

interface ConfigurableProductErrorBuilderInterface
{
    /**
     * @param array<string, string> $parameters
     */
    public function createErrorTransfer(string $messageKey, string $path, array $parameters = []): ErrorTransfer;
}
