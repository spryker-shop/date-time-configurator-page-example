<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Service\DateTimeConfiguratorPageExample\Resolver;

interface DisplayDataResolverInterface
{
    /**
     * @return array<string|int, mixed>
     */
    public function resolveDisplayData(string $displayData, string $localeName): array;
}
