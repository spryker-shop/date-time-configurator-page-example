<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Service\DateTimeConfiguratorPageExample\Resolver;

class DisplayDataResolver implements DisplayDataResolverInterface
{
    protected const string PATTERN_LOCALE_NAME = '/^[a-z]{2}_[A-Z]{2}$/';

    /**
     * @return array<string|int, mixed>
     */
    public function resolveDisplayData(string $displayData, string $localeName): array
    {
        $decodedDisplayData = json_decode($displayData, true);

        if (!is_array($decodedDisplayData)) {
            return [];
        }

        if (!$this->isIndexedByLocaleName($decodedDisplayData)) {
            return $decodedDisplayData;
        }

        return $decodedDisplayData[$localeName] ?? reset($decodedDisplayData);
    }

    /**
     * @param array<string|int, mixed> $decodedDisplayData
     */
    protected function isIndexedByLocaleName(array $decodedDisplayData): bool
    {
        if ($decodedDisplayData === []) {
            return false;
        }

        foreach ($decodedDisplayData as $key => $localizedDisplayData) {
            if (!is_string($key) || !preg_match(static::PATTERN_LOCALE_NAME, $key) || !is_array($localizedDisplayData)) {
                return false;
            }
        }

        return true;
    }
}
