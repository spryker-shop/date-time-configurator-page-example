<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Yves\DateTimeConfiguratorPageExample\Configurator;

use Codeception\Test\Unit;
use SprykerTest\Yves\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Yves
 * @group DateTimeConfiguratorPageExample
 * @group Configurator
 * @group ConfiguratorPageTest
 * Add your own group annotations below this line
 */
class ConfiguratorPageTest extends Unit
{
    protected const string KEY_CONFIGURATION = 'configuration';

    protected const string KEY_CONFIGURATION_HASH = 'configuration_hash';

    protected const string KEY_SKU = 'sku';

    protected const string CONFIGURATION = '{"schemaVersion": "1.0", "defaultLocale": "en_US"}';

    protected const string SKU = 'configurable-sku';

    protected DateTimeConfiguratorPageExampleTester $tester;

    public function testReturnsTheSha256OfTheReceivedConfigurationWithTheRequestData(): void
    {
        // Arrange
        $productConfiguratorRequestData = [static::KEY_SKU => static::SKU, static::KEY_CONFIGURATION => static::CONFIGURATION];

        // Act
        $tokenData = $this->tester->getTokenData($productConfiguratorRequestData);

        // Assert
        $this->assertSame(hash('sha256', static::CONFIGURATION), $tokenData[static::KEY_CONFIGURATION_HASH]);
        $this->assertSame(static::CONFIGURATION, $tokenData[static::KEY_CONFIGURATION]);
        $this->assertSame(static::SKU, $tokenData[static::KEY_SKU]);
    }

    public function testReturnsNoConfigurationHashWithoutConfiguration(): void
    {
        // Arrange
        $productConfiguratorRequestData = [static::KEY_SKU => static::SKU, static::KEY_CONFIGURATION => null];

        // Act
        $tokenData = $this->tester->getTokenData($productConfiguratorRequestData);

        // Assert
        $this->assertNull($tokenData[static::KEY_CONFIGURATION_HASH]);
    }
}
