<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample;

use Codeception\Actor;
use Codeception\Stub;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductAbstractTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Generated\Shared\Transfer\StoreRelationTransfer;
use Generated\Shared\Transfer\StoreTransfer;
use Spryker\Shared\Kernel\Store;
use Spryker\Shared\Translator\TranslatorConstants;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use Spryker\Zed\Product\Business\ProductFacadeInterface;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleDependencyProvider;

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
 *
 * @SuppressWarnings(PHPMD)
 */
class DateTimeConfiguratorPageExampleCommunicationTester extends Actor
{
    use _generated\DateTimeConfiguratorPageExampleCommunicationTesterActions;

    public const string OTHER_CONFIGURATOR_KEY = 'OTHER_CONFIGURATOR';

    public const string SUMMARY_GLOSSARY_KEY_PREFIX = 'date_time_configurator_page_example.configurable_product.summary.';

    public const string LOCALE_NAME_EN_US = 'en_US';

    public const string LOCALE_NAME_DE_DE = 'de_DE';

    protected const string TRANSLATION_FILE_PATH_PATTERN = '%s/data/translation/Zed/[a-z][a-z]_[A-Z][A-Z].csv';

    protected const string TRANSLATOR_CACHE_DIRECTORY = 'date-time-configurator-page-example-translator';

    protected const string FORMAT_LOCATION_AND_MESSAGE = '%s: %s';

    protected const string RESOURCES_DIRECTORY = '/../../../../../resources/configurable-product/';

    protected const string TEMPLATE_FILE_NAME = 'seawater-desalination-skid.basis.json';

    protected const string SCHEMA_FILE_NAME = 'basis-v1.schema.json';

    protected const string PARAMETER_PATH = '%path%';

    protected const int ID_PRODUCT_ABSTRACT = 1;

    public function getTemplateContent(): string
    {
        return (string)file_get_contents(__DIR__ . static::RESOURCES_DIRECTORY . static::TEMPLATE_FILE_NAME);
    }

    /**
     * @return array<string, mixed>
     */
    public function getTemplateBasis(): array
    {
        return json_decode($this->getTemplateContent(), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<string, mixed>
     */
    public function getSchema(): array
    {
        return json_decode((string)file_get_contents(__DIR__ . static::RESOURCES_DIRECTORY . static::SCHEMA_FILE_NAME), true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function createProductConfigurationTransfer(array $basis, ?int $idProductConcrete = null): ProductConfigurationTransfer
    {
        return $this->createProductConfigurationTransferWithContent(
            json_encode($basis, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            $idProductConcrete,
        );
    }

    public function createProductConfigurationTransferWithContent(string $defaultConfiguration, ?int $idProductConcrete = null): ProductConfigurationTransfer
    {
        return (new ProductConfigurationTransfer())
            ->setFkProduct($idProductConcrete)
            ->setConfiguratorKey(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY)
            ->setDefaultConfiguration($defaultConfiguration);
    }

    /**
     * @param array<string, list<string>> $currencyCodesByStoreName
     */
    public function mockProductStoresWithCurrencies(array $currencyCodesByStoreName): void
    {
        $storeRelationTransfer = new StoreRelationTransfer();
        foreach ($currencyCodesByStoreName as $storeName => $currencyCodes) {
            $storeRelationTransfer->addStores((new StoreTransfer())->setName($storeName)->setAvailableCurrencyIsoCodes($currencyCodes));
        }

        $productFacadeMock = Stub::makeEmpty(ProductFacadeInterface::class, [
            'findProductAbstractIdByConcreteId' => static::ID_PRODUCT_ABSTRACT,
            'findProductAbstractById' => (new ProductAbstractTransfer())->setStoreRelation($storeRelationTransfer),
        ]);

        $this->setDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_PRODUCT, $productFacadeMock);
    }

    /**
     * @return list<string> Error messages as `<location> <message key>`.
     */
    public function getErrorKeys(ErrorCollectionTransfer $errorCollectionTransfer): array
    {
        $errorKeys = [];
        foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
            $errorKeys[] = trim(sprintf('%s %s', $errorTransfer->getParameters()[static::PARAMETER_PATH] ?? '', $errorTransfer->getMessage()));
        }

        return $errorKeys;
    }

    public function haveCurrentLocale(string $localeName): void
    {
        $this->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, $localeName);

        if ($this->getLocator()->store()->facade()->isDynamicStoreEnabled()) {
            return;
        }

        $store = Store::getInstance();
        $storeLocaleName = $store->getCurrentLocale();
        $store->setCurrentLocale($localeName);
        $this->addCleanup(static function () use ($store, $storeLocaleName): void {
            $store->setCurrentLocale($storeLocaleName);
        });
    }

    public function haveTranslatorWithModuleTranslationFiles(string $localeName): void
    {
        $this->haveCurrentLocale($localeName);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_FILE_PATH_PATTERNS, [
            sprintf(static::TRANSLATION_FILE_PATH_PATTERN, dirname(__DIR__, 5)),
        ]);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_CACHE_DIRECTORY, sprintf('%s/%s', sys_get_temp_dir(), static::TRANSLATOR_CACHE_DIRECTORY));
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_DEBUG_ENABLED, true);

        $translatorFacade = $this->getLocator()->translator()->facade();
        $translatorFacade->setLocale($localeName);

        $this->setDependency(DateTimeConfiguratorPageExampleDependencyProvider::FACADE_TRANSLATOR, $translatorFacade);
    }

    /**
     * @return list<string> Error messages as the Back Office shows them: `<location>: <translated message>`.
     */
    public function getErrorMessages(ErrorCollectionTransfer $errorCollectionTransfer, string $localeName): array
    {
        $translatorFacade = $this->getLocator()->translator()->facade();

        $errorMessages = [];
        foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
            $parameters = $errorTransfer->getParameters();
            $message = $translatorFacade->trans($errorTransfer->getMessageOrFail(), $parameters, null, $localeName);
            $location = (string)($parameters[static::PARAMETER_PATH] ?? '');

            $errorMessages[] = $location === '' ? $message : sprintf(static::FORMAT_LOCATION_AND_MESSAGE, $location, $message);
        }

        return $errorMessages;
    }

    /**
     * @return array<string, string>
     */
    public function findErrorParameters(ErrorCollectionTransfer $errorCollectionTransfer, string $location, string $messageKey): array
    {
        foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
            if (($errorTransfer->getParameters()[static::PARAMETER_PATH] ?? '') === $location && $errorTransfer->getMessage() === $messageKey) {
                return $errorTransfer->getParameters();
            }
        }

        return [];
    }
}
