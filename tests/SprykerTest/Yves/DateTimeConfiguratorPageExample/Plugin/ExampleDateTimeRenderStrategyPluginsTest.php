<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Yves\DateTimeConfiguratorPageExample\Plugin;

use Closure;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationInstanceTransfer;
use Generated\Shared\Transfer\SalesOrderItemConfigurationTransfer;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\ProductConfigurationCartWidget\ExampleDateTimeCartProductConfigurationRenderStrategyPlugin;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\ProductConfigurationShoppingListWidget\ExampleDateTimeShoppingListItemProductConfigurationRenderStrategyPlugin;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\ProductConfigurationWidget\ExampleDateTimeProductConfigurationRenderStrategyPlugin;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\ProductConfigurationWishlistWidget\ExampleDateTimeWishlistItemProductConfigurationRenderStrategyPlugin;
use SprykerShop\Yves\DateTimeConfiguratorPageExample\Plugin\SalesProductConfigurationWidget\ExampleDateTimeSalesProductConfigurationRenderStrategyPlugin;
use SprykerTest\Yves\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Yves
 * @group DateTimeConfiguratorPageExample
 * @group Plugin
 * @group ExampleDateTimeRenderStrategyPluginsTest
 * Add your own group annotations below this line
 */
class ExampleDateTimeRenderStrategyPluginsTest extends Unit
{
    protected const string LOCALE_NAME_DE = 'de_DE';

    protected const string OTHER_CONFIGURATOR_KEY = 'OTHER_CONFIGURATOR';

    protected const string MODULE_NAME = 'DateTimeConfiguratorPageExample';

    protected const string TEMPLATE_TYPE = 'view';

    protected const string TEMPLATE_NAME = 'options-list';

    protected const array DISPLAY_DATA_PER_LOCALE = [
        'en_US' => ['Flow Rate (m³/h)' => '200 m³/h', 'Filtration' => 'Reverse Osmosis'],
        self::LOCALE_NAME_DE => ['Durchflussrate (m³/h)' => '200 m³/h', 'Filtration' => 'Umkehrosmose'],
    ];

    protected const array DATE_TIME_DISPLAY_DATA = ['Option One' => 'Option title 1', 'Option Two' => 'Option Two title 1'];

    protected DateTimeConfiguratorPageExampleTester $tester;

    /**
     * @dataProvider provideRenderStrategyPluginsWithConfiguratorKeys
     */
    public function testIsApplicableToTheConfiguratorKeysOfTheModule(object $renderStrategyPlugin, Closure $createConfiguration, string $configuratorKey): void
    {
        // Act
        $isApplicable = $renderStrategyPlugin->isApplicable($createConfiguration($configuratorKey, '{}'));

        // Assert
        $this->assertTrue($isApplicable);
    }

    /**
     * @dataProvider provideRenderStrategyPlugins
     */
    public function testIsNotApplicableToAnotherConfigurator(object $renderStrategyPlugin, Closure $createConfiguration): void
    {
        // Act
        $isApplicable = $renderStrategyPlugin->isApplicable($createConfiguration(static::OTHER_CONFIGURATOR_KEY, '{}'));

        // Assert
        $this->assertFalse($isApplicable);
    }

    /**
     * @dataProvider provideRenderStrategyPlugins
     */
    public function testRendersTheDisplayDataOfTheCurrentLocaleAsOptionsList(object $renderStrategyPlugin, Closure $createConfiguration): void
    {
        // Arrange
        $this->tester->haveCurrentLocale(static::LOCALE_NAME_DE);
        $configuration = $createConfiguration(
            DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
            json_encode(static::DISPLAY_DATA_PER_LOCALE),
        );

        // Act
        $productConfigurationTemplateTransfer = $renderStrategyPlugin->getTemplate($configuration);

        // Assert
        $this->assertSame(static::DISPLAY_DATA_PER_LOCALE[static::LOCALE_NAME_DE], $productConfigurationTemplateTransfer->getData());
        $this->assertSame(static::MODULE_NAME, $productConfigurationTemplateTransfer->getModuleName());
        $this->assertSame(static::TEMPLATE_TYPE, $productConfigurationTemplateTransfer->getTemplateType());
        $this->assertSame(static::TEMPLATE_NAME, $productConfigurationTemplateTransfer->getTemplateName());
    }

    /**
     * @dataProvider provideRenderStrategyPlugins
     */
    public function testRendersDisplayDataWithoutLocalesAsItIs(object $renderStrategyPlugin, Closure $createConfiguration): void
    {
        // Arrange
        $this->tester->haveCurrentLocale(static::LOCALE_NAME_DE);
        $configuration = $createConfiguration(
            DateTimeConfiguratorPageExampleConfig::DATE_TIME_CONFIGURATOR_KEY,
            json_encode(static::DATE_TIME_DISPLAY_DATA),
        );

        // Act
        $productConfigurationTemplateTransfer = $renderStrategyPlugin->getTemplate($configuration);

        // Assert
        $this->assertSame(static::DATE_TIME_DISPLAY_DATA, $productConfigurationTemplateTransfer->getData());
    }

    /**
     * @return array<string, array<mixed>>
     */
    public static function provideRenderStrategyPluginsWithConfiguratorKeys(): array
    {
        $renderStrategyPluginsWithConfiguratorKeys = [];

        foreach (static::provideRenderStrategyPlugins() as $pluginName => $renderStrategyPlugin) {
            foreach (DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS as $configuratorKey) {
                $renderStrategyPluginsWithConfiguratorKeys[sprintf('%s, %s', $pluginName, $configuratorKey)] = [...$renderStrategyPlugin, $configuratorKey];
            }
        }

        return $renderStrategyPluginsWithConfiguratorKeys;
    }

    /**
     * @return array<string, array<mixed>>
     */
    public static function provideRenderStrategyPlugins(): array
    {
        $createProductConfigurationInstance = static function (string $configuratorKey, string $displayData): ProductConfigurationInstanceTransfer {
            return (new ProductConfigurationInstanceTransfer())->setConfiguratorKey($configuratorKey)->setDisplayData($displayData);
        };
        $createSalesOrderItemConfiguration = static function (string $configuratorKey, string $displayData): SalesOrderItemConfigurationTransfer {
            return (new SalesOrderItemConfigurationTransfer())->setConfiguratorKey($configuratorKey)->setDisplayData($displayData);
        };

        return [
            'product detail page' => [new ExampleDateTimeProductConfigurationRenderStrategyPlugin(), $createProductConfigurationInstance],
            'cart' => [new ExampleDateTimeCartProductConfigurationRenderStrategyPlugin(), $createProductConfigurationInstance],
            'wishlist' => [new ExampleDateTimeWishlistItemProductConfigurationRenderStrategyPlugin(), $createProductConfigurationInstance],
            'shopping list' => [new ExampleDateTimeShoppingListItemProductConfigurationRenderStrategyPlugin(), $createProductConfigurationInstance],
            'order' => [new ExampleDateTimeSalesProductConfigurationRenderStrategyPlugin(), $createSalesOrderItemConfiguration],
        ];
    }
}
