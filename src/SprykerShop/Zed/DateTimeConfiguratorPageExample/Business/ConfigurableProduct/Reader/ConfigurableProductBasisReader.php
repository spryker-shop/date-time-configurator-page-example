<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

class ConfigurableProductBasisReader implements ConfigurableProductBasisReaderInterface
{
    public const string RULE_SIDE_IF = 'if';

    public const string RULE_SIDE_THEN = 'then';

    public const string AMOUNT_TYPE_NET = 'net_price';

    public const string AMOUNT_TYPE_GROSS = 'gross_price';

    public const string KEY_DEFAULT_LOCALE = 'defaultLocale';

    public const string KEY_CURRENCIES = 'currencies';

    protected const string KEY_PRODUCT = 'product';

    protected const string KEY_NAME = 'name';

    public const string KEY_BASE_PRICE = 'basePrice';

    public const string KEY_GROUPS = 'groups';

    public const string KEY_KEY = 'key';

    public const string KEY_DEFAULT = 'default';

    public const string KEY_LABEL = 'label';

    protected const string KEY_TOOLTIP = 'tooltip';

    public const string KEY_REQUIRED = 'required';

    public const string KEY_OPTIONS = 'options';

    protected const string KEY_PRICE = 'price';

    protected const string KEY_AVAILABLE_QUANTITY = 'availableQuantity';

    protected const string KEY_CONDITION = 'condition';

    protected const string KEY_STORE_NAME = 'store_name';

    public const string KEY_RULES = 'rules';

    public const string KEY_ID = 'id';

    public const string KEY_TYPE = 'type';

    public const string KEY_GROUP = 'group';

    protected const string KEY_MESSAGE = 'message';

    protected const string KEY_VOLUME_PRICES = 'volumePrices';

    protected const string KEY_PRICES = 'prices';

    protected const string KEY_QUANTITY = 'quantity';

    /**
     * @param array<string, mixed> $basis
     */
    public function getDefaultLocale(array $basis): string
    {
        return (string)$basis[static::KEY_DEFAULT_LOCALE];
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    public function getCurrencies(array $basis): array
    {
        /** @var list<string> $currencies */
        $currencies = $basis[static::KEY_CURRENCIES];

        return $currencies;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, string>
     */
    public function getProductName(array $basis): array
    {
        /** @var array<string, string> $productName */
        $productName = $basis[static::KEY_PRODUCT][static::KEY_NAME];

        return $productName;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, int>>|null
     */
    public function findBasePrice(array $basis): ?array
    {
        /** @var array<string, array<string, int>>|null $basePrice */
        $basePrice = $basis[static::KEY_BASE_PRICE] ?? null;

        return $basePrice;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getGroups(array $basis): array
    {
        /** @var list<array<string, mixed>> $groups */
        $groups = $basis[static::KEY_GROUPS];

        return $groups;
    }

    /**
     * @param array<string, mixed> $group
     */
    public function getGroupKey(array $group): string
    {
        return (string)$group[static::KEY_KEY];
    }

    /**
     * @param array<string, mixed> $group
     */
    public function isGroupRequired(array $group): bool
    {
        return (bool)($group[static::KEY_REQUIRED] ?? false);
    }

    /**
     * @param array<string, mixed> $group
     */
    public function findGroupDefault(array $group): ?string
    {
        if (!isset($group[static::KEY_DEFAULT])) {
            return null;
        }

        return (string)$group[static::KEY_DEFAULT];
    }

    /**
     * @param array<string, mixed> $group
     *
     * @return array<string, string>
     */
    public function getGroupLabel(array $group): array
    {
        /** @var array<string, string> $label */
        $label = $group[static::KEY_LABEL];

        return $label;
    }

    /**
     * @param array<string, mixed> $group
     *
     * @return array<string, string>|null
     */
    public function findGroupTooltip(array $group): ?array
    {
        /** @var array<string, string>|null $tooltip */
        $tooltip = $group[static::KEY_TOOLTIP] ?? null;

        return $tooltip;
    }

    /**
     * @param array<string, mixed> $group
     *
     * @return list<array<string, mixed>>
     */
    public function getOptions(array $group): array
    {
        /** @var list<array<string, mixed>> $options */
        $options = $group[static::KEY_OPTIONS];

        return $options;
    }

    /**
     * @param array<string, mixed> $option
     */
    public function getOptionKey(array $option): string
    {
        return (string)$option[static::KEY_KEY];
    }

    /**
     * @param array<string, mixed> $option
     *
     * @return array<string, string>
     */
    public function getOptionLabel(array $option): array
    {
        /** @var array<string, string> $label */
        $label = $option[static::KEY_LABEL];

        return $label;
    }

    /**
     * @param array<string, mixed> $option
     *
     * @return array<string, array<string, int>>
     */
    public function getOptionPrice(array $option): array
    {
        /** @var array<string, array<string, int>> $price */
        $price = $option[static::KEY_PRICE];

        return $price;
    }

    /**
     * @param array<string, mixed> $option
     *
     * @return list<string>
     */
    public function getAvailabilityStoreNames(array $option): array
    {
        $availableQuantity = $option[static::KEY_AVAILABLE_QUANTITY] ?? null;
        if (!is_array($availableQuantity)) {
            return [];
        }

        $storeNames = [];
        foreach ($availableQuantity as $storeQuantity) {
            $storeNames[] = (string)$storeQuantity[static::KEY_CONDITION][static::KEY_STORE_NAME];
        }

        return $storeNames;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, list<string>>
     */
    public function getOptionKeysByGroupKey(array $basis): array
    {
        $optionKeysByGroupKey = [];
        foreach ($this->getGroups($basis) as $group) {
            $optionKeysByGroupKey[$this->getGroupKey($group)] ??= array_map(
                fn (array $option): string => $this->getOptionKey($option),
                $this->getOptions($group),
            );
        }

        return $optionKeysByGroupKey;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getRules(array $basis): array
    {
        /** @var list<array<string, mixed>> $rules */
        $rules = $basis[static::KEY_RULES];

        return $rules;
    }

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleId(array $rule): string
    {
        return (string)$rule[static::KEY_ID];
    }

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleType(array $rule): string
    {
        return (string)$rule[static::KEY_TYPE];
    }

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleConditionGroup(array $rule, string $ruleSide): string
    {
        return (string)$rule[$ruleSide][static::KEY_GROUP];
    }

    /**
     * @param array<string, mixed> $rule
     *
     * @return list<string>
     */
    public function getRuleConditionOptions(array $rule, string $ruleSide): array
    {
        /** @var list<string> $options */
        $options = $rule[$ruleSide][static::KEY_OPTIONS];

        return $options;
    }

    /**
     * @param array<string, mixed> $rule
     *
     * @return array<string, string>|null
     */
    public function findRuleConditionMessage(array $rule, string $ruleSide): ?array
    {
        /** @var array<string, string>|null $message */
        $message = $rule[$ruleSide][static::KEY_MESSAGE] ?? null;

        return $message;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getVolumePrices(array $basis): array
    {
        /** @var list<array<string, mixed>> $volumePrices */
        $volumePrices = $basis[static::KEY_VOLUME_PRICES] ?? [];

        return $volumePrices;
    }

    /**
     * @param array<string, mixed> $volumePrice
     *
     * @return array<string, string>
     */
    public function getVolumePriceCondition(array $volumePrice): array
    {
        /** @var array<string, string> $condition */
        $condition = $volumePrice[static::KEY_CONDITION];

        return $condition;
    }

    /**
     * @param array<string, mixed> $volumePrice
     *
     * @return array<string, list<array<string, mixed>>>
     */
    public function getVolumePriceTiersByPriceMode(array $volumePrice): array
    {
        /** @var array<string, list<array<string, mixed>>> $tiersByPriceMode */
        $tiersByPriceMode = $volumePrice[static::KEY_PRICES];

        return $tiersByPriceMode;
    }

    /**
     * @param array<string, mixed> $tier
     */
    public function getTierQuantity(array $tier): int
    {
        return (int)$tier[static::KEY_QUANTITY];
    }

    /**
     * @param array<string, mixed> $tier
     *
     * @return array<string, int>
     */
    public function getTierAmounts(array $tier, string $amountType): array
    {
        /** @var array<string, int> $amounts */
        $amounts = $tier[$amountType];

        return $amounts;
    }
}
