<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Service\DateTimeConfiguratorPageExample;

use Spryker\Service\Kernel\AbstractServiceFactory;
use SprykerShop\Service\DateTimeConfiguratorPageExample\Resolver\DisplayDataResolver;
use SprykerShop\Service\DateTimeConfiguratorPageExample\Resolver\DisplayDataResolverInterface;

class DateTimeConfiguratorPageExampleServiceFactory extends AbstractServiceFactory
{
    public function createDisplayDataResolver(): DisplayDataResolverInterface
    {
        return new DisplayDataResolver();
    }
}
