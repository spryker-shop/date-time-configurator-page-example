<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductPriceNodeExtractorInterface;

class ConfigurableProductCurrencyValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_PRICE_CURRENCY_MISSING = 'date_time_configurator_page_example.configurable_product.validation.price_currency_missing';

    protected const string GLOSSARY_KEY_PRICE_CURRENCY_NOT_DECLARED = 'date_time_configurator_page_example.configurable_product.validation.price_currency_not_declared';

    protected const string PARAMETER_CURRENCY = '%currency%';

    protected const string PATH_CURRENCY = '%s.%s';

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductPriceNodeExtractorInterface $configurableProductPriceNodeExtractor,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $declaredCurrencies = $this->configurableProductBasisReader->getCurrencies($basis);

        $priceNodes = $this->configurableProductPriceNodeExtractor->extractOptionPriceNodes($basis)
            + $this->configurableProductPriceNodeExtractor->extractVolumePriceAmountNodes($basis);

        foreach ($priceNodes as $path => $amountsByCurrency) {
            $errorCollectionTransfer = $this->validatePriceNodeCurrencies($path, array_keys($amountsByCurrency), $declaredCurrencies, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<int|string> $priceNodeCurrencies
     * @param list<string> $declaredCurrencies
     */
    protected function validatePriceNodeCurrencies(
        string $path,
        array $priceNodeCurrencies,
        array $declaredCurrencies,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $priceNodeCurrencies = array_map('strval', $priceNodeCurrencies);

        foreach (array_diff($declaredCurrencies, $priceNodeCurrencies) as $missingCurrency) {
            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_PRICE_CURRENCY_MISSING,
                sprintf(static::PATH_CURRENCY, $path, $missingCurrency),
                [static::PARAMETER_CURRENCY => $missingCurrency],
            ));
        }

        foreach (array_diff($priceNodeCurrencies, $declaredCurrencies) as $undeclaredCurrency) {
            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_PRICE_CURRENCY_NOT_DECLARED,
                sprintf(static::PATH_CURRENCY, $path, $undeclaredCurrency),
                [static::PARAMETER_CURRENCY => $undeclaredCurrency],
            ));
        }

        return $errorCollectionTransfer;
    }
}
