<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfigurationGui;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use SprykerShop\Shared\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder\ConfigurableProductSummaryTemplateBuilder;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Communication\Plugin\ProductConfigurationGui\ConfigurableProductConfigurationSummaryRenderStrategyPlugin;
use SprykerTest\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleCommunicationTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group DateTimeConfiguratorPageExample
 * @group Communication
 * @group Plugin
 * @group ProductConfigurationGui
 * @group ConfigurableProductConfigurationSummaryRenderStrategyPluginTest
 * Add your own group annotations below this line
 */
class ConfigurableProductConfigurationSummaryRenderStrategyPluginTest extends Unit
{
    protected const string TEMPLATE_PATH = '@DateTimeConfiguratorPageExample/_partials/configurator-setup-summary.twig';

    protected const string TEMPLATE_FILE = __DIR__ . '/../../../../../../../src/SprykerShop/Zed/DateTimeConfiguratorPageExample/Presentation/_partials/configurator-setup-summary.twig';

    protected const string LOCALE_NAME_EN = 'en_US';

    protected const string LOCALE_NAME_DE = 'de_DE';

    protected const int GROUP_INDEX_FLOW_RATE = 0;

    protected const int GROUP_INDEX_FILTRATION = 1;

    protected const int OPTION_INDEX_ACTIVATED_CARBON = 1;

    protected const int OPTION_INDEX_REVERSE_OSMOSIS = 2;

    protected DateTimeConfiguratorPageExampleCommunicationTester $tester;

    public function testIsApplicableToConfigurationsOfTheConfigurableProductConfiguratorOnly(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis());

        // Act
        $isApplicable = (new ConfigurableProductConfigurationSummaryRenderStrategyPlugin())->isApplicable($productConfigurationTransfer);
        $isApplicableToOtherConfigurator = (new ConfigurableProductConfigurationSummaryRenderStrategyPlugin())->isApplicable(
            $productConfigurationTransfer->setConfiguratorKey(DateTimeConfiguratorPageExampleConfig::DATE_TIME_CONFIGURATOR_KEY),
        );

        // Assert
        $this->assertTrue($isApplicable);
        $this->assertFalse($isApplicableToOtherConfigurator);
    }

    public function testSummarizesTheNumbersOfGroupsOptionsAndRulesAndTheCurrenciesOfTheTemplate(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis());

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($productConfigurationTransfer);

        // Assert
        $data = $productConfigurationSummaryTemplateTransfer->getData();
        $this->assertSame(6, $data[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_GROUP_COUNT]);
        $this->assertSame(57, $data[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_OPTION_COUNT]);
        $this->assertSame(12, $data[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_RULE_COUNT]);
        $this->assertSame(['EUR', 'CHF', 'USD'], $data[ConfigurableProductBasisReader::KEY_CURRENCIES]);
    }

    public function testDescribesTheNumbersOfGroupsOptionsAndRulesAndTheCurrenciesOfTheTemplateInOneLine(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis());

        // Act
        $messageTransfer = $this->findDescription($productConfigurationTransfer);

        // Assert
        $this->assertSame(DateTimeConfiguratorPageExampleCommunicationTester::SUMMARY_GLOSSARY_KEY_PREFIX . 'description', $messageTransfer?->getValue());
        $this->assertSame(['%groups%' => 6, '%options%' => 57, '%rules%' => 12, '%currencies%' => 'EUR, CHF, USD'], $messageTransfer?->getParameters());
    }

    public function testRendersTheGroupsOfTheTemplateWithTheirOptionsInTheCurrentLocale(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($this->tester->createProductConfigurationTransfer($basis), static::LOCALE_NAME_DE);

        // Assert
        $groups = $productConfigurationSummaryTemplateTransfer->getData()[ConfigurableProductBasisReader::KEY_GROUPS];
        $this->assertSame(static::TEMPLATE_PATH, $productConfigurationSummaryTemplateTransfer->getTemplatePath());
        $this->assertFileExists(static::TEMPLATE_FILE);
        $this->assertCount(6, $groups);
        $this->assertSame(
            [
                ConfigurableProductBasisReader::KEY_KEY => 'flowRate',
                ConfigurableProductBasisReader::KEY_LABEL => 'Durchflussrate (m³/h)',
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_IS_REQUIRED => true,
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_DEFAULT_OPTION_LABEL => '5 m³/h',
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_OPTION_LABELS => $this->getOptionLabels($basis, static::GROUP_INDEX_FLOW_RATE, static::LOCALE_NAME_DE),
            ],
            $groups[static::GROUP_INDEX_FLOW_RATE],
        );
    }

    public function testRendersTheRulesOfTheTemplateWithTheLabelsOfTheirGroupsAndOptionsInTheCurrentLocale(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->tester->getTemplateBasis());

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($productConfigurationTransfer, static::LOCALE_NAME_DE);

        // Assert
        $rules = $productConfigurationSummaryTemplateTransfer->getData()[ConfigurableProductBasisReader::KEY_RULES];
        $this->assertCount(12, $rules);
        $this->assertSame(
            [
                ConfigurableProductBasisReader::KEY_ID => 'R01',
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_TEXT => DateTimeConfiguratorPageExampleCommunicationTester::SUMMARY_GLOSSARY_KEY_PREFIX . 'rule.exclude',
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_TEXT_PARAMETERS => [
                    '%if_group%' => 'Durchflussrate (m³/h)',
                    '%if_options%' => '5 m³/h, 10 m³/h, 15 m³/h',
                    '%then_group%' => 'Behältermaterial',
                    '%then_options%' => 'Duplexstahl, Titan',
                ],
            ],
            $rules[0],
        );
    }

    public function testTakesTheTextsOfTheDefaultLocaleOfTheBasisWhenTheCurrentLocaleHasNone(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $filtrationGroup = $basis['groups'][static::GROUP_INDEX_FILTRATION];
        unset($filtrationGroup['label'][static::LOCALE_NAME_DE], $filtrationGroup['options'][static::OPTION_INDEX_REVERSE_OSMOSIS]['label'][static::LOCALE_NAME_DE]);
        $basis['groups'][static::GROUP_INDEX_FILTRATION] = $filtrationGroup;

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($this->tester->createProductConfigurationTransfer($basis), static::LOCALE_NAME_DE);

        // Assert
        $filtration = $productConfigurationSummaryTemplateTransfer->getData()[ConfigurableProductBasisReader::KEY_GROUPS][static::GROUP_INDEX_FILTRATION];
        $optionLabels = $filtration[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_OPTION_LABELS];
        $this->assertSame('Filtration Type', $filtration[ConfigurableProductBasisReader::KEY_LABEL]);
        $this->assertSame('Reverse Osmosis', $optionLabels[static::OPTION_INDEX_REVERSE_OSMOSIS]);
        $this->assertSame('Aktivkohle', $optionLabels[static::OPTION_INDEX_ACTIVATED_CARBON]);
    }

    public function testMarksAGroupThatIsNotRequiredAsOptionalWithoutDefaultOption(): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['groups'][static::GROUP_INDEX_FLOW_RATE]['required'] = false;
        unset($basis['groups'][static::GROUP_INDEX_FLOW_RATE]['default']);

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $flowRate = $productConfigurationSummaryTemplateTransfer->getData()[ConfigurableProductBasisReader::KEY_GROUPS][static::GROUP_INDEX_FLOW_RATE];
        $this->assertFalse($flowRate[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_IS_REQUIRED]);
        $this->assertNull($flowRate[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_DEFAULT_OPTION_LABEL]);
    }

    /**
     * @dataProvider provideRuleTypes
     */
    public function testDescribesARuleOfEverySupportedType(string $ruleType): void
    {
        // Arrange
        $basis = $this->tester->getTemplateBasis();
        $basis['rules'][0]['type'] = $ruleType;

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($this->tester->createProductConfigurationTransfer($basis));

        // Assert
        $rule = $productConfigurationSummaryTemplateTransfer->getData()[ConfigurableProductBasisReader::KEY_RULES][0];
        $this->assertSame(DateTimeConfiguratorPageExampleCommunicationTester::SUMMARY_GLOSSARY_KEY_PREFIX . 'rule.' . $ruleType, $rule[ConfigurableProductSummaryTemplateBuilder::DATA_KEY_TEXT]);
    }

    /**
     * @return array<string, list<string>>
     */
    public function provideRuleTypes(): array
    {
        $ruleTypes = [];

        foreach (ConfigurableProductRuleEvaluator::SUPPORTED_RULE_TYPES as $ruleType) {
            $ruleTypes[$ruleType] = [$ruleType];
        }

        return $ruleTypes;
    }

    public function testCountsAndRendersOnlyTheReadableGroupsRulesAndCurrenciesOfAnInvalidBasis(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->getInvalidBasis());

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($productConfigurationTransfer);

        // Assert
        $this->assertSame(
            [
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_GROUP_COUNT => 1,
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_OPTION_COUNT => 1,
                ConfigurableProductSummaryTemplateBuilder::DATA_KEY_RULE_COUNT => 3,
                ConfigurableProductBasisReader::KEY_CURRENCIES => ['EUR'],
                ConfigurableProductBasisReader::KEY_GROUPS => [
                    [
                        ConfigurableProductBasisReader::KEY_KEY => 'flowRate',
                        ConfigurableProductBasisReader::KEY_LABEL => null,
                        ConfigurableProductSummaryTemplateBuilder::DATA_KEY_IS_REQUIRED => null,
                        ConfigurableProductSummaryTemplateBuilder::DATA_KEY_DEFAULT_OPTION_LABEL => null,
                        ConfigurableProductSummaryTemplateBuilder::DATA_KEY_OPTION_LABELS => ['5'],
                    ],
                ],
                ConfigurableProductBasisReader::KEY_RULES => [
                    $this->createRule('R01', DateTimeConfiguratorPageExampleCommunicationTester::SUMMARY_GLOSSARY_KEY_PREFIX . 'rule.exclude', ['%if_group%' => 'flowRate', '%if_options%' => '5', '%then_group%' => 'tank', '%then_options%' => 'duplex']),
                    $this->createRule('R02', null, []),
                    $this->createRule('R03', null, []),
                ],
            ],
            $productConfigurationSummaryTemplateTransfer->getData(),
        );
    }

    public function testDescribesOnlyTheReadableGroupsOptionsRulesAndCurrenciesOfAnInvalidBasis(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransfer($this->getInvalidBasis());

        // Act
        $messageTransfer = $this->findDescription($productConfigurationTransfer);

        // Assert
        $this->assertSame(['%groups%' => 1, '%options%' => 1, '%rules%' => 3, '%currencies%' => 'EUR'], $messageTransfer?->getParameters());
    }

    public function testRendersNothingAndReturnsNoDescriptionForAFileThatIsNotJson(): void
    {
        // Arrange
        $productConfigurationTransfer = $this->tester->createProductConfigurationTransferWithContent('not json');

        // Act
        $productConfigurationSummaryTemplateTransfer = $this->getTemplate($productConfigurationTransfer);
        $messageTransfer = $this->findDescription($productConfigurationTransfer);

        // Assert
        $this->assertSame(static::TEMPLATE_PATH, $productConfigurationSummaryTemplateTransfer->getTemplatePath());
        $this->assertSame([], $productConfigurationSummaryTemplateTransfer->getData());
        $this->assertNull($messageTransfer);
    }

    protected function getTemplate(
        ProductConfigurationTransfer $productConfigurationTransfer,
        string $localeName = self::LOCALE_NAME_EN
    ): ProductConfigurationSummaryTemplateTransfer {
        $this->tester->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, $localeName);

        return (new ConfigurableProductConfigurationSummaryRenderStrategyPlugin())->getTemplate($productConfigurationTransfer);
    }

    protected function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer
    {
        return (new ConfigurableProductConfigurationSummaryRenderStrategyPlugin())->findDescription($productConfigurationTransfer);
    }

    /**
     * @return array<string, mixed>
     */
    protected function getInvalidBasis(): array
    {
        $basis = $this->tester->getTemplateBasis();
        $basis['currencies'] = ['EUR', 7];
        $basis['groups'] = [
            ['key' => 'flowRate', 'label' => 'not a text', 'required' => 'yes', 'options' => [['key' => '5'], 'not an option', ['label' => [static::LOCALE_NAME_EN => 'No key']]]],
            ['label' => [static::LOCALE_NAME_EN => 'No key'], 'options' => 'not a list'],
            'not a group',
        ];
        $basis['rules'] = [
            ['id' => 'R01', 'type' => 'exclude', 'if' => ['group' => 'flowRate', 'options' => ['5']], 'then' => ['group' => 'tank', 'options' => ['duplex']]],
            ['id' => 'R02', 'type' => 'unknown', 'if' => ['group' => 'flowRate', 'options' => ['5']], 'then' => ['group' => 'tank', 'options' => ['duplex']]],
            ['id' => 'R03', 'type' => 'exclude', 'if' => ['group' => 'flowRate', 'options' => 'not a list'], 'then' => ['group' => 'tank', 'options' => ['duplex']]],
            ['type' => 'exclude', 'if' => ['group' => 'flowRate', 'options' => ['5']], 'then' => ['group' => 'tank', 'options' => ['duplex']]],
            'not a rule',
        ];

        return $basis;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    protected function getOptionLabels(array $basis, int $groupIndex, string $localeName): array
    {
        return array_map(
            static fn (array $option): string => $option['label'][$localeName],
            $basis['groups'][$groupIndex]['options'],
        );
    }

    /**
     * @param array<string, string> $textParameters
     *
     * @return array<string, mixed>
     */
    protected function createRule(string $id, ?string $text, array $textParameters): array
    {
        return [
            ConfigurableProductBasisReader::KEY_ID => $id,
            ConfigurableProductSummaryTemplateBuilder::DATA_KEY_TEXT => $text,
            ConfigurableProductSummaryTemplateBuilder::DATA_KEY_TEXT_PARAMETERS => $textParameters,
        ];
    }
}
