<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule;

interface ConfigurableProductRuleEvaluatorInterface
{
    /**
     * @param array<string, string> $selection Option keys by group key.
     * @param list<array<string, mixed>> $rules
     *
     * @return list<\Generated\Shared\Transfer\ConfigurableProductRuleViolationTransfer>
     */
    public function getSelectionViolations(array $selection, array $rules): array;

    /**
     * @param list<string> $targetOptionKeys
     * @param list<array<string, mixed>> $rules
     *
     * @return array{optionKeys: list<string>, ruleIds: list<string>} The target options that stay selectable while the trigger option is selected, and the rules that removed the others.
     */
    public function getSelectableOptionKeys(
        string $triggerGroup,
        string $triggerOption,
        string $targetGroup,
        array $targetOptionKeys,
        array $rules
    ): array;
}
