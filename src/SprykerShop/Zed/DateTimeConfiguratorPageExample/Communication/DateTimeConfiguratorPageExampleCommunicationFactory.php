<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication;

use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\Locale\Business\LocaleFacadeInterface;
use SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleServiceInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Builder\SalesProductConfigurationTemplateBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Builder\SalesProductConfigurationTemplateBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleDependencyProvider;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\DateTimeConfiguratorPageExampleFacadeInterface getFacade()
 */
class DateTimeConfiguratorPageExampleCommunicationFactory extends AbstractCommunicationFactory
{
    public function createSalesProductConfigurationTemplateBuilder(): SalesProductConfigurationTemplateBuilderInterface
    {
        return new SalesProductConfigurationTemplateBuilder(
            $this->getDateTimeConfiguratorPageExampleService(),
            $this->getLocaleFacade(),
        );
    }

    public function getDateTimeConfiguratorPageExampleService(): DateTimeConfiguratorPageExampleServiceInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE);
    }

    public function getLocaleFacade(): LocaleFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_LOCALE);
    }
}
