<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Client\DateTimeConfiguratorPageExample\Plugin\ProductConfiguration;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CurrentProductPriceTransfer;
use Generated\Shared\Transfer\PriceProductFilterTransfer;
use PHPUnit\Framework\MockObject\Rule\InvokedCount;
use Spryker\Client\PriceProductStorage\PriceProductStorageClientInterface;
use Spryker\Client\ProductStorage\ProductStorageClientInterface;
use SprykerShop\Client\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleDependencyProvider;
use SprykerShop\Client\DateTimeConfiguratorPageExample\Plugin\ProductConfiguration\ExampleDateTimeProductConfiguratorRequestExpanderPlugin;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerTest\Client\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group DateTimeConfiguratorPageExample
 * @group Plugin
 * @group ProductConfiguration
 * @group ExampleDateTimeProductConfiguratorRequestExpanderPluginTest
 * Add your own group annotations below this line
 */
class ExampleDateTimeProductConfiguratorRequestExpanderPluginTest extends Unit
{
    protected const string SKU = 'SDS-SYSTEM-1';

    protected const string PRODUCT_CONCRETE_MAPPING_TYPE_SKU = 'sku';

    protected const int ID_PRODUCT_CONCRETE = 11;

    protected const int ID_PRODUCT_ABSTRACT = 7;

    protected const int GROSS_PRICE = 1245000;

    protected const int NET_PRICE = 1046218;

    /**
     * @uses \Spryker\Shared\Price\PriceConfig::PRICE_MODE_GROSS
     */
    protected const string PRICE_MODE_GROSS = 'GROSS_MODE';

    /**
     * @uses \Spryker\Shared\Price\PriceConfig::PRICE_MODE_NET
     */
    protected const string PRICE_MODE_NET = 'NET_MODE';

    protected const array PRODUCT_CONCRETE_STORAGE_DATA = [
        'id_product_concrete' => self::ID_PRODUCT_CONCRETE,
        'id_product_abstract' => self::ID_PRODUCT_ABSTRACT,
    ];

    protected DateTimeConfiguratorPageExampleClientTester $tester;

    public function testExpandsTheRequestOfAConfigurableProductWithItsCatalogPriceOfQuantityOneInBothPriceModes(): void
    {
        // Arrange
        $this->setProductStorageClient(static::PRODUCT_CONCRETE_STORAGE_DATA, $this->once());
        $this->setPriceProductStorageClient($this->exactly(2));
        $productConfiguratorRequestTransfer = $this->tester->createProductConfiguratorRequest(
            DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
            static::SKU,
        );

        // Act
        $productConfiguratorRequestTransfer = (new ExampleDateTimeProductConfiguratorRequestExpanderPlugin())->expand($productConfiguratorRequestTransfer);

        // Assert
        $productConfiguratorRequestDataTransfer = $productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail();
        $this->assertSame(static::GROSS_PRICE, $productConfiguratorRequestDataTransfer->getBaseGrossPrice());
        $this->assertSame(static::NET_PRICE, $productConfiguratorRequestDataTransfer->getBaseNetPrice());
        $this->assertNotEmpty($productConfiguratorRequestTransfer->getAccessTokenRequestUrl());
    }

    public function testDoesNotAddCatalogPricesToTheRequestOfAnotherConfigurator(): void
    {
        // Arrange
        $this->setProductStorageClient(static::PRODUCT_CONCRETE_STORAGE_DATA, $this->never());
        $this->setPriceProductStorageClient($this->never());
        $productConfiguratorRequestTransfer = $this->tester->createProductConfiguratorRequest(
            DateTimeConfiguratorPageExampleConfig::DATE_TIME_CONFIGURATOR_KEY,
            static::SKU,
        );

        // Act
        $productConfiguratorRequestTransfer = (new ExampleDateTimeProductConfiguratorRequestExpanderPlugin())->expand($productConfiguratorRequestTransfer);

        // Assert
        $this->assertNull($productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()->getBaseGrossPrice());
        $this->assertNotEmpty($productConfiguratorRequestTransfer->getAccessTokenRequestUrl());
    }

    public function testDoesNotAddCatalogPricesToARequestWithoutSku(): void
    {
        // Arrange
        $this->setProductStorageClient(static::PRODUCT_CONCRETE_STORAGE_DATA, $this->never());
        $this->setPriceProductStorageClient($this->never());
        $productConfiguratorRequestTransfer = $this->tester->createProductConfiguratorRequest(
            DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
            null,
        );

        // Act
        $productConfiguratorRequestTransfer = (new ExampleDateTimeProductConfiguratorRequestExpanderPlugin())->expand($productConfiguratorRequestTransfer);

        // Assert
        $this->assertNull($productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()->getBaseGrossPrice());
        $this->assertNull($productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()->getBaseNetPrice());
    }

    public function testDoesNotAddCatalogPricesForAProductMissingInStorage(): void
    {
        // Arrange
        $this->setProductStorageClient(null, $this->once());
        $this->setPriceProductStorageClient($this->never());
        $productConfiguratorRequestTransfer = $this->tester->createProductConfiguratorRequest(
            DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY,
            static::SKU,
        );

        // Act
        $productConfiguratorRequestTransfer = (new ExampleDateTimeProductConfiguratorRequestExpanderPlugin())->expand($productConfiguratorRequestTransfer);

        // Assert
        $this->assertNull($productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()->getBaseGrossPrice());
        $this->assertNull($productConfiguratorRequestTransfer->getProductConfiguratorRequestDataOrFail()->getBaseNetPrice());
    }

    /**
     * @param array<string, int>|null $productConcreteStorageData
     */
    protected function setProductStorageClient(?array $productConcreteStorageData, InvokedCount $invocationRule): void
    {
        $productStorageClientMock = $this->createMock(ProductStorageClientInterface::class);
        $productStorageClientMock->expects($invocationRule)
            ->method('findProductConcreteStorageDataByMapping')
            ->with(static::PRODUCT_CONCRETE_MAPPING_TYPE_SKU, static::SKU, DateTimeConfiguratorPageExampleClientTester::LOCALE_NAME)
            ->willReturn($productConcreteStorageData);

        $this->tester->setDependency(DateTimeConfiguratorPageExampleDependencyProvider::CLIENT_PRODUCT_STORAGE, $productStorageClientMock);
    }

    protected function setPriceProductStorageClient(InvokedCount $invocationRule): void
    {
        $priceProductStorageClientMock = $this->createMock(PriceProductStorageClientInterface::class);
        $priceProductStorageClientMock->expects($invocationRule)
            ->method('getResolvedCurrentProductPriceTransfer')
            ->willReturnCallback(function (PriceProductFilterTransfer $priceProductFilterTransfer): CurrentProductPriceTransfer {
                $this->assertSame(static::ID_PRODUCT_CONCRETE, $priceProductFilterTransfer->getIdProduct());
                $this->assertSame(static::ID_PRODUCT_ABSTRACT, $priceProductFilterTransfer->getIdProductAbstract());
                $this->assertSame(1, $priceProductFilterTransfer->getQuantity());

                $price = $priceProductFilterTransfer->getPriceMode() === static::PRICE_MODE_NET ? static::NET_PRICE : static::GROSS_PRICE;

                return (new CurrentProductPriceTransfer())->setPrice($price)->setPriceMode($priceProductFilterTransfer->getPriceMode());
            });

        $this->tester->setDependency(DateTimeConfiguratorPageExampleDependencyProvider::CLIENT_PRICE_PRODUCT_STORAGE, $priceProductStorageClientMock);
    }
}
