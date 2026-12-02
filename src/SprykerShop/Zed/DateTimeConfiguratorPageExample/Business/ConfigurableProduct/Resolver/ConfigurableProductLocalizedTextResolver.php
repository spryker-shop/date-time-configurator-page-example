<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver;

use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;

class ConfigurableProductLocalizedTextResolver implements ConfigurableProductLocalizedTextResolverInterface
{
    public function __construct(protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader)
    {
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    public function getDisplayDataLocales(array $basis): array
    {
        $defaultLocale = $this->configurableProductBasisReader->getDefaultLocale($basis);
        $localeNames = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $group) {
            $localeNames += array_flip(array_keys($this->configurableProductBasisReader->getGroupLabel($group)));

            foreach ($this->configurableProductBasisReader->getOptions($group) as $option) {
                $localeNames += array_flip(array_keys($this->configurableProductBasisReader->getOptionLabel($option)));
            }
        }

        unset($localeNames[$defaultLocale]);
        $localeNames = array_map('strval', array_keys($localeNames));
        sort($localeNames, SORT_STRING);

        return [$defaultLocale, ...$localeNames];
    }

    /**
     * @param array<string, string> $textsByLocale
     */
    public function findText(array $textsByLocale, string $localeName, string $defaultLocale): ?string
    {
        return $textsByLocale[$localeName] ?? $textsByLocale[$defaultLocale] ?? null;
    }
}
