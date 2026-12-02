<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfiguration\ConfigurableProductConfigurationValidatorStrategyPlugin;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group Plugin
 * @group ProductConfiguration
 * @group ConfigurableProductConfigurationValidatorStrategyPluginTest
 * Add your own group annotations below this line
 */
class ConfigurableProductConfigurationValidatorStrategyPluginTest extends Unit
{
    protected const string KEY_PREFIX = 'date_time_configurator_page_example.configurable_product.validation.';

    protected const int ID_PRODUCT_CONCRETE = 1;

    protected const int ID_PRODUCT_CONCRETE_NOT_EXISTING = 0;

    protected const int REQUIRE_RULE_CHAIN_LENGTH = 24;

    protected const int SCHEMA_MAX_TEXT_LENGTH = 1000;

    protected const int SCHEMA_MAX_RULE_COUNT = 500;

    protected const int SCHEMA_MAX_CONDITION_GROUP_COUNT = 100;

    protected const float MAX_VALIDATION_SECONDS = 2.0;

    protected const string CHAIN_GROUP_KEY = 'chain%d';

    protected const string CHAIN_GROUP_LABEL = '%s %d';

    protected const string CHAIN_RULE_ID = 'C%d%s';

    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    protected ConfigurableProductConfigurationValidatorStrategyPlugin $plugin;

    protected function _before(): void
    {
        parent::_before();

        $this->tester->haveTranslatorWithModuleTranslationFiles(DateTimeConfiguratorPageExampleCommunicationTester::LOCALE_NAME_EN_US);
        $this->plugin = new ConfigurableProductConfigurationValidatorStrategyPlugin();
    }

    public function testIsApplicableToTheConfigurableProductKeyOnly(): void
    {
        // Act & Assert
        $this->assertTrue($this->plugin->isApplicable(
            (new ProductConfigurationTransfer())->setConfiguratorKey(DateTimeConfiguratorPageExampleConfig::CONFIGURABLE_PRODUCT_CONFIGURATOR_KEY),
        ));
        $this->assertFalse($this->plugin->isApplicable(
            (new ProductConfigurationTransfer())->setConfiguratorKey(DateTimeConfiguratorPageExampleConfig::DATE_TIME_CONFIGURATOR_KEY),
        ));
    }

    public function testTheTemplatePassesWithoutProduct(): void
    {
        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis()));

        // Assert
        $this->assertSame([], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testTheTemplatePassesForAProductInAllStores(): void
    {
        // Arrange
        $productConcreteTransfer = $this->tester->haveFullProduct();

        // Act
        $errorCollectionTransfer = $this->plugin->validate(
            $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis(), $productConcreteTransfer->getIdProductConcreteOrFail()),
        );

        // Assert
        $this->assertSame([], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAFileThatIsNotJsonWithoutLocation(): void
    {
        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransferWithContent('{"groups": ['));

        // Assert
        $this->assertSame([static::KEY_PREFIX . 'invalid_json'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsSchemaErrorsByLocation(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['groups'][0]['default']);
        $basis['groups'][1]['type'] = 'multi_select';
        $basis['groups'][2]['options'][4]['availableQuantity'] = 'five';
        $basis['rules'][0]['type'] = 'force';
        $basis['unknown'] = true;

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $errorKeys = $this->tester->getErrorKeys($errorCollectionTransfer);
        $this->assertContains('Group "flowRate", default ' . static::KEY_PREFIX . 'schema.required', $errorKeys);
        $this->assertContains('Group "filtration", type ' . static::KEY_PREFIX . 'schema.const', $errorKeys);
        $this->assertContains('Group "tank", option "duplex", availableQuantity ' . static::KEY_PREFIX . 'schema.type', $errorKeys);
        $this->assertContains('Rule ID "R01", type ' . static::KEY_PREFIX . 'schema.enum', $errorKeys);
        $this->assertContains('unknown ' . static::KEY_PREFIX . 'schema.additional_property', $errorKeys);
        $this->assertSame(
            ['%const%' => 'single_select', '%path%' => 'Group "filtration", type'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "filtration", type', static::KEY_PREFIX . 'schema.const'),
        );
    }

    public function testReportsTextsAndListsLongerThanTheSchemaLimitsByLocation(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][0]['label'][$basis['defaultLocale']] = str_repeat('a', static::SCHEMA_MAX_TEXT_LENGTH + 1);
        $basis['rules'] = array_fill(0, static::SCHEMA_MAX_RULE_COUNT + 1, $basis['rules'][0]);
        $basis['volumePrices'][0]['condition'] = array_fill_keys(
            array_map(fn (int $i): string => sprintf(static::CHAIN_GROUP_KEY, $i), range(0, static::SCHEMA_MAX_CONDITION_GROUP_COUNT)),
            $basis['volumePrices'][0]['condition']['power'],
        );

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            sprintf('Group "flowRate", label.%s %sschema.max_length', $basis['defaultLocale'], static::KEY_PREFIX),
            'Volume price number 1, condition ' . static::KEY_PREFIX . 'schema.max_properties',
            'rules ' . static::KEY_PREFIX . 'schema.max_items',
        ], $this->sortErrorKeys($this->tester->getErrorKeys($errorCollectionTransfer)));
    }

    public function testStopsAfterTheSchemaLayer(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][1]['type'] = 'multi_select';
        $basis['rules'][0]['then']['options'][1] = 'titan';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "filtration", type ' . static::KEY_PREFIX . 'schema.const'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAnUnknownOptionInARule(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['rules'][0]['then']['options'][1] = 'titan';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Rule ID "R01", option number 2 ' . static::KEY_PREFIX . 'unknown_option'], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            ['%option%' => 'titan', '%group%' => 'tank', '%path%' => 'Rule ID "R01", option number 2'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Rule ID "R01", option number 2', static::KEY_PREFIX . 'unknown_option'),
        );
    }

    public function testNamesTheRuleIdAndTheOptionNumberOfAnUnknownOptionInARule(): void
    {
        // Arrange
        $basis = $this->removeOption($this->tester->getTemplateBasis(), 'flowRate', '600');

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            'Rule ID "R04", option number 12: Unknown option "600" in group "flowRate".',
            'Rule ID "R05", option number 8: Unknown option "600" in group "flowRate".',
            'Rule ID "R06", option number 8: Unknown option "600" in group "flowRate".',
        ], $this->tester->getErrorMessages($errorCollectionTransfer, DateTimeConfiguratorPageExampleCommunicationTester::LOCALE_NAME_EN_US));
    }

    public function testNamesTheLocationOfAnErrorInTheCurrentLocale(): void
    {
        // Arrange
        $this->tester->haveTranslatorWithModuleTranslationFiles(DateTimeConfiguratorPageExampleCommunicationTester::LOCALE_NAME_DE_DE);
        $basis = $this->removeOption($this->tester->getTemplateBasis(), 'flowRate', '600');

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(
            'Regel-ID "R04", Option Nummer 12: Unbekannte Option "600" in der Gruppe "flowRate".',
            $this->tester->getErrorMessages($errorCollectionTransfer, DateTimeConfiguratorPageExampleCommunicationTester::LOCALE_NAME_DE_DE)[0] ?? null,
        );
    }

    public function testReportsDuplicateKeysAndUnknownReferences(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][1]['options'][1]['key'] = 'sediment';
        $basis['groups'][0]['default'] = 'x1';
        $basis['rules'][1]['id'] = 'R01';
        $basis['rules'][2]['then']['group'] = 'flowRate';
        $basis['groups'][3]['options'][4]['availableQuantity'][1]['condition']['store_name'] = 'XX';
        $basis['volumePrices'][0]['condition']['power'] = '110v';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $errorKeys = $this->tester->getErrorKeys($errorCollectionTransfer);
        $this->assertContains('Group "filtration", option number 2, key ' . static::KEY_PREFIX . 'duplicate_key', $errorKeys);
        $this->assertContains('Group "flowRate", default ' . static::KEY_PREFIX . 'unknown_option', $errorKeys);
        $this->assertContains('Rule number 2, id ' . static::KEY_PREFIX . 'duplicate_key', $errorKeys);
        $this->assertContains('Rule ID "R03", then.group ' . static::KEY_PREFIX . 'same_group', $errorKeys);
        $this->assertContains('Group "control", option "scada", available quantity number 2, condition.store_name ' . static::KEY_PREFIX . 'unknown_store', $errorKeys);
        $this->assertContains('Volume price number 1, condition.power ' . static::KEY_PREFIX . 'unknown_option', $errorKeys);
    }

    public function testReportsAPriceWithoutADeclaredCurrency(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['groups'][2]['options'][0]['price']['CHF']);
        $basis['groups'][0]['options'][0]['price']['GBP'] = ['GROSS_MODE' => 0, 'NET_MODE' => 0];

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            'Group "flowRate", option "5", price.GBP ' . static::KEY_PREFIX . 'price_currency_not_declared',
            'Group "tank", option "ss304", price.CHF ' . static::KEY_PREFIX . 'price_currency_missing',
        ], $this->sortErrorKeys($this->tester->getErrorKeys($errorCollectionTransfer)));
        $this->assertSame(
            ['%currency%' => 'CHF', '%path%' => 'Group "tank", option "ss304", price.CHF'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "tank", option "ss304", price.CHF', static::KEY_PREFIX . 'price_currency_missing'),
        );
    }

    public function testReportsATextWithoutTheDefaultLocale(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['groups'][0]['label']['en_US']);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "flowRate", label ' . static::KEY_PREFIX . 'text_locale_missing'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAGroupLabelThatIsUsedTwiceInTheDefaultLocale(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][1]['label']['en_US'] = $basis['groups'][0]['label']['en_US'];

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "filtration", label.en_US ' . static::KEY_PREFIX . 'duplicate_label'], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            ['%label%' => $basis['groups'][0]['label']['en_US'], '%locale%' => 'en_US', '%path%' => 'Group "filtration", label.en_US'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "filtration", label.en_US', static::KEY_PREFIX . 'duplicate_label'),
        );
    }

    public function testReportsAGroupLabelThatIsUsedTwiceInAnotherLocale(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][1]['label']['de_DE'] = $basis['groups'][0]['label']['de_DE'];

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "filtration", label.de_DE ' . static::KEY_PREFIX . 'duplicate_label'], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            ['%label%' => $basis['groups'][0]['label']['de_DE'], '%locale%' => 'de_DE', '%path%' => 'Group "filtration", label.de_DE'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "filtration", label.de_DE', static::KEY_PREFIX . 'duplicate_label'),
        );
    }

    public function testReportsAGroupLabelThatFallsBackToALabelUsedInAnotherLocale(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['groups'][1]['label']['de_DE']);
        $basis['groups'][0]['label']['de_DE'] = $basis['groups'][1]['label']['en_US'];

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "filtration", label.de_DE ' . static::KEY_PREFIX . 'duplicate_label'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAProductThatDoesNotExist(): void
    {
        // Act
        $errorCollectionTransfer = $this->plugin->validate(
            $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis(), static::ID_PRODUCT_CONCRETE_NOT_EXISTING),
        );

        // Assert
        $this->assertSame([static::KEY_PREFIX . 'product_not_found'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAVolumePriceSelectionThatBreaksARule(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['volumePrices'][1]['condition']['tank'] = 'frp';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Volume price number 2, condition ' . static::KEY_PREFIX . 'selection_excluded'], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            [
                '%rule%' => 'R05',
                '%trigger_group%' => 'flowRate',
                '%trigger_option%' => '200',
                '%option%' => 'frp',
                '%group%' => 'tank',
                '%path%' => 'Volume price number 2, condition',
            ],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Volume price number 2, condition', static::KEY_PREFIX . 'selection_excluded'),
        );
    }

    public function testReportsAVolumePriceWithoutGroupAndTiersThatDoNotAscend(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        unset($basis['volumePrices'][0]['condition']['power']);
        $basis['volumePrices'][0]['prices']['GROSS_MODE'][1]['quantity'] = 3;

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            'Volume price number 1, condition ' . static::KEY_PREFIX . 'volume_price_group_missing',
            'Volume price number 1, tier number 2 in GROSS_MODE, quantity ' . static::KEY_PREFIX . 'volume_price_quantity_not_ascending',
        ], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsDefaultsThatBreakARule(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][0]['default'] = '750';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertContains('Group "control", default ' . static::KEY_PREFIX . 'selection_excluded', $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame('R04', $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "control", default', static::KEY_PREFIX . 'selection_excluded')['%rule%'] ?? null);
    }

    public function testReportsAnOptionThatLeavesNoChoiceInAnotherGroup(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['rules'][] = $this->createRule('R13', ConfigurableProductRuleEvaluator::RULE_TYPE_EXCLUDE, 'flowRate', ['10'], 'tank', ['ss304', 'ss316l', 'frp', 'carbon_steel_lined']);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertContains('Group "flowRate", option "10" ' . static::KEY_PREFIX . 'option_without_choice', $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            ['%option%' => '10', '%group%' => 'tank', '%rules%' => 'R01, R13', '%path%' => 'Group "flowRate", option "10"'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Group "flowRate", option "10"', static::KEY_PREFIX . 'option_without_choice'),
        );
    }

    public function testReportsRequireRulesThatFormACycle(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['rules'][] = $this->createRule('R13', ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE, 'filtration', ['sediment'], 'power', ['230v']);
        $basis['rules'][] = $this->createRule('R14', ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE, 'power', ['230v'], 'filtration', ['sediment']);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            'Rule ID "R13" ' . static::KEY_PREFIX . 'require_cycle',
            'Rule ID "R14" ' . static::KEY_PREFIX . 'require_cycle',
        ], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            'filtration → power → filtration',
            $this->tester->findErrorParameters($errorCollectionTransfer, 'Rule ID "R13"', static::KEY_PREFIX . 'require_cycle')['%cycle%'] ?? null,
        );
    }

    public function testValidatesALongChainOfParallelRequireRulesInLinearTime(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->createBasisWithRequireRuleChain(static::REQUIRE_RULE_CHAIN_LENGTH));
        $startTime = microtime(true);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($productConfigurationTransfer);

        // Assert
        $this->assertSame([], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertLessThan(static::MAX_VALIDATION_SECONDS, microtime(true) - $startTime);
    }

    public function testReportsAVolumePriceWithTheConditionOfAnEarlierVolumePrice(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $volumePrice = $basis['volumePrices'][0];
        $volumePrice['condition'] = array_reverse($volumePrice['condition'], true);
        $basis['volumePrices'][] = $volumePrice;

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(
            ['Volume price number 3, condition: Has the same condition as volume price number 1.'],
            $this->tester->getErrorMessages($errorCollectionTransfer, DateTimeConfiguratorPageExampleCommunicationTester::LOCALE_NAME_EN_US),
        );
    }

    public function testAcceptsAVolumePriceConditionWithoutAnOptionalGroup(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][5]['required'] = false;
        unset($basis['volumePrices'][0]['condition']['power']);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsAStoreThatLimitsTheQuantityOfAnOptionTwice(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][3]['options'][4]['availableQuantity'][] = $basis['groups'][3]['options'][4]['availableQuantity'][0];

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Group "control", option "scada", available quantity number 3, condition.store_name ' . static::KEY_PREFIX . 'duplicate_key'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testChecksTheRulesOnlyWhenTheReferencesAreValid(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][0]['default'] = '750';
        $basis['rules'][0]['then']['options'][1] = 'titan';

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame(['Rule ID "R01", option number 2 ' . static::KEY_PREFIX . 'unknown_option'], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testTheTemplatePassesForAProductInStoresSellingEurAndChf(): void
    {
        // Arrange
        $this->tester->mockProductStoresWithCurrencies(['DE' => ['EUR', 'CHF'], 'AT' => ['EUR', 'CHF']]);

        // Act
        $errorCollectionTransfer = $this->plugin->validate(
            $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis(), static::ID_PRODUCT_CONCRETE),
        );

        // Assert
        $this->assertSame([], $this->tester->getErrorKeys($errorCollectionTransfer));
    }

    public function testReportsACurrencyOfTheProductStoresThatIsNotDeclared(): void
    {
        // Arrange
        $this->tester->mockProductStoresWithCurrencies(['DE' => ['EUR', 'CHF'], 'AT' => ['EUR', 'CHF']]);
        $basis = $this->removeCurrency($this->tester->getTemplateBasis(), 'CHF');

        // Act
        $errorCollectionTransfer = $this->plugin->validate(
            $this->tester->createProductConfigurationTransfer($basis, static::ID_PRODUCT_CONCRETE),
        );

        // Assert
        $this->assertSame(['currencies ' . static::KEY_PREFIX . 'store_currency_missing'], $this->tester->getErrorKeys($errorCollectionTransfer));
        $this->assertSame(
            ['%currency%' => 'CHF', '%store%' => 'DE, AT', '%path%' => 'currencies'],
            $this->tester->findErrorParameters($errorCollectionTransfer, 'currencies', static::KEY_PREFIX . 'store_currency_missing'),
        );
    }

    public function testReportsMissingAndUnknownPriceModes(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][0]['options'][0]['price']['EUR'] = ['GROSS_MODE' => 0, 'FOO_MODE' => 0];
        unset($basis['volumePrices'][0]['prices']['NET_MODE']);

        // Act
        $errorCollectionTransfer = $this->plugin->validate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $this->assertSame([
            'Group "flowRate", option "5", price.EUR.FOO_MODE ' . static::KEY_PREFIX . 'price_mode_unknown',
            'Group "flowRate", option "5", price.EUR.NET_MODE ' . static::KEY_PREFIX . 'price_mode_missing',
            'Volume price number 1, prices.NET_MODE ' . static::KEY_PREFIX . 'price_mode_missing',
        ], $this->sortErrorKeys($this->tester->getErrorKeys($errorCollectionTransfer)));
    }

    public function testTheSchemaAllowsExactlyTheSupportedRuleTypes(): void
    {
        // Act
        $schemaRuleTypes = $this->tester->getSchema()['definitions']['rule']['properties']['type']['enum'];

        // Assert
        $this->assertSame(ConfigurableProductRuleEvaluator::SUPPORTED_RULE_TYPES, $schemaRuleTypes);
    }

    /**
     * @param list<string> $ifOptions
     * @param list<string> $thenOptions
     *
     * @return array<string, mixed>
     */
    protected function createRule(string $id, string $type, string $ifGroup, array $ifOptions, string $thenGroup, array $thenOptions): array
    {
        return [
            'id' => $id,
            'type' => $type,
            'if' => ['group' => $ifGroup, 'options' => $ifOptions],
            'then' => ['group' => $thenGroup, 'options' => $thenOptions],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function createBasisWithRequireRuleChain(int $chainLength): array
    {
        $basis = $this->tester->getTemplateBasis();
        unset($basis['volumePrices']);
        $prototypeGroup = $basis['groups'][1];
        $optionKeys = array_column($prototypeGroup['options'], 'key');

        for ($i = 0; $i < $chainLength; $i++) {
            $basis['groups'][] = array_merge($prototypeGroup, [
                'key' => sprintf(static::CHAIN_GROUP_KEY, $i),
                'label' => array_map(fn (string $label): string => sprintf(static::CHAIN_GROUP_LABEL, $label, $i), $prototypeGroup['label']),
            ]);
        }

        for ($i = 1; $i < $chainLength; $i++) {
            foreach (array_slice($optionKeys, 0, 2) as $optionIndex => $optionKey) {
                $basis['rules'][] = $this->createRule(
                    sprintf(static::CHAIN_RULE_ID, $i, $optionIndex),
                    ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE,
                    sprintf(static::CHAIN_GROUP_KEY, $i - 1),
                    [$optionKey],
                    sprintf(static::CHAIN_GROUP_KEY, $i),
                    $optionKeys,
                );
            }
        }

        return $basis;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, mixed>
     */
    protected function removeOption(array $basis, string $groupKey, string $optionKey): array
    {
        foreach ($basis['groups'] as $groupIndex => $group) {
            if ($group['key'] !== $groupKey) {
                continue;
            }

            $basis['groups'][$groupIndex]['options'] = array_values(array_filter(
                $group['options'],
                fn (array $option): bool => $option['key'] !== $optionKey,
            ));
        }

        return $basis;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, mixed>
     */
    protected function removeCurrency(array $basis, string $currency): array
    {
        $basis['currencies'] = array_values(array_diff($basis['currencies'], [$currency]));
        unset($basis['basePrice'][$currency]);

        foreach ($basis['groups'] as $groupIndex => $group) {
            foreach (array_keys($group['options']) as $optionIndex) {
                unset($basis['groups'][$groupIndex]['options'][$optionIndex]['price'][$currency]);
            }
        }

        foreach ($basis['volumePrices'] as $volumePriceIndex => $volumePrice) {
            foreach ($volumePrice['prices'] as $priceMode => $tiers) {
                foreach (array_keys($tiers) as $tierIndex) {
                    unset($basis['volumePrices'][$volumePriceIndex]['prices'][$priceMode][$tierIndex]['net_price'][$currency]);
                    unset($basis['volumePrices'][$volumePriceIndex]['prices'][$priceMode][$tierIndex]['gross_price'][$currency]);
                }
            }
        }

        return $basis;
    }

    /**
     * @param list<string> $errorKeys
     *
     * @return list<string>
     */
    protected function sortErrorKeys(array $errorKeys): array
    {
        sort($errorKeys);

        return $errorKeys;
    }
}
