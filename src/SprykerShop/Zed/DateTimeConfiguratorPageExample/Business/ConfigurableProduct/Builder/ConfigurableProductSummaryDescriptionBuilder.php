<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder;

use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisValueReaderInterface;

class ConfigurableProductSummaryDescriptionBuilder implements ConfigurableProductSummaryDescriptionBuilderInterface
{
    protected const string GLOSSARY_KEY_DESCRIPTION = 'date_time_configurator_page_example.configurable_product.summary.description';

    protected const string PARAMETER_GROUPS = '%groups%';

    protected const string PARAMETER_OPTIONS = '%options%';

    protected const string PARAMETER_RULES = '%rules%';

    protected const string PARAMETER_CURRENCIES = '%currencies%';

    public function __construct(protected ConfigurableProductBasisValueReaderInterface $configurableProductBasisValueReader)
    {
    }

    public function findDescription(ProductConfigurationTransfer $productConfigurationTransfer): ?MessageTransfer
    {
        $basis = json_decode((string)$productConfigurationTransfer->getDefaultConfiguration(), true);

        if (!is_array($basis)) {
            return null;
        }

        $groupsByGroupKey = $this->configurableProductBasisValueReader->getArraysByKey($basis[ConfigurableProductBasisReader::KEY_GROUPS] ?? null);
        $currencies = $this->configurableProductBasisValueReader->getStrings($basis[ConfigurableProductBasisReader::KEY_CURRENCIES] ?? null);

        return (new MessageTransfer())
            ->setValue(static::GLOSSARY_KEY_DESCRIPTION)
            ->setParameters([
                static::PARAMETER_GROUPS => count($groupsByGroupKey),
                static::PARAMETER_OPTIONS => $this->countOptions($groupsByGroupKey),
                static::PARAMETER_RULES => count($this->configurableProductBasisValueReader->getArraysWithId($basis[ConfigurableProductBasisReader::KEY_RULES] ?? null)),
                static::PARAMETER_CURRENCIES => implode(ConfigurableProductSummaryTemplateBuilder::LIST_SEPARATOR, $currencies),
            ]);
    }

    /**
     * @param array<string, array<mixed>> $groupsByGroupKey
     */
    protected function countOptions(array $groupsByGroupKey): int
    {
        return array_sum(array_map(
            fn (array $group): int => count($this->configurableProductBasisValueReader->getArraysByKey($group[ConfigurableProductBasisReader::KEY_OPTIONS] ?? null)),
            $groupsByGroupKey,
        ));
    }
}
