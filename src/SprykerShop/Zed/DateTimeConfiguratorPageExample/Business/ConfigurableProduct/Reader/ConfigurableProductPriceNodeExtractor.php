<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

class ConfigurableProductPriceNodeExtractor implements ConfigurableProductPriceNodeExtractorInterface
{
    protected const string PATH_OPTION_PRICE = 'groups[%d].options[%d].price';

    protected const string PATH_VOLUME_PRICE_MODES = 'volumePrices[%d].prices';

    protected const string PATH_VOLUME_PRICE_TIER_AMOUNTS = 'volumePrices[%d].prices.%s[%d].%s';

    /**
     * @var list<string>
     */
    protected const array AMOUNT_TYPES = [
        ConfigurableProductBasisReader::AMOUNT_TYPE_NET,
        ConfigurableProductBasisReader::AMOUNT_TYPE_GROSS,
    ];

    public function __construct(protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader)
    {
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, array<string, int>>>
     */
    public function extractOptionPriceNodes(array $basis): array
    {
        $priceNodes = [];

        $basePrice = $this->configurableProductBasisReader->findBasePrice($basis);
        if ($basePrice !== null) {
            $priceNodes[ConfigurableProductBasisReader::KEY_BASE_PRICE] = $basePrice;
        }

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            foreach ($this->configurableProductBasisReader->getOptions($group) as $optionIndex => $option) {
                $priceNodes[sprintf(static::PATH_OPTION_PRICE, $groupIndex, $optionIndex)] = $this->configurableProductBasisReader->getOptionPrice($option);
            }
        }

        return $priceNodes;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, int>>
     */
    public function extractVolumePriceAmountNodes(array $basis): array
    {
        $amountNodes = [];

        foreach ($this->configurableProductBasisReader->getVolumePrices($basis) as $volumePriceIndex => $volumePrice) {
            $tiersByPriceMode = $this->configurableProductBasisReader->getVolumePriceTiersByPriceMode($volumePrice);

            foreach ($tiersByPriceMode as $priceMode => $tiers) {
                $amountNodes += $this->extractTierAmountNodes($volumePriceIndex, $priceMode, $tiers);
            }
        }

        return $amountNodes;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, list<string>>
     */
    public function extractVolumePriceModes(array $basis): array
    {
        $priceModesByPath = [];

        foreach ($this->configurableProductBasisReader->getVolumePrices($basis) as $volumePriceIndex => $volumePrice) {
            $priceModesByPath[sprintf(static::PATH_VOLUME_PRICE_MODES, $volumePriceIndex)] = array_map(
                'strval',
                array_keys($this->configurableProductBasisReader->getVolumePriceTiersByPriceMode($volumePrice)),
            );
        }

        return $priceModesByPath;
    }

    /**
     * @param list<array<string, mixed>> $tiers
     *
     * @return array<string, array<string, int>>
     */
    protected function extractTierAmountNodes(int $volumePriceIndex, string $priceMode, array $tiers): array
    {
        $amountNodes = [];

        foreach ($tiers as $tierIndex => $tier) {
            foreach (static::AMOUNT_TYPES as $amountType) {
                $path = sprintf(static::PATH_VOLUME_PRICE_TIER_AMOUNTS, $volumePriceIndex, $priceMode, $tierIndex, $amountType);
                $amountNodes[$path] = $this->configurableProductBasisReader->getTierAmounts($tier, $amountType);
            }
        }

        return $amountNodes;
    }
}
