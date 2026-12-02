<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample;

use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Dependency\Facade\DateTimeConfiguratorPageExampleToAvailabilityFacadeBridge;
use Symfony\Component\Filesystem\Filesystem;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class DateTimeConfiguratorPageExampleDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const FACADE_AVAILABILITY = 'FACADE_AVAILABILITY';

    /**
     * @var string
     */
    public const SYMFONY_FILE_SYSTEM = 'SYMFONY_FILE_SYSTEM';

    public const string FACADE_PRODUCT = 'FACADE_PRODUCT';

    public const string FACADE_STORE = 'FACADE_STORE';

    public const string FACADE_PRICE = 'FACADE_PRICE';

    public const string FACADE_TRANSLATOR = 'FACADE_TRANSLATOR';

    public const string FACADE_LOCALE = 'FACADE_LOCALE';

    public const string SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE = 'SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addAvailabilityFacade($container);
        $container = $this->addFilesystem($container);
        $container = $this->addProductFacade($container);
        $container = $this->addStoreFacade($container);
        $container = $this->addPriceFacade($container);
        $container = $this->addTranslatorFacade($container);

        return $container;
    }

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);

        $container = $this->addLocaleFacade($container);
        $container = $this->addDateTimeConfiguratorPageExampleService($container);

        return $container;
    }

    protected function addLocaleFacade(Container $container): Container
    {
        $container->set(static::FACADE_LOCALE, function (Container $container) {
            return $container->getLocator()->locale()->facade();
        });

        return $container;
    }

    protected function addDateTimeConfiguratorPageExampleService(Container $container): Container
    {
        $container->set(static::SERVICE_DATE_TIME_CONFIGURATOR_PAGE_EXAMPLE, function (Container $container) {
            return $container->getLocator()->dateTimeConfiguratorPageExample()->service();
        });

        return $container;
    }

    protected function addProductFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT, function (Container $container) {
            return $container->getLocator()->product()->facade();
        });

        return $container;
    }

    protected function addStoreFacade(Container $container): Container
    {
        $container->set(static::FACADE_STORE, function (Container $container) {
            return $container->getLocator()->store()->facade();
        });

        return $container;
    }

    protected function addPriceFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRICE, function (Container $container) {
            return $container->getLocator()->price()->facade();
        });

        return $container;
    }

    protected function addTranslatorFacade(Container $container): Container
    {
        $container->set(static::FACADE_TRANSLATOR, function (Container $container) {
            return $container->getLocator()->translator()->facade();
        });

        return $container;
    }

    protected function addFilesystem(Container $container): Container
    {
        $container->set(static::SYMFONY_FILE_SYSTEM, function () {
            return $this->createFilesystem();
        });

        return $container;
    }

    protected function createFilesystem(): Filesystem
    {
        return new Filesystem();
    }

    protected function addAvailabilityFacade(Container $container): Container
    {
        $container->set(static::FACADE_AVAILABILITY, function (Container $container) {
            return new DateTimeConfiguratorPageExampleToAvailabilityFacadeBridge(
                $container->getLocator()->availability()->facade(),
            );
        });

        return $container;
    }
}
