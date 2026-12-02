<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

class ConfigurableProductBasisValueReader implements ConfigurableProductBasisValueReaderInterface
{
    /**
     * @return array<string, array<mixed>>
     */
    public function getArraysByKey(mixed $values): array
    {
        $arraysByKey = [];

        foreach ($this->getArrays($values) as $value) {
            $key = $this->findString($value[ConfigurableProductBasisReader::KEY_KEY] ?? null);

            if ($key === null) {
                continue;
            }

            $arraysByKey[$key] ??= $value;
        }

        return $arraysByKey;
    }

    /**
     * @return list<array<mixed>>
     */
    public function getArraysWithId(mixed $values): array
    {
        $arraysWithId = [];

        foreach ($this->getArrays($values) as $value) {
            if ($this->findString($value[ConfigurableProductBasisReader::KEY_ID] ?? null) !== null) {
                $arraysWithId[] = $value;
            }
        }

        return $arraysWithId;
    }

    /**
     * @return list<string>
     */
    public function getStrings(mixed $values): array
    {
        $strings = [];

        if (!is_array($values)) {
            return $strings;
        }

        foreach ($values as $value) {
            if ($this->findString($value) !== null) {
                $strings[] = $value;
            }
        }

        return $strings;
    }

    public function findString(mixed $value): ?string
    {
        return is_string($value) && $value !== '' ? $value : null;
    }

    /**
     * @return array<string, string>
     */
    public function getTextsByLocale(mixed $textsByLocale): array
    {
        $texts = [];

        if (!is_array($textsByLocale)) {
            return $texts;
        }

        foreach ($textsByLocale as $localeName => $text) {
            if ($this->findString($text) !== null) {
                $texts[(string)$localeName] = $text;
            }
        }

        return $texts;
    }

    /**
     * @return list<array<mixed>>
     */
    protected function getArrays(mixed $values): array
    {
        $arrays = [];

        if (!is_array($values)) {
            return $arrays;
        }

        foreach ($values as $value) {
            if (is_array($value)) {
                $arrays[] = $value;
            }
        }

        return $arrays;
    }
}
