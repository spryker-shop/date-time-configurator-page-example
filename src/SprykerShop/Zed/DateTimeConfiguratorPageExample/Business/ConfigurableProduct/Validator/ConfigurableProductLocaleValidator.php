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
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductLocalizedTextResolverInterface;

class ConfigurableProductLocaleValidator implements ConfigurableProductBasisValidatorInterface
{
    protected const string GLOSSARY_KEY_TEXT_LOCALE_MISSING = 'date_time_configurator_page_example.configurable_product.validation.text_locale_missing';

    protected const string GLOSSARY_KEY_DUPLICATE_LABEL = 'date_time_configurator_page_example.configurable_product.validation.duplicate_label';

    protected const string PARAMETER_LOCALE = '%locale%';

    protected const string PARAMETER_LABEL = '%label%';

    protected const string PATH_CHILD = '%s.%s';

    protected const string PATH_PRODUCT_NAME = 'product.name';

    protected const string PATH_GROUP_LABEL = 'groups[%d].label';

    protected const string PATH_GROUP_TOOLTIP = 'groups[%d].tooltip';

    protected const string PATH_OPTION_LABEL = 'groups[%d].options[%d].label';

    protected const string PATH_RULE_MESSAGE = 'rules[%d].%s.message';

    /**
     * @var list<string>
     */
    protected const array RULE_SIDES = [
        ConfigurableProductBasisReader::RULE_SIDE_IF,
        ConfigurableProductBasisReader::RULE_SIDE_THEN,
    ];

    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductLocalizedTextResolverInterface $configurableProductLocalizedTextResolver,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    /**
     * @param array<string, mixed> $basis
     */
    public function validate(array $basis, ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
    {
        $errorCollectionTransfer = new ErrorCollectionTransfer();
        $defaultLocale = $this->configurableProductBasisReader->getDefaultLocale($basis);

        foreach ($this->getTextsByPath($basis) as $path => $textsByLocale) {
            if (isset($textsByLocale[$defaultLocale])) {
                continue;
            }

            $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                static::GLOSSARY_KEY_TEXT_LOCALE_MISSING,
                $path,
                [static::PARAMETER_LOCALE => $defaultLocale],
            ));
        }

        return $this->validateGroupLabelsAreUnique($basis, $defaultLocale, $errorCollectionTransfer);
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateGroupLabelsAreUnique(
        array $basis,
        string $defaultLocale,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        foreach ($this->configurableProductLocalizedTextResolver->getDisplayDataLocales($basis) as $localeName) {
            $errorCollectionTransfer = $this->validateGroupLabelsAreUniqueInLocale($basis, $localeName, $defaultLocale, $errorCollectionTransfer);
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     */
    protected function validateGroupLabelsAreUniqueInLocale(
        array $basis,
        string $localeName,
        string $defaultLocale,
        ErrorCollectionTransfer $errorCollectionTransfer
    ): ErrorCollectionTransfer {
        $groupLabels = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            $groupLabel = $this->configurableProductLocalizedTextResolver->findText(
                $this->configurableProductBasisReader->getGroupLabel($group),
                $localeName,
                $defaultLocale,
            );

            if ($groupLabel === null) {
                continue;
            }

            if (in_array($groupLabel, $groupLabels, true)) {
                $errorCollectionTransfer->addError($this->configurableProductErrorBuilder->createErrorTransfer(
                    static::GLOSSARY_KEY_DUPLICATE_LABEL,
                    sprintf(static::PATH_CHILD, sprintf(static::PATH_GROUP_LABEL, $groupIndex), $localeName),
                    [static::PARAMETER_LABEL => $groupLabel, static::PARAMETER_LOCALE => $localeName],
                ));
            }

            $groupLabels[] = $groupLabel;
        }

        return $errorCollectionTransfer;
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, array<string, string>>
     */
    protected function getTextsByPath(array $basis): array
    {
        $textsByPath = [static::PATH_PRODUCT_NAME => $this->configurableProductBasisReader->getProductName($basis)];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $groupIndex => $group) {
            $textsByPath[sprintf(static::PATH_GROUP_LABEL, $groupIndex)] = $this->configurableProductBasisReader->getGroupLabel($group);
            $textsByPath[sprintf(static::PATH_GROUP_TOOLTIP, $groupIndex)] = $this->configurableProductBasisReader->findGroupTooltip($group);

            foreach ($this->configurableProductBasisReader->getOptions($group) as $optionIndex => $option) {
                $textsByPath[sprintf(static::PATH_OPTION_LABEL, $groupIndex, $optionIndex)] = $this->configurableProductBasisReader->getOptionLabel($option);
            }
        }

        foreach ($this->configurableProductBasisReader->getRules($basis) as $ruleIndex => $rule) {
            foreach (static::RULE_SIDES as $ruleSide) {
                $textsByPath[sprintf(static::PATH_RULE_MESSAGE, $ruleIndex, $ruleSide)] = $this->configurableProductBasisReader->findRuleConditionMessage($rule, $ruleSide);
            }
        }

        return array_filter($textsByPath, fn (?array $textsByLocale): bool => $textsByLocale !== null);
    }
}
