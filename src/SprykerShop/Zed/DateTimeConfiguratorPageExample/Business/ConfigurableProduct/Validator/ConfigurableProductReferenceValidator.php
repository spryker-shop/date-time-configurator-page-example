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
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductStoreReaderInterface;

class ConfigurableProductReferenceValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_DUPLICATE_KEY = 'date_time_configurator_page_example.configurable_product.validation.duplicate_key';

    protected const string GLOSSARY_KEY_UNKNOWN_GROUP = 'date_time_configurator_page_example.configurable_product.validation.unknown_group';

    protected const string GLOSSARY_KEY_UNKNOWN_OPTION = 'date_time_configurator_page_example.configurable_product.validation.unknown_option';

    protected const string GLOSSARY_KEY_SAME_GROUP = 'date_time_configurator_page_example.configurable_product.validation.same_group';

    protected const string GLOSSARY_KEY_UNKNOWN_STORE = 'date_time_configurator_page_example.configurable_product.validation.unknown_store';

    protected const string PARAMETER_KEY = '%key%';

    protected const string PARAMETER_GROUP = '%group%';

    protected const string PARAMETER_OPTION = '%option%';

    protected const string PARAMETER_STORE = '%store%';

    protected const string PATH_GROUP_KEY = 'groups[%d].key';

    public const string PATH_GROUP_DEFAULT = 'groups[%d].default';

    protected const string PATH_OPTION_KEY = 'groups[%d].options[%d].key';

    protected const string PATH_OPTION_STORE_NAME = 'groups[%d].options[%d].availableQuantity[%d].condition.store_name';

    protected const string PATH_RULE_ID = 'rules[%d].id';

    protected const string PATH_RULE_GROUP = 'rules[%d].%s.group';

    protected const string PATH_RULE_OPTION = 'rules[%d].%s.options[%d]';

    protected const string PATH_VOLUME_PRICE_CONDITION = 'volumePrices[%d].condition.%s';

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductStoreReaderInterface $configurableProductStoreReader,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $optionKeysByGroupKey = $this->configurableProductBasisReader->getOptionKeysByGroupKey($basis);

        $errorCollectionTransfer = $this->validateGroups($basis, $errorCollectionTransfer);
        $errorCollectionTransfer = $this->validateRules($basis, $optionKeysByGroupKey, $errorCollectionTransfer);

        return $this->validateVolumePriceConditions($basis, $optionKeysByGroupKey, $errorCollectionTransfer);
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateGroups(array $basis, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $storeNames = $this->configurableProductStoreReader->getStoreNames();
        $groupKeys = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            $groupKey = $this->configurableProductBasisReader->getGroupKey($group);

            if (in_array($groupKey, $groupKeys, true)) {
                $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                    static::GLOSSARY_KEY_DUPLICATE_KEY,
                    sprintf(static::PATH_GROUP_KEY, $groupIndex),
                    [static::PARAMETER_KEY => $groupKey],
                ));
            }

            $groupKeys[] = $groupKey;
            $errorCollectionTransfer = $this->validateGroupOptions($group, $groupIndex, $storeNames, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $group
     * @param list<string> $storeNames
     */
    protected function validateGroupOptions(
        array $group,
        int $groupIndex,
        array $storeNames,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $groupKey = $this->configurableProductBasisReader->getGroupKey($group);
        $optionKeys = [];

        foreach ($this->configurableProductBasisReader->getOptions($group) as $optionIndex => $option) {
            $optionKey = $this->configurableProductBasisReader->getOptionKey($option);

            if (in_array($optionKey, $optionKeys, true)) {
                $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                    static::GLOSSARY_KEY_DUPLICATE_KEY,
                    sprintf(static::PATH_OPTION_KEY, $groupIndex, $optionIndex),
                    [static::PARAMETER_KEY => $optionKey],
                ));
            }

            $optionKeys[] = $optionKey;
            $errorCollectionTransfer = $this->validateAvailabilityStores($option, $groupIndex, $optionIndex, $storeNames, $errorCollectionTransfer);
        }

        $default = $this->configurableProductBasisReader->findGroupDefault($group);
        if ($default === null || in_array($default, $optionKeys, true)) {
            return $errorCollectionTransfer;
        }

        return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEY_UNKNOWN_OPTION,
            sprintf(static::PATH_GROUP_DEFAULT, $groupIndex),
            [static::PARAMETER_OPTION => $default, static::PARAMETER_GROUP => $groupKey],
        ));
    }

    /**
     * @param array<string, mixed> $option
     * @param list<string> $storeNames
     */
    protected function validateAvailabilityStores(
        array $option,
        int $groupIndex,
        int $optionIndex,
        array $storeNames,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $limitedStoreNames = [];

        foreach ($this->configurableProductBasisReader->getAvailabilityStoreNames($option) as $storeQuantityIndex => $storeName) {
            $errorCollectionTransfer = $this->validateAvailabilityStore(
                $storeName,
                $limitedStoreNames,
                $storeNames,
                sprintf(static::PATH_OPTION_STORE_NAME, $groupIndex, $optionIndex, $storeQuantityIndex),
                $errorCollectionTransfer,
            );
            $limitedStoreNames[] = $storeName;
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param list<string> $limitedStoreNames
     * @param list<string> $storeNames
     */
    protected function validateAvailabilityStore(
        string $storeName,
        array $limitedStoreNames,
        array $storeNames,
        string $path,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        if (in_array($storeName, $limitedStoreNames, true)) {
            return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_DUPLICATE_KEY,
                $path,
                [static::PARAMETER_KEY => $storeName],
            ));
        }

        if (in_array($storeName, $storeNames, true)) {
            return $errorCollectionTransfer;
        }

        return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEY_UNKNOWN_STORE,
            $path,
            [static::PARAMETER_STORE => $storeName],
        ));
    }

    /**
     * @param array<string, mixed> $basis
     * @param array<string, list<string>> $optionKeysByGroupKey
     */
    protected function validateRules(array $basis, array $optionKeysByGroupKey, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $ruleIds = [];

        foreach ($this->configurableProductBasisReader->getRules($basis) as $ruleIndex => $rule) {
            $ruleId = $this->configurableProductBasisReader->getRuleId($rule);

            if (in_array($ruleId, $ruleIds, true)) {
                $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                    static::GLOSSARY_KEY_DUPLICATE_KEY,
                    sprintf(static::PATH_RULE_ID, $ruleIndex),
                    [static::PARAMETER_KEY => $ruleId],
                ));
            }

            $ruleIds[] = $ruleId;
            $errorCollectionTransfer = $this->validateRuleSide($rule, $ruleIndex, ConfigurableProductBasisReader::RULE_SIDE_IF, $optionKeysByGroupKey, $errorCollectionTransfer);
            $errorCollectionTransfer = $this->validateRuleSide($rule, $ruleIndex, ConfigurableProductBasisReader::RULE_SIDE_THEN, $optionKeysByGroupKey, $errorCollectionTransfer);
            $errorCollectionTransfer = $this->validateRuleGroupsDiffer($rule, $ruleIndex, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $rule
     * @param array<string, list<string>> $optionKeysByGroupKey
     */
    protected function validateRuleSide(
        array $rule,
        int $ruleIndex,
        string $ruleSide,
        array $optionKeysByGroupKey,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $groupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, $ruleSide);

        if (!isset($optionKeysByGroupKey[$groupKey])) {
            return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_UNKNOWN_GROUP,
                sprintf(static::PATH_RULE_GROUP, $ruleIndex, $ruleSide),
                [static::PARAMETER_GROUP => $groupKey],
            ));
        }

        foreach ($this->configurableProductBasisReader->getRuleConditionOptions($rule, $ruleSide) as $optionIndex => $optionKey) {
            if (in_array($optionKey, $optionKeysByGroupKey[$groupKey], true)) {
                continue;
            }

            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_UNKNOWN_OPTION,
                sprintf(static::PATH_RULE_OPTION, $ruleIndex, $ruleSide, $optionIndex),
                [static::PARAMETER_OPTION => $optionKey, static::PARAMETER_GROUP => $groupKey],
            ));
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $rule
     */
    protected function validateRuleGroupsDiffer(array $rule, int $ruleIndex, ErrorCollectionTransfer $errorCollectionTransfer): ErrorCollectionTransfer
    {
        $ifGroupKey = $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_IF);

        if ($ifGroupKey !== $this->configurableProductBasisReader->getRuleConditionGroup($rule, ConfigurableProductBasisReader::RULE_SIDE_THEN)) {
            return $errorCollectionTransfer;
        }

        return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEY_SAME_GROUP,
            sprintf(static::PATH_RULE_GROUP, $ruleIndex, ConfigurableProductBasisReader::RULE_SIDE_THEN),
            [static::PARAMETER_GROUP => $ifGroupKey],
        ));
    }

    /**
     * @param array<string, mixed> $basis
     * @param array<string, list<string>> $optionKeysByGroupKey
     */
    protected function validateVolumePriceConditions(
        array $basis,
        array $optionKeysByGroupKey,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($this->configurableProductBasisReader->getVolumePrices($basis) as $volumePriceIndex => $volumePrice) {
            foreach ($this->configurableProductBasisReader->getVolumePriceCondition($volumePrice) as $groupKey => $optionKey) {
                $errorCollectionTransfer = $this->validateVolumePriceSelection(
                    (string)$groupKey,
                    $optionKey,
                    sprintf(static::PATH_VOLUME_PRICE_CONDITION, $volumePriceIndex, $groupKey),
                    $optionKeysByGroupKey,
                    $errorCollectionTransfer,
                );
            }
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, list<string>> $optionKeysByGroupKey
     */
    protected function validateVolumePriceSelection(
        string $groupKey,
        string $optionKey,
        string $path,
        array $optionKeysByGroupKey,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        if (!isset($optionKeysByGroupKey[$groupKey])) {
            return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_UNKNOWN_GROUP,
                $path,
                [static::PARAMETER_GROUP => $groupKey],
            ));
        }

        if (in_array($optionKey, $optionKeysByGroupKey[$groupKey], true)) {
            return $errorCollectionTransfer;
        }

        return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEY_UNKNOWN_OPTION,
            $path,
            [static::PARAMETER_OPTION => $optionKey, static::PARAMETER_GROUP => $groupKey],
        ));
    }
}
