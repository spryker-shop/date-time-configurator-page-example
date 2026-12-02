<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Builder;

use Generated\Shared\Transfer\ProductConfigurationTransfer;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductBasisReaderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Resolver\ConfigurableProductLocalizedTextResolverInterface;

class ConfigurableProductDefaultDisplayDataBuilder implements ConfigurableProductDefaultDisplayDataBuilderInterface
{
    public function __construct(
        protected ConfigurableProductBasisReaderInterface $configurableProductBasisReader,
        protected ConfigurableProductLocalizedTextResolverInterface $configurableProductLocalizedTextResolver
    ) {
    }

    public function buildDefaultDisplayData(ProductConfigurationTransfer $productConfigurationTransfer): string
    {
        /** @var array<string, mixed> $basis */
        $basis = json_decode((string)$productConfigurationTransfer->getDefaultConfiguration(), true, 512, JSON_THROW_ON_ERROR);
        $defaultLocale = $this->configurableProductBasisReader->getDefaultLocale($basis);

        $defaultDisplayData = [];
        foreach ($this->configurableProductLocalizedTextResolver->getDisplayDataLocales($basis) as $localeName) {
            $defaultDisplayData[$localeName] = $this->buildLocalizedDefaultDisplayData($basis, $localeName, $defaultLocale);
        }

        return json_encode($defaultDisplayData, JSON_FORCE_OBJECT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, mixed> $basis
     *
     * @return array<string, string>
     */
    protected function buildLocalizedDefaultDisplayData(array $basis, string $localeName, string $defaultLocale): array
    {
        $localizedDefaultDisplayData = [];

        foreach ($this->configurableProductBasisReader->getGroups($basis) as $group) {
            $defaultOption = $this->findDefaultOption($group);

            if ($defaultOption === null) {
                continue;
            }

            $groupLabel = $this->configurableProductLocalizedTextResolver->findText($this->configurableProductBasisReader->getGroupLabel($group), $localeName, $defaultLocale)
                ?? $this->configurableProductBasisReader->getGroupKey($group);
            $localizedDefaultDisplayData[$groupLabel] = $this->configurableProductLocalizedTextResolver->findText($this->configurableProductBasisReader->getOptionLabel($defaultOption), $localeName, $defaultLocale)
                ?? $this->configurableProductBasisReader->getOptionKey($defaultOption);
        }

        return $localizedDefaultDisplayData;
    }

    /**
     * @param array<string, mixed> $group
     *
     * @return array<string, mixed>|null
     */
    protected function findDefaultOption(array $group): ?array
    {
        $defaultOptionKey = $this->configurableProductBasisReader->findGroupDefault($group);

        foreach ($this->configurableProductBasisReader->getOptions($group) as $option) {
            if ($this->configurableProductBasisReader->getOptionKey($option) === $defaultOptionKey) {
                return $option;
            }
        }

        return null;
    }
}
