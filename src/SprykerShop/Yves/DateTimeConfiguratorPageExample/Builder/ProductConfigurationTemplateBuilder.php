<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample\Builder;

use Generated\Shared\Transfer\ProductConfigurationTemplateTransfer;
use SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleServiceInterface;

class ProductConfigurationTemplateBuilder implements ProductConfigurationTemplateBuilderInterface
{
    protected const string MODULE_NAME = 'DateTimeConfiguratorPageExample';

    protected const string TEMPLATE_TYPE = 'view';

    protected const string TEMPLATE_NAME = 'options-list';

    public function __construct(protected DateTimeConfiguratorPageExampleServiceInterface $dateTimeConfiguratorPageExampleService)
    {
    }

    public function buildProductConfigurationTemplate(string $displayData, string $localeName): ProductConfigurationTemplateTransfer
    {
        return (new ProductConfigurationTemplateTransfer())
            ->setData($this->dateTimeConfiguratorPageExampleService->resolveDisplayData($displayData, $localeName))
            ->setModuleName(static::MODULE_NAME)
            ->setTemplateType(static::TEMPLATE_TYPE)
            ->setTemplateName(static::TEMPLATE_NAME);
    }
}
