<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business;

use Spryker\Zed\Kernel\Business\AbstractBusinessFactory;
use Spryker\Zed\Price\Business\PriceFacadeInterface;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use Spryker\Zed\Store\Business\StoreFacadeInterface;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Builder\FrontendBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Builder\FrontendBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductDefaultDisplayDataBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductDefaultDisplayDataBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductSummaryDescriptionBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductSummaryDescriptionBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductSummaryTemplateBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductSummaryTemplateBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorLocationFormatter;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorLocationFormatterInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisValueReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisValueReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductFileReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductFileReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductPriceNodeExtractor;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductPriceNodeExtractorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductStoreReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductStoreReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductConfiguratorKeyResolver;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductConfiguratorKeyResolverInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductLocalizedTextResolver;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductLocalizedTextResolverInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection\ConfigurableProductSelectionValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection\ConfigurableProductSelectionValidatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductConfigurationValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductConfigurationValidatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductCurrencyValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductLocaleValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductPricingContextValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductReferenceValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductRuleValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductSchemaValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductSchemaValidatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductVolumePriceValidator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Reader\ProductConcreteAvailabilityReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Reader\ProductConcreteAvailabilityReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleDependencyProvider;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Dependency\Facade\DateTimeConfiguratorPageExampleToAvailabilityFacadeInterface;
use Symfony\Component\Filesystem\Filesystem;

/**
 * @method \SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig getConfig()
 */
class DateTimeConfiguratorPageExampleBusinessFactory extends AbstractBusinessFactory
{
    public function createProductConcreteAvailabilityReader(): ProductConcreteAvailabilityReaderInterface
    {
        return new ProductConcreteAvailabilityReader($this->getAvailabilityFacade());
    }

    public function createProductConfiguratorFrontendBuilder(): FrontendBuilderInterface
    {
        return new FrontendBuilder($this->getFileSystem(), $this->getConfig());
    }

    public function createConfigurableProductConfigurationValidator(): ConfigurableProductConfigurationValidatorInterface
    {
        return new ConfigurableProductConfigurationValidator(
            $this->createConfigurableProductErrorBuilder(),
            $this->createConfigurableProductErrorLocationFormatter(),
            $this->createConfigurableProductSchemaValidator(),
            $this->getConfigurableProductReferenceValidators(),
            $this->getConfigurableProductRuleValidators(),
            $this->getConfigurableProductPricingContextValidators(),
        );
    }

    public function createConfigurableProductSchemaValidator(): ConfigurableProductSchemaValidatorInterface
    {
        return new ConfigurableProductSchemaValidator(
            $this->createConfigurableProductFileReader(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    /**
     * @return list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface>
     */
    public function getConfigurableProductReferenceValidators(): array
    {
        return [
            $this->createConfigurableProductReferenceValidator(),
            $this->createConfigurableProductCurrencyValidator(),
            $this->createConfigurableProductLocaleValidator(),
        ];
    }

    /**
     * @return list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface>
     */
    public function getConfigurableProductRuleValidators(): array
    {
        return [
            $this->createConfigurableProductRuleValidator(),
            $this->createConfigurableProductVolumePriceValidator(),
        ];
    }

    /**
     * @return list<\SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator\ConfigurableProductBasisValidatorInterface>
     */
    public function getConfigurableProductPricingContextValidators(): array
    {
        return [
            $this->createConfigurableProductPricingContextValidator(),
        ];
    }

    public function createConfigurableProductReferenceValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductReferenceValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductStoreReader(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductCurrencyValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductCurrencyValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductPriceNodeExtractor(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductLocaleValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductLocaleValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductLocalizedTextResolver(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductRuleValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductRuleValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductRuleEvaluator(),
            $this->createConfigurableProductSelectionValidator(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductVolumePriceValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductVolumePriceValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductSelectionValidator(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductPricingContextValidator(): ConfigurableProductBasisValidatorInterface
    {
        return new ConfigurableProductPricingContextValidator(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductPriceNodeExtractor(),
            $this->createConfigurableProductStoreReader(),
            $this->getPriceFacade(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductSelectionValidator(): ConfigurableProductSelectionValidatorInterface
    {
        return new ConfigurableProductSelectionValidator(
            $this->createConfigurableProductRuleEvaluator(),
            $this->createConfigurableProductErrorBuilder(),
        );
    }

    public function createConfigurableProductRuleEvaluator(): ConfigurableProductRuleEvaluatorInterface
    {
        return new ConfigurableProductRuleEvaluator(
            $this->createConfigurableProductBasisReader(),
        );
    }

    public function createConfigurableProductBasisReader(): ConfigurableProductBasisReaderInterface
    {
        return new ConfigurableProductBasisReader();
    }

    public function createConfigurableProductBasisValueReader(): ConfigurableProductBasisValueReaderInterface
    {
        return new ConfigurableProductBasisValueReader();
    }

    public function createConfigurableProductPriceNodeExtractor(): ConfigurableProductPriceNodeExtractorInterface
    {
        return new ConfigurableProductPriceNodeExtractor(
            $this->createConfigurableProductBasisReader(),
        );
    }

    public function createConfigurableProductStoreReader(): ConfigurableProductStoreReaderInterface
    {
        return new ConfigurableProductStoreReader(
            $this->getProductFacade(),
            $this->getStoreFacade(),
        );
    }

    public function createConfigurableProductFileReader(): ConfigurableProductFileReaderInterface
    {
        return new ConfigurableProductFileReader(
            $this->getConfig(),
        );
    }

    public function createConfigurableProductErrorBuilder(): ConfigurableProductErrorBuilderInterface
    {
        return new ConfigurableProductErrorBuilder();
    }

    public function createConfigurableProductErrorLocationFormatter(): ConfigurableProductErrorLocationFormatterInterface
    {
        return new ConfigurableProductErrorLocationFormatter(
            $this->getTranslatorFacade(),
        );
    }

    public function createConfigurableProductSummaryTemplateBuilder(): ConfigurableProductSummaryTemplateBuilderInterface
    {
        return new ConfigurableProductSummaryTemplateBuilder(
            $this->createConfigurableProductBasisValueReader(),
            $this->createConfigurableProductLocalizedTextResolver(),
        );
    }

    public function createConfigurableProductSummaryDescriptionBuilder(): ConfigurableProductSummaryDescriptionBuilderInterface
    {
        return new ConfigurableProductSummaryDescriptionBuilder(
            $this->createConfigurableProductBasisValueReader(),
        );
    }

    public function createConfigurableProductDefaultDisplayDataBuilder(): ConfigurableProductDefaultDisplayDataBuilderInterface
    {
        return new ConfigurableProductDefaultDisplayDataBuilder(
            $this->createConfigurableProductBasisReader(),
            $this->createConfigurableProductLocalizedTextResolver(),
        );
    }

    public function createConfigurableProductLocalizedTextResolver(): ConfigurableProductLocalizedTextResolverInterface
    {
        return new ConfigurableProductLocalizedTextResolver(
            $this->createConfigurableProductBasisReader(),
        );
    }

    public function createConfigurableProductConfiguratorKeyResolver(): ConfigurableProductConfiguratorKeyResolverInterface
    {
        return new ConfigurableProductConfiguratorKeyResolver();
    }

    public function getAvailabilityFacade(): DateTimeConfiguratorPageExampleToAvailabilityFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_AVAILABILITY);
    }

    public function getFileSystem(): Filesystem
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::SYMFONY_FILE_SYSTEM);
    }

    public function getProductFacade(): ProductFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_PRODUCT);
    }

    public function getStoreFacade(): StoreFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_STORE);
    }

    public function getPriceFacade(): PriceFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_PRICE);
    }

    public function getTranslatorFacade(): TranslatorFacadeInterface
    {
        return $this->getProvidedDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_TRANSLATOR);
    }
}
