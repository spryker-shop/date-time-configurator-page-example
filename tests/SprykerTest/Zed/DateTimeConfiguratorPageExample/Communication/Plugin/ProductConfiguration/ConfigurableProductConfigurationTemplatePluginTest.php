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
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration\ConfigurableProductConfigurationTemplatePlugin;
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
 * @group ConfigurableProductConfigurationTemplatePluginTest
 * Add your own group annotations below this line
 */
class ConfigurableProductConfigurationTemplatePluginTest extends Unit
{
    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    public function testReturnsTheConfigurableProductConfiguratorKey(): void
    {
        // Act
        $configuratorKey = (new ConfigurableProductConfigurationTemplatePlugin())->getConfiguratorKey();

        // Assert
        $this->assertSame(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY, $configuratorKey);
    }

    public function testReturnsThePathOfTheTemplateFileShippedWithTheModule(): void
    {
        // Act
        $templateFilePath = (new ConfigurableProductConfigurationTemplatePlugin())->getTemplateFilePath();

        // Assert
        $this->assertStringEqualsFile($templateFilePath, $this->tester->getTemplateContent());
    }

    public function testTheTemplatePassesTheValidatorOfTheSameConfigurator(): void
    {
        // Arrange
        $template = $this->readTemplateFile(new ConfigurableProductConfigurationTemplatePlugin());

        // Act
        $errorCollectionTransfer = (new ConfigurableProductConfigurationValidatorStrategyPlugin())->validate(
            $this->tester->createProductConfigurationTransferWithContent($template),
        );

        // Assert
        $this->assertCount(0, $errorCollectionTransfer->getErrors());
    }

    public function testTheTemplateIsRecognizedAsAConfigurationOfTheSameConfigurator(): void
    {
        // Arrange
        $templatePlugin = new ConfigurableProductConfigurationTemplatePlugin();

        // Act
        $configuratorKey = (new ConfigurableProductConfigurationConfiguratorKeyResolverPlugin())->findConfiguratorKey(
            (new ProductConfigurationTransfer())->setDefaultConfiguration($this->readTemplateFile($templatePlugin)),
        );

        // Assert
        $this->assertSame($templatePlugin->getConfiguratorKey(), $configuratorKey);
    }

    protected function readTemplateFile(ConfigurableProductConfigurationTemplatePlugin $configurableProductConfigurationTemplatePlugin): string
    {
        return (string)file_get_contents($configurableProductConfigurationTemplatePlugin->getTemplateFilePath());
    }
}
