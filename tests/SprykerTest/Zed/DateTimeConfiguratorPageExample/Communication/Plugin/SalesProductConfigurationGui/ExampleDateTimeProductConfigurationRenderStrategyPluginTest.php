<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\SalesProductConfigurationGui;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ItemTransfer;
use Generated\Shared\Transfer\SalesOrderItemConfigurationTransfer;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\SalesProductConfigurationGui\ExampleDateTimeProductConfigurationRenderStrategyPlugin;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group Plugin
 * @group SalesProductConfigurationGui
 * @group ExampleDateTimeProductConfigurationRenderStrategyPluginTest
 * Add your own group annotations below this line
 */
class ExampleDateTimeProductConfigurationRenderStrategyPluginTest extends Unit
{
    protected const string LOCALE_NAME_EN = 'en_US';

    protected const string LOCALE_NAME_DE = 'de_DE';

    protected const string TEMPLATE_PATH = '@DateTimeConfiguratorPageExample/_partials/order-item-configuration.twig';

    protected const array DISPLAY_DATA_EN = ['Flow Rate (m³/h)' => '200 m³/h', 'Filtration' => 'Reverse Osmosis'];

    protected const array DISPLAY_DATA_DE = ['Durchflussrate (m³/h)' => '200 m³/h', 'Filtration' => 'Umkehrosmose'];

    protected const array DATE_TIME_DISPLAY_DATA = ['Option One' => 'Option title 1', 'Option Two' => 'Option Two title 1'];

    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    /**
     * @dataProvider provideConfiguratorKeysOfTheModule
     */
    public function testIsApplicableToItemsWithAConfigurationOfTheConfiguratorKeysOfTheModule(string $configuratorKey): void
    {
        // Arrange
        $itemTransfer = $this->createItemWithConfiguration($configuratorKey, '{}');

        // Act
        $isApplicable = (new ExampleDateTimeProductConfigurationRenderStrategyPlugin())->isApplicable($itemTransfer);

        // Assert
        $this->assertTrue($isApplicable);
    }

    public function testIsNotApplicableToItemsWithAConfigurationOfAnotherConfigurator(): void
    {
        // Arrange
        $itemTransfer = $this->createItemWithConfiguration(DateTimeConfiguratorPageExampleCommunicationTester::OTHER_CONFIGURATOR_KEY, '{}');

        // Act
        $isApplicable = (new ExampleDateTimeProductConfigurationRenderStrategyPlugin())->isApplicable($itemTransfer);

        // Assert
        $this->assertFalse($isApplicable);
    }

    public function testIsNotApplicableToItemsWithoutConfiguration(): void
    {
        // Act
        $isApplicable = (new ExampleDateTimeProductConfigurationRenderStrategyPlugin())->isApplicable(new ItemTransfer());

        // Assert
        $this->assertFalse($isApplicable);
    }

    public function testRendersTheDisplayDataOfTheCurrentLocaleOfTheBackOffice(): void
    {
        // Arrange
        $this->tester->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME_DE);
        $itemTransfer = $this->createItemWithConfiguration(
            DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
            json_encode([static::LOCALE_NAME_EN => static::DISPLAY_DATA_EN, static::LOCALE_NAME_DE => static::DISPLAY_DATA_DE]),
        );

        // Act
        $salesProductConfigurationTemplateTransfer = (new ExampleDateTimeProductConfigurationRenderStrategyPlugin())->getTemplate($itemTransfer);

        // Assert
        $this->assertSame(static::DISPLAY_DATA_DE, $salesProductConfigurationTemplateTransfer->getData());
        $this->assertSame(static::TEMPLATE_PATH, $salesProductConfigurationTemplateTransfer->getTemplatePath());
    }

    public function testRendersDisplayDataWithoutLocalesAsItIs(): void
    {
        // Arrange
        $this->tester->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME_DE);
        $itemTransfer = $this->createItemWithConfiguration(
            DateTimeConfiguratorPageExampleConfig::DATE_TIME_CONFIGURATOR_KEY,
            json_encode(static::DATE_TIME_DISPLAY_DATA),
        );

        // Act
        $salesProductConfigurationTemplateTransfer = (new ExampleDateTimeProductConfigurationRenderStrategyPlugin())->getTemplate($itemTransfer);

        // Assert
        $this->assertSame(static::DATE_TIME_DISPLAY_DATA, $salesProductConfigurationTemplateTransfer->getData());
    }

    /**
     * @return array<string, array<string>>
     */
    public static function provideConfiguratorKeysOfTheModule(): array
    {
        return array_combine(
            DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS,
            array_map(static fn (string $configuratorKey): array => [$configuratorKey], DateTimeConfiguratorPageExampleConfig::CONFIGURATOR_KEYS),
        );
    }

    protected function createItemWithConfiguration(string $configuratorKey, string $displayData): ItemTransfer
    {
        return (new ItemTransfer())->setSalesOrderItemConfiguration(
            (new SalesOrderItemConfigurationTransfer())->setConfiguratorKey($configuratorKey)->setDisplayData($displayData),
        );
    }
}
