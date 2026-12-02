<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorLocationFormatter;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Business
 * @group ConfigurableProduct
 * @group Error
 * @group ConfigurableProductErrorLocationFormatterTest
 * Add your own group annotations below this line
 */
class ConfigurableProductErrorLocationFormatterTest extends Unit
{
    protected const string PARAMETER_PATH = '%path%';

    protected const string MESSAGE_KEY = 'message';

    protected const string PATH_IN_A_LIST_OUTSIDE_THE_BASIS_FORMAT = 'product.images[2].url';

    protected DateTimeConfiguratorPageExampleBusinessTester $tester;

    public function testKeepsThePathOfALocationInAListThatIsNotPartOfTheBasisFormat(): void
    {
        // Arrange
        $errorCollectionTransfer = (new ErrorCollectionTransfer())->addError(
            (new ErrorTransfer())
                ->setMessage(static::MESSAGE_KEY)
                ->setParameters([static::PARAMETER_PATH => static::PATH_IN_A_LIST_OUTSIDE_THE_BASIS_FORMAT]),
        );
        $configurableProductErrorLocationFormatter = new ConfigurableProductErrorLocationFormatter($this->tester->getLocator()->translator()->facade());

        // Act
        $errorCollectionTransfer = $configurableProductErrorLocationFormatter->formatErrorLocations($errorCollectionTransfer, []);

        // Assert
        $this->assertSame(
            static::PATH_IN_A_LIST_OUTSIDE_THE_BASIS_FORMAT,
            $errorCollectionTransfer->getErrors()->offsetGet(0)->getParameters()[static::PARAMETER_PATH] ?? null,
        );
    }
}
