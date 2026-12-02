<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Yves\DateTimeConfiguratorPageExample;

use Spryker\Yves\Kernel\AbstractBundleDependencyProvider;
use Spryker\Yves\Kernel\Container;

class DateTimeConfiguratorPageExampleDependencyProvider extends AbstractBundleDependencyProvider
{
    public const string SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE = 'SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE';

    public function provideDependencies(Container $container): Container
    {
        $container = parent::provideDependencies($container);

        $container = $this->addDateTimeConfiguratorPageExampleService($container);

        return $container;
    }

    protected function addDateTimeConfiguratorPageExampleService(Container $container): Container
    {
        $container->set(static::SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE, function (Container $container) {
            return $container->getLocator()->dateTimeConfiguratorPageExample()->service();
        });

        return $container;
    }
}
