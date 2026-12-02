<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver;

interface ConfigurableProductLocalizedTextResolverInterface
{
    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    public function getDisplayDataLocales(array $basis): array;

    /**
     * @param array<string, string> $textsByLocale
     */
    public function findText(array $textsByLocale, string $localeName, string $defaultLocale): ?string;
}
