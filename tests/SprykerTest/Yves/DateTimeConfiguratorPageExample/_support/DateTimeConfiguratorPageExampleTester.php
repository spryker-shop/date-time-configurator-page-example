<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Yves\DateTimeConfiguratorPageExample;

use Codeception\Actor;
use ReflectionProperty;
use Spryker\Service\Container\Container;
use Spryker\Shared\Kernel\Container\GlobalContainer;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Configurator\DateTimeConfiguratorPageExample\ConfiguratorPage;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = NULL)
 *
 * @SuppressWarnings(PHPMD)
 */
class DateTimeConfiguratorPageExampleTester extends Actor
{
    use _generated\DateTimeConfiguratorPageExampleTesterActions;

    /**
     * @uses \SprykerShop\Configurator\DateTimeConfiguratorPageExample\ConfiguratorPage::CONFIGURATOR_SESSION_KEY
     */
    protected const string CONFIGURATOR_SESSION_KEY = 'CONFIGURATOR_SESSION_KEY';

    /**
     * @uses \SprykerShop\Configurator\DateTimeConfiguratorPageExample\ConfiguratorPage::REQUEST_PARAMETER_GET_CONFIGURATION_BY_TOKEN
     */
    protected const string REQUEST_PARAMETER_GET_CONFIGURATION_BY_TOKEN = 'getConfigurationByToken';

    protected const string SESSION_ATTRIBUTE_BAG_STORAGE_KEY = '_sf2_attributes';

    protected const string TOKEN = 'configurator-session-id';

    protected const string KEY_DATA = 'data';

    /**
     * @uses \Spryker\Yves\Kernel\AbstractPlugin::SERVICE_LOCALE
     */
    protected const string SERVICE_LOCALE = 'locale';

    protected const array ABSTRACT_PLUGIN_STATIC_PROPERTIES = ['container', 'locale'];

    public function getConfiguratorUrl(): string
    {
        return sprintf(
            '%s://%s',
            getenv('SPRYKER_PRODUCT_CONFIGURATOR_PORT') === '443' ? 'https' : 'http',
            getenv('SPRYKER_PRODUCT_CONFIGURATOR_HOST') ?: '',
        );
    }

    /**
     * @param array<string, mixed> $productConfiguratorRequestData
     *
     * @return array<string, mixed>
     */
    public function getTokenData(array $productConfiguratorRequestData): array
    {
        $sessionStorage = new MockArraySessionStorage();
        $sessionStorage->setSessionData([
            static::SESSION_ATTRIBUTE_BAG_STORAGE_KEY => [static::CONFIGURATOR_SESSION_KEY => $productConfiguratorRequestData],
        ]);
        $request = Request::create('/', Request::METHOD_GET, [static::REQUEST_PARAMETER_GET_CONFIGURATION_BY_TOKEN => static::TOKEN]);

        /** @var \Symfony\Component\HttpFoundation\JsonResponse $response */
        $response = (new ConfiguratorPage($request, new Session($sessionStorage)))->render();

        return json_decode((string)$response->getContent(), true)[static::KEY_DATA];
    }

    public function haveCurrentLocale(string $localeName): void
    {
        $container = new Container();
        $container->set(static::SERVICE_LOCALE, $localeName);
        GlobalContainer::setContainer($container);

        foreach (static::ABSTRACT_PLUGIN_STATIC_PROPERTIES as $staticPropertyName) {
            (new ReflectionProperty(AbstractPlugin::class, $staticPropertyName))->setValue(null, null);
        }
    }
}
