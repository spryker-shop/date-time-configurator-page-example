<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Service\DateTimeConfiguratorPageExample;

use Codeception\Test\Unit;
use SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleService;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Service
 * @group DateTimeConfiguratorPageExample
 * @group DateTimeConfiguratorPageExampleServiceTest
 * Add your own group annotations below this line
 */
class DateTimeConfiguratorPageExampleServiceTest extends Unit
{
    protected const string LOCALE_NAME_EN = 'en_US';

    protected const string LOCALE_NAME_DE = 'de_DE';

    protected const string LOCALE_NAME_AT = 'de_AT';

    protected const array DISPLAY_DATA_EN = ['Flow Rate (m³/h)' => '200 m³/h', 'Filtration' => 'Reverse Osmosis'];

    protected const array DISPLAY_DATA_DE = ['Durchflussrate (m³/h)' => '200 m³/h', 'Filtration' => 'Umkehrosmose'];

    protected const array DISPLAY_DATA_PER_LOCALE = [
        self::LOCALE_NAME_EN => self::DISPLAY_DATA_EN,
        self::LOCALE_NAME_DE => self::DISPLAY_DATA_DE,
    ];

    protected const array DATE_TIME_DISPLAY_DATA = ['Option One' => 'Option title 1', 'Option Two' => 'Option Two title 1'];

    protected DateTimeConfiguratorPageExampleServiceTester $tester;

    public function testResolvesTheDisplayDataOfTheRequestedLocale(): void
    {
        // Act
        $displayData = (new DateTimeConfiguratorPageExampleService())->resolveDisplayData(
            json_encode(static::DISPLAY_DATA_PER_LOCALE),
            static::LOCALE_NAME_DE,
        );

        // Assert
        $this->assertSame(static::DISPLAY_DATA_DE, $displayData);
    }

    public function testResolvesTheFirstLocaleOfDisplayDataWithoutTheRequestedLocale(): void
    {
        // Act
        $displayData = (new DateTimeConfiguratorPageExampleService())->resolveDisplayData(
            json_encode(static::DISPLAY_DATA_PER_LOCALE),
            static::LOCALE_NAME_AT,
        );

        // Assert
        $this->assertSame(static::DISPLAY_DATA_EN, $displayData);
    }

    public function testResolvesDisplayDataWithoutLocalesAsItIs(): void
    {
        // Act
        $displayData = (new DateTimeConfiguratorPageExampleService())->resolveDisplayData(
            json_encode(static::DATE_TIME_DISPLAY_DATA),
            static::LOCALE_NAME_DE,
        );

        // Assert
        $this->assertSame(static::DATE_TIME_DISPLAY_DATA, $displayData);
    }

    /**
     * @dataProvider provideDisplayDataThatIsNoJsonObject
     */
    public function testResolvesNoDisplayDataFromDisplayDataThatIsNoJsonObject(string $displayData): void
    {
        // Act
        $resolvedDisplayData = (new DateTimeConfiguratorPageExampleService())->resolveDisplayData($displayData, static::LOCALE_NAME_EN);

        // Assert
        $this->assertSame([], $resolvedDisplayData);
    }

    /**
     * @return array<string, array<string>>
     */
    public static function provideDisplayDataThatIsNoJsonObject(): array
    {
        return [
            'invalid JSON' => ['{"Option One":'],
            'string' => ['"Option title 1"'],
            'empty' => [''],
        ];
    }
}
