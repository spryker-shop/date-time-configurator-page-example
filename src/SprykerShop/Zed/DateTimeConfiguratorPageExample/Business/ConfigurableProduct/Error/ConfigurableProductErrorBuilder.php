<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error;

use Generated\Shared\Transfer\ErrorTransfer;

class ConfigurableProductErrorBuilder implements ConfigurableProductErrorBuilderInterface
{
    /**
     * @uses \Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface::validate()
     */
    public const string PARAMETER_PATH = '%path%';

    /**
     * @param array<string, string> $parameters
     */
    public function createErrorTransfer(string $messageKey, string $path, array $parameters = []): ErrorTransfer
    {
        if ($path !== '') {
            $parameters[static::PARAMETER_PATH] = $path;
        }

        return (new ErrorTransfer())
            ->setMessage($messageKey)
            ->setParameters($parameters);
    }
}
