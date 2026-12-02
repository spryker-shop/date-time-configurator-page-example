<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluatorInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection\ConfigurableProductSelectionValidatorInterface;

class ConfigurableProductRuleValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_OPTION_WITHOUT_CHOICE = 'date_time_configurator_page_example.configurable_product.validation.option_without_choice';

    protected const string GLOSSARY_KEY_REQUIRE_CYCLE = 'date_time_configurator_page_example.configurable_product.validation.require_cycle';

    protected const string PARAMETER_OPTION = '%option%';

    protected const string PARAMETER_GROUP = '%group%';

    protected const string PARAMETER_RULES = '%rules%';

    protected const string PARAMETER_CYCLE = '%cycle%';

    protected const string PATH_OPTION = 'groups[%d].options[%d]';

    protected const string PATH_GROUP = 'groups[%d]';

    protected const string PATH_RULE = 'rules[%d]';

    protected const string CYCLE_SEPARATOR = ' → ';

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductRuleEvaluatorInterface $configurableProductRuleEvaluator,
        protected ConfigurableProductSelectionValidatorInterface $configurableProductSelectionValidator,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $errorCollectionTransfer = $this->validateOptionsKeepChoices($basis, $errorCollectionTransfer);
        $errorCollectionTransfer = $this->validateRequireRulesHaveNoCycle($basis, $errorCollectionTransfer);

        return $this->validateDefaults($basis, $errorCollectionTransfer);
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateOptionsKeepChoices(array $basis, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $optionKeysByGroupKey = $this->configurableProductBasisReader->getOptionKeysByGroupKey($basis);
        $rules = $this->configurableProductBasisReader->getRules($basis);

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            foreach ($this->configurableProductBasisReader->getOptions($group) as $optionIndex => $option) {
                $errorCollectionTransfer = $this->validateOptionKeepsChoices(
                    $this->configurableProductBasisReader->getGroupKey($group),
                    $this->configurableProductBasisReader->getOptionKey($option),
                    sprintf(static::PATH_OPTION, $groupIndex, $optionIndex),
                    $optionKeysByGroupKey,
                    $rules,
                    $errorCollectionTransfer,
                );
            }
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, list<string>> $optionKeysByGroupKey
     * @param list<array<string, mixed>> $rules
     */
    protected function validateOptionKeepsChoices(
        string $groupKey,
        string $optionKey,
        string $path,
        array $optionKeysByGroupKey,
        array $rules,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($optionKeysByGroupKey as $targetGroupKey => $targetOptionKeys) {
            if ($targetGroupKey === $groupKey) {
                continue;
            }

            $selectableOptions = $this->configurableProductRuleEvaluator->getSelectableOptionKeys($groupKey, $optionKey, $targetGroupKey, $targetOptionKeys, $rules);
            if ($selectableOptions['optionKeys'] !== []) {
                continue;
            }

            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_OPTION_WITHOUT_CHOICE,
                $path,
                [
                    static::PARAMETER_OPTION => $optionKey,
                    static::PARAMETER_GROUP => $targetGroupKey,
                    static::PARAMETER_RULES => implode(', ', $selectableOptions['ruleIds']),
                ],
            ));
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateRequireRulesHaveNoCycle(array $basis, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $targetGroupKeysByGroupKey = $this->getRequireRuleTargetGroupKeysByGroupKey($basis);

        foreach ($this->configurableProductBasisReader->getRules($basis) as $ruleIndex => $rule) {
            if ($this->configurableProductBasisReader->getRuleType($rule) !== ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE) {
                continue;
            }

            $ifGroupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_IF);
            $thenGroupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN);
            $pathBack = $this->findGroupPath($thenGroupKey, $ifGroupKey, $targetGroupKeysByGroupKey);

            if ($pathBack === null) {
                continue;
            }

            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_REQUIRE_CYCLE,
                sprintf(static::PATH_RULE, $ruleIndex),
                [static::PARAMETER_CYCLE => implode(static::CYCLE_SEPARATOR, array_merge([$ifGroupKey], $pathBack))],
            ));
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, string>>
     */
    protected function getRequireRuleTargetGroupKeysByGroupKey(array $basis): array
    {
        $targetGroupKeysByGroupKey = [];

        foreach ($this->configurableProductBasisReader->getRules($basis) as $rule) {
            if ($this->configurableProductBasisReader->getRuleType($rule) !== ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE) {
                continue;
            }

            $ifGroupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_IF);
            $thenGroupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN);
            $targetGroupKeysByGroupKey[$ifGroupKey][$thenGroupKey] = $thenGroupKey;
        }

        return $targetGroupKeysByGroupKey;
    }

    /**
     * @param array<string, array<string, string>> $targetGroupKeysByGroupKey
     *
     * @return list<string>|null The shortest list of groups from `$fromGroupKey` to `$toGroupKey` along `require` rules, or `null` when there is no such path.
     */
    protected function findGroupPath(string $fromGroupKey, string $toGroupKey, array $targetGroupKeysByGroupKey): ?array
    {
        $previousGroupKeys = [$fromGroupKey => null];
        $groupKeysToVisit = [$fromGroupKey];

        for ($i = 0; isset($groupKeysToVisit[$i]); $i++) {
            $groupKey = $groupKeysToVisit[$i];

            if ($groupKey === $toGroupKey) {
                return $this->buildGroupPath($toGroupKey, $previousGroupKeys);
            }

            foreach ($targetGroupKeysByGroupKey[$groupKey] ?? [] as $targetGroupKey) {
                if (array_key_exists($targetGroupKey, $previousGroupKeys)) {
                    continue;
                }

                $previousGroupKeys[$targetGroupKey] = $groupKey;
                $groupKeysToVisit[] = $targetGroupKey;
            }
        }

        return null;
    }

    /**
     * @param array<string, string|null> $previousGroupKeys
     *
     * @return list<string>
     */
    protected function buildGroupPath(string $toGroupKey, array $previousGroupKeys): array
    {
        $groupPath = [];

        for ($groupKey = $toGroupKey; $groupKey !== null; $groupKey = $previousGroupKeys[$groupKey]) {
            array_unshift($groupPath, $groupKey);
        }

        return $groupPath;
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateDefaults(array $basis, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $defaultSelection = [];
        $pathsByGroupKey = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            $groupKey = $this->configurableProductBasisReader->getGroupKey($group);
            $default = $this->configurableProductBasisReader->findGroupDefault($group);
            $pathsByGroupKey[$groupKey] = sprintf($default === null ? static::PATH_GROUP : ConfigurableProductReferenceValidator::PATH_GROUP_DEFAULT, $groupIndex);

            if ($default !== null) {
                $defaultSelection[$groupKey] = $default;
            }
        }

        return $this->configurableProductSelectionValidator->validateSelection(
            $defaultSelection,
            $this->configurableProductBasisReader->getRules($basis),
            $pathsByGroupKey,
            $errorCollectionTransfer,
        );
    }
}
