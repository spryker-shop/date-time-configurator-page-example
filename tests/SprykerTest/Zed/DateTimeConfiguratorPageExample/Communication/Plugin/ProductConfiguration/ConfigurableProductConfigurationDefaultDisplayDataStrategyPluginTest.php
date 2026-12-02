<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Codeception\Test\Unit;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration\ConfigurableProductConfigurationDefaultDisplayDataStrategyPlugin;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group Plugin
 * @group ProductConfiguration
 * @group ConfigurableProductConfigurationDefaultDisplayDataStrategyPluginTest
 * Add your own group annotations below this line
 */
class ConfigurableProductConfigurationDefaultDisplayDataStrategyPluginTest extends Unit
{
    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    protected const array DEFAULT_DISPLAY_DATA_EN = [
        'Flow Rate (m³/h)' => '5 m³/h',
        'Filtration Type' => 'Sediment',
        'Vessel Material' => 'Stainless Steel 304',
        'Control System' => 'Manual',
        'Intake Connection (DN)' => 'DN25',
        'Power Supply' => '230V / 50Hz',
    ];

    protected const array DEFAULT_DISPLAY_DATA_DE = [
        'Durchflussrate (m³/h)' => '5 m³/h',
        'Filtrationsart' => 'Sediment',
        'Behältermaterial' => 'Edelstahl 304',
        'Steuerung' => 'Manuell',
        'Zulaufanschluss (DN)' => 'DN25',
        'Stromversorgung' => '230V / 50Hz',
    ];

    public function testReturnsTheDefaultOptionOfEveryGroupForEveryLocaleOfTheLabels(): void
    {
        // Act
        $defaultDisplayData = (new ConfigurableProductConfigurationDefaultDisplayDataStrategyPlugin())->getDefaultDisplayData(
            $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis()),
        );

        // Assert
        $this->assertSame(
            ['en_US' => static::DEFAULT_DISPLAY_DATA_EN, 'de_DE' => static::DEFAULT_DISPLAY_DATA_DE],
            json_decode($defaultDisplayData, true),
        );
    }

    public function testPutsTheDefaultLocaleOfTheBasisFirst(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['defaultLocale'] = 'de_DE';

        // Act
        $defaultDisplayData = (new ConfigurableProductConfigurationDefaultDisplayDataStrategyPlugin())->getDefaultDisplayData(
            $this->tester->createProductConfigurationTransfer($basis),
        );

        // Assert
        $this->assertSame(['de_DE', 'en_US'], array_keys(json_decode($defaultDisplayData, true)));
    }

    public function testUsesTheLabelOfTheDefaultLocaleForALocaleWithoutLabel(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['groups'][2]['label']['de_DE'], $basis['groups'][2]['options'][0]['label']['de_DE']);

        // Act
        $defaultDisplayData = (new ConfigurableProductConfigurationDefaultDisplayDataStrategyPlugin())->getDefaultDisplayData(
            $this->tester->createProductConfigurationTransfer($basis),
        );

        // Assert
        $this->assertSame('Stainless Steel 304', json_decode($defaultDisplayData, true)['de_DE']['Vessel Material'] ?? null);
    }
}
