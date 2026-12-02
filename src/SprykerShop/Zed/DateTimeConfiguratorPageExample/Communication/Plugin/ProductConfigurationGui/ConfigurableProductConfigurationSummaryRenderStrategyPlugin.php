<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfigurationGui;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Kernel\Communication\AbstractPlugin;
use Spryker\Zed\ProductConfigurationGui\Dependency\Plugin\ProductConfigurationSummaryRenderStrategyPluginInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleBusinessFactory getBusinessFactory()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\DateTimeConfiguratorPageExampleCommunicationFactory getFactory()
 */
class ConfigurableProductConfigurationSummaryRenderStrategyPlugin extends AbstractPlugin implements ProductConfigurationSummaryRenderStrategyPluginInterface
{
    protected const string TEMPLATE_PATH = '@DateTimeConfiguratorPageExample/_partials/configurator-setup-summary.twig';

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
     * - Renders the numbers of groups, options and rules and the currencies of the basis configuration, then its groups with their options and its rules in expandable sections.
     * - Takes the texts of the current locale, or of the default locale of the basis when a text has none in the current locale.
     * - Renders nothing when the basis configuration is not JSON.
     *
     * @api
     */
    public function getTemplate(ProductConfigurationTransfer $productConfigurationTransfer): ProductConfigurationSummaryTemplateTransfer
    {
        return $this->getBusinessFactory()
            ->createConfigurableProductSummaryTemplateBuilder()
            ->buildSummaryTemplate($productConfigurationTransfer, $this->getFactory()->getLocaleFacade()->getCurrentLocaleName())
            ->setTemplatePath(static::TEMPLATE_PATH);
    }

    /**
     * {@inheritDoc}
     * - Describes the numbers of groups, options and rules and the currencies of the basis configuration in one line.
     * - Counts the same groups, options and rules as the summary template.
     * - Returns `null` when the basis configuration is not JSON.
     *
     * @api
     */
    public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer
    {
        return $this->getBusinessFactory()
            ->createConfigurableProductSummaryDescriptionBuilder()
            ->findDescription($productConfigurationTransfer);
    }
}
