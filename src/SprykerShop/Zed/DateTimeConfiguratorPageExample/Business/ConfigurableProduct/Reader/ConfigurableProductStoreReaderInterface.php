<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

interface ConfigurableProductStoreReaderInterface
{
    /**
     * @return list<string>
     */
    public function getStoreNames(): array;

    /**
     * @return array<string, list<string>>|null Currency codes by the names of the stores of the product, `null` when the product does not exist.
     */
    public function findCurrencyCodesByStoreName(int $idProductConcrete): ?array;
}
