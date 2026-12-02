<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Service\DateTimeConfiguratorPageExample;

use Spryker\Service\Kernel\AbstractService;

/**
 * @method \SprykerShop\Service\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleServiceFactory getFactory()
 */
class DateTimeConfiguratorPageExampleService extends AbstractService implements DateTimeConfiguratorPageExampleServiceInterface
{
    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return array<string|int, mixed>
     */
    public function resolveDisplayData(string $displayData, string $localeName): array
    {
        return $this->getFactory()
            ->createDisplayDataResolver()
            ->resolveDisplayData($displayData, $localeName);
    }
}
