<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule;

use Generated\Shared\Transfer\ConfigurableProductRuleViolationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;

class ConfigurableProductRuleEvaluator implements ConfigurableProductRuleEvaluatorInterface
{
    public const string RULE_TYPE_EXCLUDE = 'exclude';

    public const string RULE_TYPE_REQUIRE = 'require';

    /**
     * @var list<string>
     */
    public const array SUPPORTED_RULE_TYPES = [
        self::RULE_TYPE_EXCLUDE,
        self::RULE_TYPE_REQUIRE,
    ];

    /**
     * @var list<array{string, string}> Trigger side and target side of each direction an `exclude` rule works in.
     */
    protected const array EXCLUDE_RULE_DIRECTIONS = [
        [ConfigurableProductBasisReader::RULE_SIDE_IF, ConfigurableProductBasisReader::RULE_SIDE_THEN],
        [ConfigurableProductBasisReader::RULE_SIDE_THEN, ConfigurableProductBasisReader::RULE_SIDE_IF],
    ];

    public function __construct(protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader)
    {
    }

    /**
     * @param array<string, string> $selection
     * @param list<array<string, mixed>> $rules
     *
     * @return list<\Generated\Shared\Transfer\ConfigurableProductRuleViolationTransfer>
     */
    public function getSelectionViolations(array $selection, array $rules): array
    {
        $configurableProductRuleViolationTransfers = [];

        foreach ($rules as $rule) {
            $configurableProductRuleViolationTransfer = $this->findSelectionViolation($selection, $rule);

            if ($configurableProductRuleViolationTransfer !== null) {
                $configurableProductRuleViolationTransfers[] = $configurableProductRuleViolationTransfer;
            }
        }

        return $configurableProductRuleViolationTransfers;
    }

    /**
     * @param list<string> $targetOptionKeys
     * @param list<array<string, mixed>> $rules
     *
     * @return array{optionKeys: list<string>, ruleIds: list<string>}
     */
    public function getSelectableOptionKeys(
        string $triggerGroup,
        string $triggerOption,
        string $targetGroup,
        array $targetOptionKeys,
        array $rules
    ): array {
        $selectableOptionKeys = $targetOptionKeys;
        $ruleIds = [];

        foreach ($rules as $rule) {
            $remainingOptionKeys = $this->applyRuleToTargetOptions($rule, $triggerGroup, $triggerOption, $targetGroup, $selectableOptionKeys);

            if ($remainingOptionKeys !== $selectableOptionKeys) {
                $ruleIds[] = $this->configurableProductBasisReader->getRuleId($rule);
                $selectableOptionKeys = $remainingOptionKeys;
            }
        }

        return ['optionKeys' => $selectableOptionKeys, 'ruleIds' => $ruleIds];
    }

    /**
     * @param array<string, string> $selection
     * @param array<string, mixed> $rule
     */
    protected function findSelectionViolation(array $selection, array $rule): ?ConfigurableProductRuleViolationTransfer
    {
        $ruleType = $this->configurableProductBasisReader->getRuleType($rule);

        if (!in_array($ruleType, static::SUPPORTED_RULE_TYPES, true)) {
            return null;
        }

        $ifGroup = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_IF);
        $ifSelectedOption = $selection[$ifGroup] ?? null;

        if ($ifSelectedOption === null || !in_array($ifSelectedOption, $this->configurableProductBasisReader->getRuleConditionOptions($rule, ConfigurableProductBasisReader::RULE_SIDE_IF), true)) {
            return null;
        }

        $thenGroup = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN);
        $thenSelectedOption = $selection[$thenGroup] ?? null;
        $isThenOptionSelected = $thenSelectedOption !== null
            && in_array($thenSelectedOption, $this->configurableProductBasisReader->getRuleConditionOptions($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN), true);

        $isViolated = $ruleType === static::RULE_TYPE_REQUIRE ? !$isThenOptionSelected : $isThenOptionSelected;

        if (!$isViolated) {
            return null;
        }

        return (new ConfigurableProductRuleViolationTransfer())
            ->setRuleId($this->configurableProductBasisReader->getRuleId($rule))
            ->setRuleType($ruleType)
            ->setTriggerGroup($ifGroup)
            ->setTriggerOption($ifSelectedOption)
            ->setTargetGroup($thenGroup)
            ->setTargetOption($thenSelectedOption);
    }

    /**
     * @param array<string, mixed> $rule
     * @param list<string> $selectableOptionKeys
     *
     * @return list<string>
     */
    protected function applyRuleToTargetOptions(
        array $rule,
        string $triggerGroup,
        string $triggerOption,
        string $targetGroup,
        array $selectableOptionKeys
    ): array {
        $ruleType = $this->configurableProductBasisReader->getRuleType($rule);

        if (!in_array($ruleType, static::SUPPORTED_RULE_TYPES, true)) {
            return $selectableOptionKeys;
        }

        if ($ruleType === static::RULE_TYPE_REQUIRE) {
            return $this->applyRequireRule($rule, $triggerGroup, $triggerOption, $targetGroup, $selectableOptionKeys);
        }

        return $this->applyExcludeRule($rule, $triggerGroup, $triggerOption, $targetGroup, $selectableOptionKeys);
    }

    /**
     * @param array<string, mixed> $rule
     * @param list<string> $selectableOptionKeys
     *
     * @return list<string>
     */
    protected function applyExcludeRule(
        array $rule,
        string $triggerGroup,
        string $triggerOption,
        string $targetGroup,
        array $selectableOptionKeys
    ): array {
        foreach (static::EXCLUDE_RULE_DIRECTIONS as [$triggerSide, $targetSide]) {
            if (!$this->isRuleSideMatching($rule, $triggerSide, $triggerGroup, $triggerOption) || $this->configurableProductBasisReader->getRuleConditionGroup($rule, $targetSide) !== $targetGroup) {
                continue;
            }

            $selectableOptionKeys = array_values(array_diff($selectableOptionKeys, $this->configurableProductBasisReader->getRuleConditionOptions($rule, $targetSide)));
        }

        return $selectableOptionKeys;
    }

    /**
     * @param array<string, mixed> $rule
     * @param list<string> $selectableOptionKeys
     *
     * @return list<string>
     */
    protected function applyRequireRule(
        array $rule,
        string $triggerGroup,
        string $triggerOption,
        string $targetGroup,
        array $selectableOptionKeys
    ): array {
        if (
            !$this->isRuleSideMatching($rule, ConfigurableProductBasisReader::RULE_SIDE_IF, $triggerGroup, $triggerOption)
            || $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN) !== $targetGroup
        ) {
            return $selectableOptionKeys;
        }

        return array_values(array_intersect(
            $selectableOptionKeys,
            $this->configurableProductBasisReader->getRuleConditionOptions($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN),
        ));
    }

    /**
     * @param array<string, mixed> $rule
     */
    protected function isRuleSideMatching(array $rule, string $ruleSide, string $group, string $option): bool
    {
        return $this->configurableProductBasisReader->getRuleConditionGroup($rule, $ruleSide) === $group
            && in_array($option, $this->configurableProductBasisReader->getRuleConditionOptions($rule, $ruleSide), true);
    }
}
