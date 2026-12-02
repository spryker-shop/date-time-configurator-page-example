<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorLocationFormatterInterface;

class ConfigurableProductConfigurationValidator implements ConfigurableProductConfigurationValidatorInterface
{
    protected const string GLOSSARY_KEY_INVALID_JSON = 'date_time_configurator_page_example.configurable_product.validation.invalid_json';

    /**
     * @param list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface> $referenceValidators
     * @param list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface> $ruleValidators
     * @param list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface> $pricingContextValidators
     */
    public function __construct(
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder,
        protected ConfigurableProductErrorLocationFormatterInterface $configurableProductErrorLocationFormatter,
        protected ConfigurableProductSchemaValidatorInterface $configurableProductSchemaValidator,
        protected array $referenceValidators,
        protected array $ruleValidators,
        protected array $pricingContextValidators
    ) {
    }

    public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $defaultConfiguration = (string)$productConfigurationTransfer->getDefaultConfiguration();

        if (!json_validate($defaultConfiguration)) {
            return (new ErrorCollectionTransfer())->addError(
                $this->configurableProductErrorBuilder->createErrorTransfer(static::GLOSSARY_KEY_INVALID_JSON, ''),
            );
        }

        $decodedConfiguration = json_decode($defaultConfiguration, true);
        /** @var array<string, mixed> $basis */
        $basis = is_array($decodedConfiguration) ? $decodedConfiguration : [];

        return $this->configurableProductErrorLocationFormatter->formatErrorLocations(
            $this->validateBasis($defaultConfiguration, $basis, $productConfigurationTransfer),
            $basis,
        );
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateBasis(
        string $defaultConfiguration,
        array $basis,
        ProductConfigurationTransfer $productConfigurationTransfer
    ): ErrorCollectionTransfer {
        $errorCollectionTransfer = $this->configurableProductSchemaValidator->validate(json_decode($defaultConfiguration));
        if ($errorCollectionTransfer->getErrors()->count() > 0) {
            return $errorCollectionTransfer;
        }

        $errorCollectionTransfer = $this->executeValidators($this->referenceValidators, $basis, $productConfigurationTransfer, $errorCollectionTransfer);
        if ($errorCollectionTransfer->getErrors()->count() === 0) {
            $errorCollectionTransfer = $this->executeValidators($this->ruleValidators, $basis, $productConfigurationTransfer, $errorCollectionTransfer);
        }

        return $this->executeValidators($this->pricingContextValidators, $basis, $productConfigurationTransfer, $errorCollectionTransfer);
    }

    /**
     * @param list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface> $configurableProductBasisValidators
     * @param array<string, mixed> $basis
     */
    protected function executeValidators(
        array $configurableProductBasisValidators,
        array $basis,
        ProductConfigurationTransfer $productConfigurationTransfer,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($configurableProductBasisValidators as $configurableProductBasisValidator) {
            $layerErrorCollectionTransfer = $configurableProductBasisValidator->validate($basis, $productConfigurationTransfer);

            foreach ($layerErrorCollectionTransfer->getErrors() as $errorTransfer) {
                $errorCollectionTransfer->addError($errorTransfer);
            }
        }

        return $errorCollectionTransfer;
    }
}
