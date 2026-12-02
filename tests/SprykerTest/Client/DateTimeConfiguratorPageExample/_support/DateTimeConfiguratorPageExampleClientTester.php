<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Client\DateTimeConfiguratorPageExample;

use Codeception\Actor;
use Generated\Shared\Transfer\ProductConfiguratorRequestDataTransfer;
use Generated\Shared\Transfer\ProductConfiguratorRequestTransfer;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = NULL)
 * @method \SprykerShop\Client\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleFactory getFactory(?string $moduleName = null)
 *
 * @SuppressWarnings(PHPMD)
 */
class DateTimeConfiguratorPageExampleClientTester extends Actor
{
    use _generated\DateTimeConfiguratorPageExampleClientTesterActions;

    public const string LOCALE_NAME = 'en_US';

    public function createProductConfiguratorRequest(string $configuratorKey, ?string $sku): ProductConfiguratorRequestTransfer
    {
        return (new ProductConfiguratorRequestTransfer())->setProductConfiguratorRequestData(
            (new ProductConfiguratorRequestDataTransfer())
                ->setConfiguratorKey($configuratorKey)
                ->setSku($sku)
                ->setLocaleName(static::LOCALE_NAME),
        );
    }
}
