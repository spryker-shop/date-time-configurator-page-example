<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

interface ConfigurableProductBasisValueReaderInterface
{
    /**
     * @return array<string, array<mixed>>
     */
    public function getArraysByKey(mixed $values): array;

    /**
     * @return list<array<mixed>>
     */
    public function getArraysWithId(mixed $values): array;

    /**
     * @return list<string>
     */
    public function getStrings(mixed $values): array;

    public function findString(mixed $value): ?string;

    /**
     * @return array<string, string>
     */
    public function getTextsByLocale(mixed $textsByLocale): array;
}
