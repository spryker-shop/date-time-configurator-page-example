<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication;

use Codeception\Test\Unit;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group ConfigurableProductTranslationTest
 * Add your own group annotations below this line
 */
class ConfigurableProductTranslationTest extends Unit
{
    protected const string MODULE_ROOT = __DIR__ . '/../../../../..';

    protected const array SOURCE_DIRECTORIES = [
        '/src/SprykerShop/Zed/DateTimeConfiguratorPageExample/Business/ConfigurableProduct',
        '/src/SprykerShop/Zed/DateTimeConfiguratorPageExample/Presentation',
    ];

    protected const string TRANSLATION_FILE_PATTERN = '/data/translation/Zed/%s.csv';

    protected const string GLOSSARY_KEY_PATTERN = "/'(date_time_configurator_page_example\.[a-z_.]+)'/";

    /**
     * @dataProvider provideLocales
     */
    public function testEveryMessageKeyOfTheConfigurableProductHasATranslation(string $locale): void
    {
        // Arrange
        $translatedKeys = $this->getTranslatedKeys($locale);

        // Act
        $missingKeys = array_values(array_diff($this->getMessageKeys(), $translatedKeys));

        // Assert
        $this->assertSame([], $missingKeys);
    }

    /**
     * @return array<string, list<string>>
     */
    public function provideLocales(): array
    {
        return [
            'en_US' => ['en_US'],
            'de_DE' => ['de_DE'],
        ];
    }

    /**
     * @return list<string>
     */
    protected function getMessageKeys(): array
    {
        $messageKeys = [];

        foreach (static::SOURCE_DIRECTORIES as $sourceDirectory) {
            $messageKeys = array_merge($messageKeys, $this->findMessageKeys(static::MODULE_ROOT . $sourceDirectory));
        }

        $this->assertNotSame([], $messageKeys);

        return array_values(array_unique($messageKeys));
    }

    /**
     * @return list<string>
     */
    protected function findMessageKeys(string $directory): array
    {
        $messageKeys = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));

        foreach ($files as $file) {
            if (!$file->isFile()) {
                continue;
            }

            preg_match_all(static::GLOSSARY_KEY_PATTERN, (string)file_get_contents($file->getPathname()), $matches);
            $messageKeys = array_merge($messageKeys, $matches[1]);
        }

        return $messageKeys;
    }

    /**
     * @return list<string>
     */
    protected function getTranslatedKeys(string $locale): array
    {
        $translatedKeys = [];
        $handle = fopen(static::MODULE_ROOT . sprintf(static::TRANSLATION_FILE_PATTERN, $locale), 'r');

        while (($row = fgetcsv($handle, null, ',', '"', '\\')) !== false) {
            $translatedKeys[] = (string)$row[0];
        }

        fclose($handle);

        return $translatedKeys;
    }
}
