<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

class ConfigurableProductConfiguratorKeyResolver implements ConfigurableProductConfiguratorKeyResolverInterface
{
    protected const string KEY_SCHEMA_VERSION = 'schemaVersion';

    protected const string PATTERN_PROPERTY = '/"%s"\s*:/';

    public function findConfiguratorKey(ProductConfigurationTransfer $productConfigurationTransfer): ?string
    {
        if (!$this->hasSchemaVersion((string)$productConfigurationTransfer->getDefaultConfiguration())) {
            return null;
        }

        return DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY;
    }

    protected function hasSchemaVersion(string $defaultConfiguration): bool
    {
        if (!json_validate($defaultConfiguration)) {
            return preg_match(sprintf(static::PATTERN_PROPERTY, preg_quote(static::KEY_SCHEMA_VERSION, '/')), $defaultConfiguration) === 1;
        }

        $basis = json_decode($defaultConfiguration, true);

        return is_array($basis) && array_key_exists(static::KEY_SCHEMA_VERSION, $basis);
    }
}
