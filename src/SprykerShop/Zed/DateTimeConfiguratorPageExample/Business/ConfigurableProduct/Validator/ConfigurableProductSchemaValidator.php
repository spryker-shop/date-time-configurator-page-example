<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Validator;

use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use JsonSchema\ConstraintError;
use JsonSchema\Constraints\Constraint;
use JsonSchema\Validator;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Error\ConfigurableProductErrorBuilderInterface;
use SprykerShop\Zed\DateTimeConfiguratorPageExample\Business\ConfigurableProduct\Reader\ConfigurableProductFileReaderInterface;

class ConfigurableProductSchemaValidator implements ConfigurableProductSchemaValidatorInterface
{
    protected const string GLOSSARY_KEY_SCHEMA_INVALID = 'date_time_configurator_page_example.configurable_product.validation.schema.invalid';

    protected const string GLOSSARY_KEY_SCHEMA_NOT_EMPTY = 'date_time_configurator_page_example.configurable_product.validation.schema.not_empty';

    /**
     * @var array<string, string>
     */
    protected const array GLOSSARY_KEYS_BY_CONSTRAINT_NAME = [
        ConstraintError::REQUIRED => 'date_time_configurator_page_example.configurable_product.validation.schema.required',
        ConstraintError::ADDITIONAL_PROPERTIES => 'date_time_configurator_page_example.configurable_product.validation.schema.additional_property',
        ConstraintError::TYPE => 'date_time_configurator_page_example.configurable_product.validation.schema.type',
        ConstraintError::CONSTANT => 'date_time_configurator_page_example.configurable_product.validation.schema.const',
        ConstraintError::ENUM => 'date_time_configurator_page_example.configurable_product.validation.schema.enum',
        ConstraintError::MINIMUM => 'date_time_configurator_page_example.configurable_product.validation.schema.minimum',
        ConstraintError::LENGTH_MAX => 'date_time_configurator_page_example.configurable_product.validation.schema.max_length',
        ConstraintError::MAX_ITEMS => 'date_time_configurator_page_example.configurable_product.validation.schema.max_items',
        ConstraintError::PROPERTIES_MAX => 'date_time_configurator_page_example.configurable_product.validation.schema.max_properties',
        ConstraintError::UNIQUE_ITEMS => 'date_time_configurator_page_example.configurable_product.validation.schema.unique_items',
        ConstraintError::PATTERN => 'date_time_configurator_page_example.configurable_product.validation.schema.pattern',
        ConstraintError::PROPERTY_NAMES => 'date_time_configurator_page_example.configurable_product.validation.schema.property_name',
        ConstraintError::LENGTH_MIN => self::GLOSSARY_KEY_SCHEMA_NOT_EMPTY,
        ConstraintError::MIN_ITEMS => self::GLOSSARY_KEY_SCHEMA_NOT_EMPTY,
        ConstraintError::PROPERTIES_MIN => self::GLOSSARY_KEY_SCHEMA_NOT_EMPTY,
    ];

    protected const string ERROR_KEY_PROPERTY = 'property';

    protected const string ERROR_KEY_CONSTRAINT = 'constraint';

    protected const string ERROR_KEY_CONSTRAINT_NAME = 'name';

    protected const string ERROR_KEY_CONSTRAINT_PARAMETERS = 'params';

    protected const string PARAMETER_PATTERN = '%%%s%%';

    public function __construct(
        protected ConfigurableProductFileReaderInterface $configurableProductFileReader,
        protected ConfigurableProductErrorBuilderInterface $configurableProductErrorBuilder
    ) {
    }

    public function validate(mixed $decodedBasis): ErrorCollectionTransfer
    {
        $validator = $this->createValidator();
        $validator->validate(
            $decodedBasis,
            $this->configurableProductFileReader->readSchema(),
            $this->getCheckMode(),
        );

        $errorCollectionTransfer = new ErrorCollectionTransfer();
        foreach ($validator->getErrors() as $schemaError) {
            $errorCollectionTransfer->addError($this->createErrorTransfer($schemaError));
        }

        return $errorCollectionTransfer;
    }

    protected function createValidator(): Validator
    {
        return new Validator();
    }

    /**
     * @return int<0, 1023>
     */
    protected function getCheckMode(): int
    {
        return Constraint::CHECK_MODE_NORMAL | Constraint::CHECK_MODE_STRICT;
    }

    /**
     * @param array<string, mixed> $schemaError
     */
    protected function createErrorTransfer(array $schemaError): ErrorTransfer
    {
        $constraintName = (string)($schemaError[static::ERROR_KEY_CONSTRAINT][static::ERROR_KEY_CONSTRAINT_NAME] ?? '');

        return $this->configurableProductErrorBuilder->createErrorTransfer(
            static::GLOSSARY_KEYS_BY_CONSTRAINT_NAME[$constraintName] ?? static::GLOSSARY_KEY_SCHEMA_INVALID,
            (string)($schemaError[static::ERROR_KEY_PROPERTY] ?? ''),
            $this->createParameters($schemaError[static::ERROR_KEY_CONSTRAINT][static::ERROR_KEY_CONSTRAINT_PARAMETERS] ?? []),
        );
    }

    /**
     * @param array<string, mixed> $constraintParameters
     *
     * @return array<string, string>
     */
    protected function createParameters(array $constraintParameters): array
    {
        $parameters = [];
        foreach ($constraintParameters as $parameterName => $parameterValue) {
            $parameters[sprintf(static::PARAMETER_PATTERN, $parameterName)] = $this->formatParameterValue($parameterValue);
        }

        return $parameters;
    }

    protected function formatParameterValue(mixed $parameterValue): string
    {
        if (is_array($parameterValue) && array_is_list($parameterValue)) {
            return implode(', ', array_map(fn (mixed $item): string => $this->encodeValue($item), $parameterValue));
        }

        if (is_string($parameterValue) || is_int($parameterValue) || is_float($parameterValue)) {
            return (string)$parameterValue;
        }

        return $this->encodeValue($parameterValue);
    }

    protected function encodeValue(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
