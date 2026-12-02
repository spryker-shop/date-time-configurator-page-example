<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\Availability;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductAvailabilityCriteriaTransfer;
use Generated\Shared\Transfer\ProductConfigurationInstanceTransfer;
use Generated\Shared\Transfer\StoreTransfer;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\Availability\ExampleDateTimeConfiguratorAvailabilityStrategyPlugin;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group Plugin
 * @group Availability
 * @group ExampleDateTimeConfiguratorAvailabilityStrategyPluginTest
 * Add your own group annotations below this line
 */
class ExampleDateTimeConfiguratorAvailabilityStrategyPluginTest extends Unit
{
    protected const string SKU = 'configurable-sku';

    /**
     * @dataProvider provideConfiguratorKeysOfTheModule
     */
    public function testIsApplicableToConfigurationsOfTheConfiguratorKeysOfTheModule(string $configuratorKey): void
    {
        // Act
        $isApplicable = (new ExampleDateTimeConfiguratorAvailabilityStrategyPlugin())
            ->isApplicable(static::SKU, new StoreTransfer(), $this->createProductAvailabilityCriteria($configuratorKey));

        // Assert
        $this->assertTrue($isApplicable);
    }

    public function testIsNotApplicableToConfigurationsOfAnotherConfigurator(): void
    {
        // Act
        $isApplicable = (new ExampleDateTimeConfiguratorAvailabilityStrategyPlugin())
            ->isApplicable(
                static::SKU,
                new StoreTransfer(),
                $this->createProductAvailabilityCriteria(DateTimeConfiguratorPageExampleCommunicationTester::OTHER_CONFIGURATOR_KEY),
            );

        // Assert
        $this->assertFalse($isApplicable);
    }

    public function testIsNotApplicableWithoutConfiguration(): void
    {
        // Act
        $isApplicable = (new ExampleDateTimeConfiguratorAvailabilityStrategyPlugin())
            ->isApplicable(static::SKU, new StoreTransfer(), new ProductAvailabilityCriteriaTransfer());

        // Assert
        $this->assertFalse($isApplicable);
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

    protected function createProductAvailabilityCriteria(string $configuratorKey): ProductAvailabilityCriteriaTransfer
    {
        return (new ProductAvailabilityCriteriaTransfer())
            ->setProductConfigurationInstance((new ProductConfigurationInstanceTransfer())->setConfiguratorKey($configuratorKey));
    }
}
