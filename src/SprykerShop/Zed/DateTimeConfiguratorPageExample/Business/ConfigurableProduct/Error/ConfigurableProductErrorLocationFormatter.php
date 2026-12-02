<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReader;

class ConfigurableProductErrorLocationFormatter implements ConfigurableProductErrorLocationFormatterInterface
{
    protected const string PARAMETER_NUMBER = '%number%';

    protected const string PARAMETER_PATTERN = '%%%s%%';

    protected const string PATTERN_PATH_SEGMENT = '/\[(\d+)\]|([^.\[\]]+)/';

    protected const string LIST_PATH_INDEX = '#';

    protected const string LIST_PATH_WILDCARD_START = '{';

    protected const string LIST_PATH_WILDCARD_CHARACTERS = '{}';

    /**
     * @var non-empty-string
     */
    protected const string PROPERTY_SEPARATOR = '.';

    protected const string LOCATION_SEPARATOR = ', ';

    /**
     * @var array<string, string>
     */
    protected const array LIST_ITEM_NUMBER_GLOSSARY_KEYS = [
        'groups' => 'date_time_configurator_page_example.configurable_product.location.group_number',
        'groups.#.options' => 'date_time_configurator_page_example.configurable_product.location.option_number',
        'groups.#.options.#.availableQuantity' => 'date_time_configurator_page_example.configurable_product.location.available_quantity_number',
        'rules' => 'date_time_configurator_page_example.configurable_product.location.rule_number',
        'rules.#.if.options' => 'date_time_configurator_page_example.configurable_product.location.option_number',
        'rules.#.then.options' => 'date_time_configurator_page_example.configurable_product.location.option_number',
        'volumePrices' => 'date_time_configurator_page_example.configurable_product.location.volume_price_number',
        'volumePrices.#.prices.{price_mode}' => 'date_time_configurator_page_example.configurable_product.location.tier_number',
        'currencies' => 'date_time_configurator_page_example.configurable_product.location.currency_number',
    ];

    /**
     * @var array<string, array<string, string>>
     */
    protected const array LIST_ITEM_IDENTIFIER_GLOSSARY_KEYS = [
        'groups' => [ConfigurableProductBasisReader::KEY_KEY => 'date_time_configurator_page_example.configurable_product.location.group'],
        'groups.#.options' => [ConfigurableProductBasisReader::KEY_KEY => 'date_time_configurator_page_example.configurable_product.location.option'],
        'rules' => [ConfigurableProductBasisReader::KEY_ID => 'date_time_configurator_page_example.configurable_product.location.rule'],
    ];

    public function __construct(protected TranslatorFacadeInterface $translatorFacade)
    {
    }

    /**
     * @param array<mixed> $basis
     */
    public function formatErrorLocations(ErrorCollectionTransfer $errorCollectionTransfer, array $basis): ErrorCollectionTransfer
    {
        foreach ($errorCollectionTransfer->getErrors() as $errorTransfer) {
            $this->formatErrorLocation($errorTransfer, $basis);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<mixed> $basis
     */
    protected function formatErrorLocation(ErrorTransfer $errorTransfer, array $basis): ErrorTransfer
    {
        $parameters = $errorTransfer->getParameters();
        $path = (string)($parameters[ConfigurableProductErrorBuilder::PARAMETER_PATH] ?? '');

        if ($path === '') {
            return $errorTransfer;
        }

        $parameters[ConfigurableProductErrorBuilder::PARAMETER_PATH] = $this->formatLocation($path, $basis);

        return $errorTransfer->setParameters($parameters);
    }

    /**
     * @param array<mixed> $basis
     */
    protected function formatLocation(string $path, array $basis): string
    {
        preg_match_all(static::PATTERN_PATH_SEGMENT, $path, $segmentMatches, PREG_SET_ORDER);

        $fragments = [];
        $listPath = [];
        $properties = [];
        $node = $basis;

        foreach ($segmentMatches as $segmentMatch) {
            $property = $segmentMatch[2] ?? '';

            if ($property !== '') {
                $properties[] = $property;
                $node = is_array($node) ? ($node[$property] ?? null) : null;

                continue;
            }

            $index = (int)$segmentMatch[1];
            $listPath = [...$listPath, ...$properties];
            $listItemLocation = $this->findListItemLocation($listPath, $node, $index);

            if ($listItemLocation === null) {
                return $path;
            }

            $fragments[] = $listItemLocation;
            $listPath[] = static::LIST_PATH_INDEX;
            $properties = [];
            $node = is_array($node) ? ($node[$index] ?? null) : null;
        }

        if ($properties !== []) {
            $fragments[] = implode(static::PROPERTY_SEPARATOR, $properties);
        }

        return $fragments === [] ? $path : implode(static::LOCATION_SEPARATOR, $fragments);
    }

    /**
     * @param list<string> $listPath
     */
    protected function findListItemLocation(array $listPath, mixed $list, int $index): ?string
    {
        foreach (static::LIST_ITEM_NUMBER_GLOSSARY_KEYS as $listPathPattern => $numberGlossaryKey) {
            $listPathParameters = $this->findListPathParameters($listPathPattern, $listPath);

            if ($listPathParameters === null) {
                continue;
            }

            return $this->findIdentifiedListItem($listPathPattern, $list, $index)
                ?? $this->translatorFacade->trans($numberGlossaryKey, [...$listPathParameters, static::PARAMETER_NUMBER => (string)($index + 1)]);
        }

        return null;
    }

    /**
     * @param list<string> $listPath
     *
     * @return array<string, string>|null
     */
    protected function findListPathParameters(string $listPathPattern, array $listPath): ?array
    {
        $patternSegments = explode(static::PROPERTY_SEPARATOR, $listPathPattern);

        if (count($patternSegments) !== count($listPath)) {
            return null;
        }

        $listPathParameters = [];
        foreach ($patternSegments as $position => $patternSegment) {
            if (str_starts_with($patternSegment, static::LIST_PATH_WILDCARD_START)) {
                $listPathParameters[sprintf(static::PARAMETER_PATTERN, trim($patternSegment, static::LIST_PATH_WILDCARD_CHARACTERS))] = $listPath[$position];

                continue;
            }

            if ($patternSegment !== $listPath[$position]) {
                return null;
            }
        }

        return $listPathParameters;
    }

    protected function findIdentifiedListItem(string $listPathPattern, mixed $list, int $index): ?string
    {
        foreach (static::LIST_ITEM_IDENTIFIER_GLOSSARY_KEYS[$listPathPattern] ?? [] as $identifierProperty => $identifierGlossaryKey) {
            $identifier = $this->findUniqueIdentifier($list, $index, $identifierProperty);

            if ($identifier === null) {
                continue;
            }

            return $this->translatorFacade->trans($identifierGlossaryKey, [sprintf(static::PARAMETER_PATTERN, $identifierProperty) => $identifier]);
        }

        return null;
    }

    protected function findUniqueIdentifier(mixed $list, int $index, string $identifierProperty): ?string
    {
        if (!is_array($list) || !is_array($list[$index] ?? null)) {
            return null;
        }

        $identifier = $list[$index][$identifierProperty] ?? null;

        if (!is_string($identifier) || $identifier === '') {
            return null;
        }

        $identifiers = array_column(array_filter($list, is_array(...)), $identifierProperty);

        return count(array_keys($identifiers, $identifier, true)) === 1 ? $identifier : null;
    }
}
