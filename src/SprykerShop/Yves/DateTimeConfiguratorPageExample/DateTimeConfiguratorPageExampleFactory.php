<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample;

use Spryker\Yves\Kernel\AbstractFactory;
use SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleServiceInterface;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Builder\ProductConfigurationTemplateBuilder;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Builder\ProductConfigurationTemplateBuilderInterface;

class DateTimeConfiguratorPageExampleFactory extends AbstractFactory
{
    public function createProductConfigurationTemplateBuilder(): ProductConfigurationTemplateBuilderInterface
    {
        return new ProductConfigurationTemplateBuilder($this->getDateTimeConfiguratorPageExampleService());
    }

    public function getDateTimeConfiguratorPageExampleService(): DateTimeConfiguratorPageExampleServiceInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE);
    }
}
