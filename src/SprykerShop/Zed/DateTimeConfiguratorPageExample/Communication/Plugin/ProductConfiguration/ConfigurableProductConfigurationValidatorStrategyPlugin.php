<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleBusinessFactory getBusinessFactory()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class ConfigurableProductConfigurationValidatorStrategyPlugin extends AbstractPlugin implements ProductConfigurationValidatorStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Applicable to product configurations with the configurator key `CONFIGURABLE_PRODUCT`.
     *
     * @api
     */
    public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
    {
        return $productConfigurationTransfer->getConfiguratorKey() === DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY;
    }

    /**
     * {@inheritDoc}
     * - Validates the basis configuration in four layers: JSON Schema, references, rules, pricing context.
     * - Returns only the JSON Schema errors when the basis does not match the schema.
     * - Checks the rules only when the references are valid.
     * - Checks the currencies of the stores of the product when `ProductConfigurationTransfer.fkProduct` is set.
     * - Names the location of each error in the current locale, for example `Group "tank", option "ss304", price.CHF`.
     * - Names rules by their ID and groups and options by their key, unless the ID or key is missing or not unique.
     * - Numbers the other list entries from 1, and adds the remaining properties of the location in the notation of the basis.
     *
     * @api
     */
    public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        return $this->getBusinessFactory()
            ->createConfigurableProductConfigurationValidator()
            ->validate($productConfigurationTransfer);
    }
}
