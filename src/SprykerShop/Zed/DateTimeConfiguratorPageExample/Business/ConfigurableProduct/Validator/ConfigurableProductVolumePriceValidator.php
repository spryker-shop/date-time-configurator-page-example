<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Selection\ConfigurableProductSelectionValidatorInterface;

class ConfigurableProductVolumePriceValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_GROUP_MISSING = 'date_time_configurator_page_example.configurable_product.validation.volume_price_group_missing';

    protected const string GLOSSARY_KEY_QUANTITY_NOT_ASCENDING = 'date_time_configurator_page_example.configurable_product.validation.volume_price_quantity_not_ascending';

    protected const string GLOSSARY_KEY_CONDITION_DUPLICATE = 'date_time_configurator_page_example.configurable_product.validation.volume_price_condition_duplicate';

    protected const string PARAMETER_GROUP = '%group%';

    protected const string PARAMETER_VOLUME_PRICE_NUMBER = '%volume_price_number%';

    protected const string PATH_CONDITION = 'volumePrices[%d].condition';

    protected const string PATH_TIER_QUANTITY = 'volumePrices[%d].prices.%s[%d].quantity';

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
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
        $groupKeys = array_keys($this->configurableProductBasisReader->getOptionKeysByGroupKey($basis));
        $requiredGroupKeys = $this->getRequiredGroupKeys($basis);
        $rules = $this->configurableProductBasisReader->getRules($basis);
        $sortedSelectionsByVolumePriceIndex = [];

        foreach ($this->configurableProductBasisReader->getVolumePrices($basis) as $volumePriceIndex => $volumePrice) {
            $conditionPath = sprintf(static::PATH_CONDITION, $volumePriceIndex);
            $selection = $this->configurableProductBasisReader->getVolumePriceCondition($volumePrice);
            $sortedSelection = $selection;
            ksort($sortedSelection);

            $errorCollectionTransfer = $this->validateSelectionCoversGroups($selection, $requiredGroupKeys, $conditionPath, $errorCollectionTransfer);
            $errorCollectionTransfer = $this->validateSelectionIsUnique($sortedSelection, $sortedSelectionsByVolumePriceIndex, $conditionPath, $errorCollectionTransfer);
            $sortedSelectionsByVolumePriceIndex[$volumePriceIndex] = $sortedSelection;
            $errorCollectionTransfer = $this->configurableProductSelectionValidator->validateSelection(
                $selection,
                $rules,
                array_fill_keys($groupKeys, $conditionPath),
                $errorCollectionTransfer,
            );
            $errorCollectionTransfer = $this->validateTierQuantitiesAscend($volumePrice, $volumePriceIndex, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return list<string>
     */
    protected function getRequiredGroupKeys(array $basis): array
    {
        $requiredGroupKeys = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $group) {
            if (!$this->configurableProductBasisReader->isGroupRequired($group)) {
                continue;
            }

            $requiredGroupKeys[] = $this->configurableProductBasisReader->getGroupKey($group);
        }

        return $requiredGroupKeys;
    }

    /**
     * @param array<string, string> $sortedSelection
     * @param array<int, array<string, string>> $sortedSelectionsByVolumePriceIndex
     */
    protected function validateSelectionIsUnique(
        array $sortedSelection,
        array $sortedSelectionsByVolumePriceIndex,
        string $conditionPath,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $duplicateVolumePriceIndex = array_search($sortedSelection, $sortedSelectionsByVolumePriceIndex, true);

        if ($duplicateVolumePriceIndex === false) {
            return $errorCollectionTransfer;
        }

        return $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEY_CONDITION_DUPLICATE,
            $conditionPath,
            [static::PARAMETER_VOLUME_PRICE_NUMBER => (string)($duplicateVolumePriceIndex + 1)],
        ));
    }

    /**
     * @param array<string, string> $selection
     * @param list<string> $groupKeys
     */
    protected function validateSelectionCoversGroups(
        array $selection,
        array $groupKeys,
        string $conditionPath,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($groupKeys as $groupKey) {
            if (isset($selection[$groupKey])) {
                continue;
            }

            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_GROUP_MISSING,
                $conditionPath,
                [static::PARAMETER_GROUP => $groupKey],
            ));
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $volumePrice
     */
    protected function validateTierQuantitiesAscend(
        array $volumePrice,
        int $volumePriceIndex,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($this->configurableProductBasisReader->getVolumePriceTiersByPriceMode($volumePrice) as $priceMode => $tiers) {
            $errorCollectionTransfer = $this->validatePriceModeTierQuantitiesAscend($tiers, $volumePriceIndex, (string)$priceMode, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param list<array<string, mixed>> $tiers
     */
    protected function validatePriceModeTierQuantitiesAscend(
        array $tiers,
        int $volumePriceIndex,
        string $priceMode,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $previousQuantity = 0;

        foreach ($tiers as $tierIndex => $tier) {
            $quantity = $this->configurableProductBasisReader->getTierQuantity($tier);

            if ($quantity <= $previousQuantity) {
                $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                    static::GLOSSARY_KEY_QUANTITY_NOT_ASCENDING,
                    sprintf(static::PATH_TIER_QUANTITY, $volumePriceIndex, $priceMode, $tierIndex),
                ));
            }

            $previousQuantity = $quantity;
        }

        return $errorCollectionTransfer;
    }
}
