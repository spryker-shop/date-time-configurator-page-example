<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

interface ConfigurableProductBasisReaderInterface
{
    /**
     * @param array<string, mixed> $basis
     */
    public function getDefaultLocale(array $basis): string;

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    public function getCurrencies(array $basis): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, string>
     */
    public function getProductName(array $basis): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, int>>|null
     */
    public function findBasePrice(array $basis): ?array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getGroups(array $basis): array;

    /**
     * @param array<string, mixed> $group
     */
    public function getGroupKey(array $group): string;

    /**
     * @param array<string, mixed> $group
     */
    public function isGroupRequired(array $group): bool;

    /**
     * @param array<string, mixed> $group
     */
    public function findGroupDefault(array $group): ?string;

    /**
     * @param array<string, mixed> $group
     *
     * @return array<string, string>
     */
    public function getGroupLabel(array $group): array;

    /**
     * @param array<string, mixed> $group
     *
     * @return array<string, string>|null
     */
    public function findGroupTooltip(array $group): ?array;

    /**
     * @param array<string, mixed> $group
     *
     * @return list<array<string, mixed>>
     */
    public function getOptions(array $group): array;

    /**
     * @param array<string, mixed> $option
     */
    public function getOptionKey(array $option): string;

    /**
     * @param array<string, mixed> $option
     *
     * @return array<string, string>
     */
    public function getOptionLabel(array $option): array;

    /**
     * @param array<string, mixed> $option
     *
     * @return array<string, array<string, int>>
     */
    public function getOptionPrice(array $option): array;

    /**
     * @param array<string, mixed> $option
     *
     * @return list<string> Store names of the per-store availability limits; empty for a limit for all stores.
     */
    public function getAvailabilityStoreNames(array $option): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, list<string>>
     */
    public function getOptionKeysByGroupKey(array $basis): array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getRules(array $basis): array;

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleId(array $rule): string;

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleType(array $rule): string;

    /**
     * @param array<string, mixed> $rule
     */
    public function getRuleConditionGroup(array $rule, string $ruleSide): string;

    /**
     * @param array<string, mixed> $rule
     *
     * @return list<string>
     */
    public function getRuleConditionOptions(array $rule, string $ruleSide): array;

    /**
     * @param array<string, mixed> $rule
     *
     * @return array<string, string>|null
     */
    public function findRuleConditionMessage(array $rule, string $ruleSide): ?array;

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<array<string, mixed>>
     */
    public function getVolumePrices(array $basis): array;

    /**
     * @param array<string, mixed> $volumePrice
     *
     * @return array<string, string> Option keys by group key.
     */
    public function getVolumePriceCondition(array $volumePrice): array;

    /**
     * @param array<string, mixed> $volumePrice
     *
     * @return array<string, list<array<string, mixed>>> Price tiers by price mode.
     */
    public function getVolumePriceTiersByPriceMode(array $volumePrice): array;

    /**
     * @param array<string, mixed> $tier
     */
    public function getTierQuantity(array $tier): int;

    /**
     * @param array<string, mixed> $tier
     *
     * @return array<string, int> Amounts by currency.
     */
    public function getTierAmounts(array $tier, string $amountType): array;
}
