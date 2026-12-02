<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection;

use Generated\Shared\Transfer\ConfigurableProductRuleViolationTransfer;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Rule\ConfigurableProductRuleEvaluatorInterface;

class ConfigurableProductSelectionValidator implements ConfigurableProductSelectionValidatorInterface
{
    protected const string GLOSSARY_KEY_SELECTION_MISSING = 'date_time_configurator_page_example.configurable_product.validation.selection_missing';

    /**
     * @var array<string, string>
     */
    protected const array GLOSSARY_KEYS_BY_RULE_TYPE = [
        ConfigurableProductRuleEvaluator::RULE_TYPE_EXCLUDE => 'date_time_configurator_page_example.configurable_product.validation.selection_excluded',
        ConfigurableProductRuleEvaluator::RULE_TYPE_REQUIRE => 'date_time_configurator_page_example.configurable_product.validation.selection_not_required',
    ];

    protected const string PARAMETER_OPTION = '%option%';

    protected const string PARAMETER_GROUP = '%group%';

    protected const string PARAMETER_RULE = '%rule%';

    protected const string PARAMETER_TRIGGER_GROUP = '%trigger_group%';

    protected const string PARAMETER_TRIGGER_OPTION = '%trigger_option%';

    public function __construct(
        protected ConfigurableProductRuleEvaluatorInterface $configurableProductRuleEvaluator,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, string> $selection
     * @param list<array<string, mixed>> $rules
     * @param array<string, string> $pathsByGroupKey
     */
    public function validateSelection(
        array $selection,
        array $rules,
        array $pathsByGroupKey,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($this->configurableProductRuleEvaluator->getSelectionViolations($selection, $rules) as $configurableProductRuleViolationTransfer) {
            $errorCollectionTransfer->addError($this->createViolationErrorTransfer(
                $configurableProductRuleViolationTransfer,
                $pathsByGroupKey[$configurableProductRuleViolationTransfer->getTargetGroupOrFail()] ?? '',
            ));
        }

        return $errorCollectionTransfer;
    }

    protected function createViolationErrorTransfer(
        ConfigurableProductRuleViolationTransfer $configurableProductRuleViolationTransfer,
        string $path
    ): ErrorTransfer {
        $parameters = [
            static::PARAMETER_RULE => $configurableProductRuleViolationTransfer->getRuleIdOrFail(),
            static::PARAMETER_TRIGGER_GROUP => $configurableProductRuleViolationTransfer->getTriggerGroupOrFail(),
            static::PARAMETER_TRIGGER_OPTION => $configurableProductRuleViolationTransfer->getTriggerOptionOrFail(),
        ];

        $targetOption = $configurableProductRuleViolationTransfer->getTargetOption();
        if ($targetOption === null) {
            return $this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_SELECTION_MISSING,
                $path,
                $parameters + [static::PARAMETER_GROUP => $configurableProductRuleViolationTransfer->getTargetGroupOrFail()],
            );
        }

        return $this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEYS_BY_RULE_TYPE[$configurableProductRuleViolationTransfer->getRuleTypeOrFail()] ?? static::GLOSSARY_KEY_SELECTION_MISSING,
            $path,
            $parameters + [
                static::PARAMETER_OPTION => $targetOption,
                static::PARAMETER_GROUP => $configurableProductRuleViolationTransfer->getTargetGroupOrFail(),
            ],
        );
    }
}
