<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration\ConfigurableProductConfigurationConfiguratorKeyResolverPlugin;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration\ConfigurableProductConfigurationValidatorStrategyPlugin;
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
 * @group ConfigurableProductConfigurationConfiguratorKeyResolverPluginTest
 * Add your own group annotations below this line
 */
class ConfigurableProductConfigurationConfiguratorKeyResolverPluginTest extends Unit
{
    protected const string GLOSSARY_KEY_INVALID_JSON = 'date_time_configurator_page_example.configurable_product.validation.invalid_json';

    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    public function testReturnsTheConfigurableProductConfiguratorKeyForAJsonObjectWithASchemaVersion(): void
    {
        // Act
        $configuratorKey = (new ConfigurableProductConfigurationConfiguratorKeyResolverPlugin())->findConfiguratorKey(
            (new ProductConfigurationTransfer())->setDefaultConfiguration('{"schemaVersion": "2.0"}'),
        );

        // Assert
        $this->assertSame(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY, $configuratorKey);
    }

    public function testReturnsTheConfigurableProductConfiguratorKeyForABasisWithAJsonSyntaxError(): void
    {
        // Act
        $configuratorKey = (new ConfigurableProductConfigurationConfiguratorKeyResolverPlugin())->findConfiguratorKey(
            (new ProductConfigurationTransfer())->setDefaultConfiguration('{"schemaVersion": "1.0", "groups": [],}'),
        );

        // Assert
        $this->assertSame(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY, $configuratorKey);
    }

    public function testTheValidatorOfTheResolvedConfiguratorReportsTheTemplateWithATrailingCommaAsInvalidJson(): void
    {
        // Arrange
        $productConfigurationTransfer = (new ProductConfigurationTransfer())
            ->setDefaultConfiguration(sprintf('%s,}', substr(rtrim($this->tester->getTemplateContent()), 0, -1)));

        // Act
        $productConfigurationTransfer->setConfiguratorKey(
            (new ConfigurableProductConfigurationConfiguratorKeyResolverPlugin())->findConfiguratorKey($productConfigurationTransfer),
        );
        $errorCollectionTransfer = (new ConfigurableProductConfigurationValidatorStrategyPlugin())->validate($productConfigurationTransfer);

        // Assert
        $this->assertSame(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY, $productConfigurationTransfer->getConfiguratorKey());
        $this->assertSame([static::GLOSSARY_KEY_INVALID_JSON], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    /**
     * @dataProvider provideDefaultConfigurationsOfOtherFormats
     */
    public function testReturnsNullForADefaultConfigurationOfAnotherFormat(?string $defaultConfiguration): void
    {
        // Act
        $configuratorKey = (new ConfigurableProductConfigurationConfiguratorKeyResolverPlugin())->findConfiguratorKey(
            (new ProductConfigurationTransfer())->setDefaultConfiguration($defaultConfiguration),
        );

        // Assert
        $this->assertNull($configuratorKey);
    }

    /**
     * @return array<string, list<string|null>>
     */
    public function provideDefaultConfigurationsOfOtherFormats(): array
    {
        return [
            'not JSON' => ['schemaVersion: 1.0'],
            'not JSON, without a schema version' => ['{"time_of_day": "4",}'],
            'JSON object without a schema version' => ['{"time_of_day": "4"}'],
            'JSON list' => ['["schemaVersion"]'],
            'JSON string' => ['"schemaVersion"'],
            'empty string' => [''],
            'no default configuration' => [null],
        ];
    }
}
