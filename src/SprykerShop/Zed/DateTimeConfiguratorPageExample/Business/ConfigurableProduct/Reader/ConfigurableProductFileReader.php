<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader;

use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Exception\ConfigurableProductFileNotReadableException;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\DateTimeConfiguratorPageExampleConfig;

class ConfigurableProductFileReader implements ConfigurableProductFileReaderInterface
{
    protected const string EXCEPTION_MESSAGE_FILE_NOT_READABLE = 'The configurable product file "%s" cannot be read.';

    public function __construct(protected DateTimeConfiguratorPageExampleConfig $dateTimeConfiguratorPageExampleConfig)
    {
    }

    /**
     * @throws \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Exception\ConfigurableProductFileNotReadableException
     */
    public function readSchema(): object
    {
        $schemaFilePath = $this->dateTimeConfiguratorPageExampleConfig->getConfigurableProductSchemaFilePath();
        $schema = json_decode($this->readFile($schemaFilePath), false, 512, JSON_THROW_ON_ERROR);

        if (!is_object($schema)) {
            throw new ConfigurableProductFileNotReadableException(sprintf(static::EXCEPTION_MESSAGE_FILE_NOT_READABLE, $schemaFilePath));
        }

        return $schema;
    }

    /**
     * @throws \SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\Exception\ConfigurableProductFileNotReadableException
     */
    protected function readFile(string $filePath): string
    {
        $content = is_readable($filePath) ? file_get_contents($filePath) : false;

        if ($content === false) {
            throw new ConfigurableProductFileNotReadableException(sprintf(static::EXCEPTION_MESSAGE_FILE_NOT_READABLE, $filePath));
        }

        return $content;
    }
}
