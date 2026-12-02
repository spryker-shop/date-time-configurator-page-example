<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder;

use Generated\Shared\Transfer\ProductConfigurationSummaryTemplateTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisValueReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductLocalizedTextResolverInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;

class ConfigurableProductSummaryTemplateBuilder implements ConfigurableProductSummaryTemplateBuilderInterface
{
    public const string DATA_KEY_GROUP_COUNT = 'groupCount';

    public const string DATA_KEY_OPTION_COUNT = 'optionCount';

    public const string DATA_KEY_RULE_COUNT = 'ruleCount';

    public const string DATA_KEY_IS_REQUIRED = 'isRequired';

    public const string DATA_KEY_DEFAULT_OPTION_LABEL = 'defaultOptionLabel';

    public const string DATA_KEY_OPTION_LABELS = 'optionLabels';

    public const string DATA_KEY_TEXT = 'text';

    public const string DATA_KEY_TEXT_PARAMETERS = 'textParameters';

    public const string LIST_SEPARATOR = ', ';

    /**
     * @var array<string, string>
     */
    protected const array GLOSSARY_KEYS_RULE_TEXT_BY_RULE_TYPE = [
        ConfigurableProductRuleEvaluator::RULE_TYPE_EXCLUDE => 'date_time_configurator_page_example.configurable_product.summary.rule.exclude',
        ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE => 'date_time_configurator_page_example.configurable_product.summary.rule.require',
    ];

    protected const string PARAMETER_IF_GROUP = '%if_group%';

    protected const string PARAMETER_IF_OPTIONS = '%if_options%';

    protected const string PARAMETER_THEN_GROUP = '%then_group%';

    protected const string PARAMETER_THEN_OPTIONS = '%then_options%';

    public function __construct(
        protected ConfigurableProductBasisValueReaderInterface $configurableProductBasisValueReader,
        protected ConfigurableProductLocalizedTextResolverInterface $configurableProductLocalizedTextResolver
    ) {
    }

    public function buildSummaryTemplate(
        ProductConfigurationTransfer $productConfigurationTransfer,
        string $localeName
    ): ProductConfigurationSummaryTemplateTransfer {
        $productConfigurationSummaryTemplateTransfer = new ProductConfigurationSummaryTemplateTransfer();
        $basis = json_decode((string)$productConfigurationTransfer->getDefaultConfiguration(), true);

        if (!is_array($basis)) {
            return $productConfigurationSummaryTemplateTransfer;
        }

        $defaultLocaleName = $this->configurableProductBasisValueReader->findString($basis[ConfigurableProductBasisReader::KEY_DEFAULT_LOCALE] ?? null) ?? '';
        $groupsByGroupKey = $this->configurableProductBasisValueReader->getArraysByKey($basis[ConfigurableProductBasisReader::KEY_GROUPS] ?? null);
        $groupLabelsByGroupKey = $this->getGroupLabelsByGroupKey($groupsByGroupKey, $localeName, $defaultLocaleName);
        $optionLabelsByGroupKey = $this->getOptionLabelsByGroupKey($groupsByGroupKey, $localeName, $defaultLocaleName);
        $rules = $this->buildRules($this->configurableProductBasisValueReader->getArraysWithId($basis[ConfigurableProductBasisReader::KEY_RULES] ?? null), $groupLabelsByGroupKey, $optionLabelsByGroupKey);

        return $productConfigurationSummaryTemplateTransfer->setData([
            static::DATA_KEY_GROUP_COUNT => count($groupsByGroupKey),
            static::DATA_KEY_OPTION_COUNT => $this->countOptions($optionLabelsByGroupKey),
            static::DATA_KEY_RULE_COUNT => count($rules),
            ConfigurableProductBasisReader::KEY_CURRENCIES => $this->configurableProductBasisValueReader->getStrings($basis[ConfigurableProductBasisReader::KEY_CURRENCIES] ?? null),
            ConfigurableProductBasisReader::KEY_GROUPS => $this->buildGroups($groupsByGroupKey, $groupLabelsByGroupKey, $optionLabelsByGroupKey),
            ConfigurableProductBasisReader::KEY_RULES => $rules,
        ]);
    }

    /**
     * @param array<string, array<string, string>> $optionLabelsByGroupKey
     */
    protected function countOptions(array $optionLabelsByGroupKey): int
    {
        return array_sum(array_map(
            static fn (array $optionLabelsByOptionKey): int => count($optionLabelsByOptionKey),
            $optionLabelsByGroupKey,
        ));
    }

    /**
     * @param array<string, array<mixed>> $groupsByGroupKey
     * @param array<string, string|null> $groupLabelsByGroupKey
     * @param array<string, array<string, string>> $optionLabelsByGroupKey
     *
     * @return list<array<string, mixed>>
     */
    protected function buildGroups(array $groupsByGroupKey, array $groupLabelsByGroupKey, array $optionLabelsByGroupKey): array
    {
        $groups = [];

        foreach ($groupsByGroupKey as $groupKey => $group) {
            $isRequired = $group[ConfigurableProductBasisReader::KEY_REQUIRED] ?? null;
            $groups[] = [
                ConfigurableProductBasisReader::KEY_KEY => (string)$groupKey,
                ConfigurableProductBasisReader::KEY_LABEL => $groupLabelsByGroupKey[$groupKey],
                static::DATA_KEY_IS_REQUIRED => is_bool($isRequired) ? $isRequired : null,
                static::DATA_KEY_DEFAULT_OPTION_LABEL => $this->findDefaultOptionLabel($group, $optionLabelsByGroupKey[$groupKey]),
                static::DATA_KEY_OPTION_LABELS => array_values($optionLabelsByGroupKey[$groupKey]),
            ];
        }

        return $groups;
    }

    /**
     * @param list<array<mixed>> $rules
     * @param array<string, string|null> $groupLabelsByGroupKey
     * @param array<string, array<string, string>> $optionLabelsByGroupKey
     *
     * @return list<array<string, mixed>>
     */
    protected function buildRules(array $rules, array $groupLabelsByGroupKey, array $optionLabelsByGroupKey): array
    {
        $ruleData = [];

        foreach ($rules as $rule) {
            $glossaryKey = $this->findRuleTextGlossaryKey($rule);
            $textParameters = $this->findRuleTextParameters($rule, $groupLabelsByGroupKey, $optionLabelsByGroupKey);
            $isTextReadable = $glossaryKey !== null && $textParameters !== null;
            $ruleData[] = [
                ConfigurableProductBasisReader::KEY_ID => (string)$rule[ConfigurableProductBasisReader::KEY_ID],
                static::DATA_KEY_TEXT => $isTextReadable ? $glossaryKey : null,
                static::DATA_KEY_TEXT_PARAMETERS => $isTextReadable ? $textParameters : [],
            ];
        }

        return $ruleData;
    }

    /**
     * @param array<mixed> $rule
     */
    protected function findRuleTextGlossaryKey(array $rule): ?string
    {
        $ruleType = $rule[ConfigurableProductBasisReader::KEY_TYPE] ?? null;

        if (!is_string($ruleType)) {
            return null;
        }

        return static::GLOSSARY_KEYS_RULE_TEXT_BY_RULE_TYPE[$ruleType] ?? null;
    }

    /**
     * @param array<mixed> $rule
     * @param array<string, string|null> $groupLabelsByGroupKey
     * @param array<string, array<string, string>> $optionLabelsByGroupKey
     *
     * @return array<string, string>|null
     */
    protected function findRuleTextParameters(array $rule, array $groupLabelsByGroupKey, array $optionLabelsByGroupKey): ?array
    {
        $ifCondition = $rule[ConfigurableProductBasisReader::RULE_SIDE_IF] ?? null;
        $thenCondition = $rule[ConfigurableProductBasisReader::RULE_SIDE_THEN] ?? null;
        $ifGroupKey = $this->findConditionGroupKey($ifCondition);
        $thenGroupKey = $this->findConditionGroupKey($thenCondition);
        $ifOptionKeys = $this->getConditionOptionKeys($ifCondition);
        $thenOptionKeys = $this->getConditionOptionKeys($thenCondition);

        if ($ifGroupKey === null || $thenGroupKey === null || $ifOptionKeys === [] || $thenOptionKeys === []) {
            return null;
        }

        return [
            static::PARAMETER_IF_GROUP => $groupLabelsByGroupKey[$ifGroupKey] ?? $ifGroupKey,
            static::PARAMETER_IF_OPTIONS => $this->joinOptionLabels($ifOptionKeys, $optionLabelsByGroupKey[$ifGroupKey] ?? []),
            static::PARAMETER_THEN_GROUP => $groupLabelsByGroupKey[$thenGroupKey] ?? $thenGroupKey,
            static::PARAMETER_THEN_OPTIONS => $this->joinOptionLabels($thenOptionKeys, $optionLabelsByGroupKey[$thenGroupKey] ?? []),
        ];
    }

    protected function findConditionGroupKey(mixed $condition): ?string
    {
        if (!is_array($condition)) {
            return null;
        }

        return $this->configurableProductBasisValueReader->findString($condition[ConfigurableProductBasisReader::KEY_GROUP] ?? null);
    }

    /**
     * @return list<string>
     */
    protected function getConditionOptionKeys(mixed $condition): array
    {
        if (!is_array($condition)) {
            return [];
        }

        return $this->configurableProductBasisValueReader->getStrings($condition[ConfigurableProductBasisReader::KEY_OPTIONS] ?? null);
    }

    /**
     * @param list<string> $optionKeys
     * @param array<string, string> $optionLabelsByOptionKey
     */
    protected function joinOptionLabels(array $optionKeys, array $optionLabelsByOptionKey): string
    {
        return implode(static::LIST_SEPARATOR, array_map(
            static fn (string $optionKey): string => $optionLabelsByOptionKey[$optionKey] ?? $optionKey,
            $optionKeys,
        ));
    }

    /**
     * @param array<mixed> $group
     * @param array<string, string> $optionLabelsByOptionKey
     */
    protected function findDefaultOptionLabel(array $group, array $optionLabelsByOptionKey): ?string
    {
        $defaultOptionKey = $this->configurableProductBasisValueReader->findString($group[ConfigurableProductBasisReader::KEY_DEFAULT] ?? null);

        if ($defaultOptionKey === null) {
            return null;
        }

        return $optionLabelsByOptionKey[$defaultOptionKey] ?? $defaultOptionKey;
    }

    /**
     * @param array<string, array<mixed>> $groupsByGroupKey
     *
     * @return array<string, string|null>
     */
    protected function getGroupLabelsByGroupKey(array $groupsByGroupKey, string $localeName, string $defaultLocaleName): array
    {
        return array_map(
            fn (array $group): ?string => $this->findLocalizedText($group[ConfigurableProductBasisReader::KEY_LABEL] ?? null, $localeName, $defaultLocaleName),
            $groupsByGroupKey,
        );
    }

    /**
     * @param array<string, array<mixed>> $groupsByGroupKey
     *
     * @return array<string, array<string, string>>
     */
    protected function getOptionLabelsByGroupKey(array $groupsByGroupKey, string $localeName, string $defaultLocaleName): array
    {
        return array_map(
            fn (array $group): array => $this->getOptionLabelsByOptionKey($group, $localeName, $defaultLocaleName),
            $groupsByGroupKey,
        );
    }

    /**
     * @param array<mixed> $group
     *
     * @return array<string, string>
     */
    protected function getOptionLabelsByOptionKey(array $group, string $localeName, string $defaultLocaleName): array
    {
        $optionLabelsByOptionKey = [];

        foreach ($this->configurableProductBasisValueReader->getArraysByKey($group[ConfigurableProductBasisReader::KEY_OPTIONS] ?? null) as $optionKey => $option) {
            $optionLabelsByOptionKey[$optionKey] = $this->findLocalizedText($option[ConfigurableProductBasisReader::KEY_LABEL] ?? null, $localeName, $defaultLocaleName)
                ?? (string)$optionKey;
        }

        return $optionLabelsByOptionKey;
    }

    protected function findLocalizedText(mixed $textsByLocale, string $localeName, string $defaultLocaleName): ?string
    {
        return $this->configurableProductLocalizedTextResolver->findText($this->configurableProductBasisValueReader->getTextsByLocale($textsByLocale), $localeName, $defaultLocaleName);
    }
}
