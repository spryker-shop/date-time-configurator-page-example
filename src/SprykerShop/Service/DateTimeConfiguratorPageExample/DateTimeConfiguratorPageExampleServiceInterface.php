<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Service\DateTimeConfiguratorPageExample;

interface DateTimeConfiguratorPageExampleServiceInterface
{
    /**
     * Specification:
     * - Decodes the display data of a product configuration of this module's configurators.
     * - Display data indexed by locale name returns the entry of the given locale.
     * - Falls back to the first entry for another locale.
     * - The display data built by this module's configurators has the default locale of the basis as its first entry.
     * - Any other JSON object is returned as it is.
     * - Display data that is not a JSON object returns an empty array.
     *
     * @api
     *
     * @return array<string|int, mixed>
     */
    public function resolveDisplayData(string $displayData, string $localeName): array;
}
