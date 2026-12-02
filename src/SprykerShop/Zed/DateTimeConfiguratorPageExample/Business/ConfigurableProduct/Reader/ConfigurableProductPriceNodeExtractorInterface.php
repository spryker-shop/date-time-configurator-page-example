<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

interface ConfigurableProductPriceNodeExtractorInterface
{
    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, array<string, int>>> Base price and option prices (amounts by price mode, by currency), by path.
     */
    public function extractOptionPriceNodes(array $basis): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, int>> Net and gross amounts of the volume-price tiers (amounts by currency), by path.
     */
    public function extractVolumePriceAmountNodes(array $basis): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, list<string>> Price modes of each volume price, by path.
     */
    public function extractVolumePriceModes(array $basis): array;
}
