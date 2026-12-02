<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Price\Business\PriceFacadeInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductPriceNodeExtractorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductStoreReaderInterface;

class ConfigurableProductPricingContextValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_STORE_CURRENCY_MISSING = 'date_time_configurator_page_example.configurable_product.validation.store_currency_missing';

    protected const string GLOSSARY_KEY_PRODUCT_NOT_FOUND = 'date_time_configurator_page_example.configurable_product.validation.product_not_found';

    protected const string GLOSSARY_KEY_PRICE_MODE_MISSING = 'date_time_configurator_page_example.configurable_product.validation.price_mode_missing';

    protected const string GLOSSARY_KEY_PRICE_MODE_UNKNOWN = 'date_time_configurator_page_example.configurable_product.validation.price_mode_unknown';

    protected const string PARAMETER_CURRENCY = '%currency%';

    protected const string PARAMETER_STORE = '%store%';

    protected const string PARAMETER_PRICE_MODE = '%price_mode%';

    protected const string PATH_CHILD = '%s.%s';

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductPriceNodeExtractorInterface $configurableProductPriceNodeExtractor,
        protected ConfigurableProductStoreReaderInterface $configurableProductStoreReader,
        protected PriceFacadeInterface $priceFacade,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $errorCollectionTransfer = $this->validateStoreCurrencies($basis, $productConfigurationTransfer, new ErrorCollectionTransfer());
        $priceModes = array_values(array_map('strval', $this->priceFacade->getPriceModes()));

        foreach ($this->configurableProductPriceNodeExtractor->extractOptionPriceNodes($basis) as $path => $amountsByCurrency) {
            foreach ($amountsByCurrency as $currency => $amountsByPriceMode) {
                $errorCollectionTransfer = $this->validatePriceModes(sprintf(static::PATH_CHILD, $path, $currency), array_keys($amountsByPriceMode), $priceModes, $errorCollectionTransfer);
            }
        }

        foreach ($this->configurableProductPriceNodeExtractor->extractVolumePriceModes($basis) as $path => $volumePriceModes) {
            $errorCollectionTransfer = $this->validatePriceModes($path, $volumePriceModes, $priceModes, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateStoreCurrencies(
        array $basis,
        ProductConfigurationTransfer $productConfigurationTransfer,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        if ($productConfigurationTransfer->getFkProduct() === null) {
            return $errorCollectionTransfer;
        }

        $currencyCodesByStoreName = $this->configurableProductStoreReader->findCurrencyCodesByStoreName($productConfigurationTransfer->getFkProductOrFail());
        if ($currencyCodesByStoreName === null) {
            return $errorCollectionTransfer->addError(
                $this->configurableProductErrorBuilder->createErrorTransfer(static::GLOSSARY_KEY_PRODUCT_NOT_FOUND, ''),
            );
        }

        $declaredCurrencies = $this->configurableProductBasisReader->getCurrencies($basis);
        $storeNamesByMissingCurrency = [];

        foreach ($currencyCodesByStoreName as $storeName => $currencyCodes) {
            foreach (array_diff($currencyCodes, $declaredCurrencies) as $missingCurrency) {
                $storeNamesByMissingCurrency[$missingCurrency][] = $storeName;
            }
        }

        foreach ($storeNamesByMissingCurrency as $missingCurrency => $storeNames) {
            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_STORE_CURRENCY_MISSING,
                ConfigurableProductBasisReader::KEY_CURRENCIES,
                [static::PARAMETER_CURRENCY => (string)$missingCurrency, static::PARAMETER_STORE => implode(', ', $storeNames)],
            ));
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<int|string> $nodePriceModes
     * @param list<string> $priceModes
     */
    protected function validatePriceModes(
        string $path,
        array $nodePriceModes,
        array $priceModes,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $nodePriceModes = array_map('strval', $nodePriceModes);

        foreach (array_diff($priceModes, $nodePriceModes) as $missingPriceMode) {
            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_PRICE_MODE_MISSING,
                sprintf(static::PATH_CHILD, $path, $missingPriceMode),
                [static::PARAMETER_PRICE_MODE => $missingPriceMode],
            ));
        }

        foreach (array_diff($nodePriceModes, $priceModes) as $unknownPriceMode) {
            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_PRICE_MODE_UNKNOWN,
                sprintf(static::PATH_CHILD, $path, $unknownPriceMode),
                [static::PARAMETER_PRICE_MODE => $unknownPriceMode],
            ));
        }

        return $errorCollectionTransfer;
    }
}
