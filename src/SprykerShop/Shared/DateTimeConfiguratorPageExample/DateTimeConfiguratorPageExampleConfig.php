<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Shared\DateTimeConfiguratorPageExample;

use Spryker\Shared\Kernel\AbstractSharedConfig;

class DateTimeConfiguratorPageExampleConfig extends AbstractSharedConfig
{
    /**
     * Specification:
     * - Configurator key of the products configured with the configuration file of the configurator host.
     *
     * @api
     */
    public const string DATE_TIME_CONFIGURATOR_KEY = 'DATE_TIME_CONFIGURATOR';

    /**
     * Specification:
     * - Configurator key of the products whose default configuration is a basis configuration of the configurable product configurator.
     *
     * @api
     */
    public const string CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY = 'CONFIGURABLE_PRODUCT';

    /**
     * Specification:
     * - Configurator keys whose product configurations the plugins of this module render and check for availability.
     *
     * @api
     *
     * @var list<string>
     */
    public const array CONFIGURATOR_KEYS = [
        self::DATE_TIME_CONFIGURATOR_KEY,
        self::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
    ];

    /**
     * Specification:
     * - Algorithm of `hash()` that hashes the configuration the configurator receives.
     * - The configurator returns the hash of a received basis configuration with its configuration document, so a changed basis can be recognized.
     *
     * @api
     */
    public const string CONFIGURATION_HASH_ALGORITHM = 'sha256';
}
