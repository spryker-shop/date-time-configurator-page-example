<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Builder;

use Generated\Shared\Transfer\SalesProductConfigurationTemplateTransfer;
use Spryker\Zed\Locale\Business\LocaleFacadeInterface;
use SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleServiceInterface;

class SalesProductConfigurationTemplateBuilder implements SalesProductConfigurationTemplateBuilderInterface
{
    protected const string TEMPLATE_PATH = '@DateTimeConfiguratorPageExample/_partials/order-item-configuration.twig';

    public function __construct(
        protected DateTimeConfiguratorPageExampleServiceInterface $dateTimeConfiguratorPageExampleService,
        protected LocaleFacadeInterface $localeFacade
    ) {
    }

    public function buildSalesProductConfigurationTemplate(string $displayData): SalesProductConfigurationTemplateTransfer
    {
        return (new SalesProductConfigurationTemplateTransfer())
            ->setData($this->dateTimeConfiguratorPageExampleService->resolveDisplayData($displayData, $this->localeFacade->getCurrentLocaleName()))
            ->setTemplatePath(static::TEMPLATE_PATH);
    }
}
