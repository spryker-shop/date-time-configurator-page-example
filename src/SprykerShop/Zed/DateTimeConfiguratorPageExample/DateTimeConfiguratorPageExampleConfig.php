<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerShop\Zed\DateTimeConfiguratorPageExample;

use Spryker\Zed\Kernel\AbstractBundleConfig;

class DateTimeConfiguratorPageExampleConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    protected const FRONTEND_TARGET_PATH = '/public/Configurator/dist';

    /**
     * @var string
     */
    protected const FRONTEND_ORIGIN_PATH = '../../Configurator/DateTimeConfiguratorPageExample/Theme/ConfiguratorApplication/dist';

    protected const string CONFIGURABLE_PRODUCT_RESOURCES_PATH = '../../../../resources/configurable-product';

    protected const string CONFIGURABLE_PRODUCT_SCHEMA_FILE_NAME = 'basis-v1.schema.json';

    protected const string CONFIGURABLE_PRODUCT_TEMPLATE_FILE_NAME = 'seawater-desalination-skid.basis.json';

    /**
     * Specification:
     * - Returns the path of the JSON Schema that every basis configuration of a configurable product has to match.
     *
     * @api
     */
    public function getConfigurableProductSchemaFilePath(): string
    {
        return sprintf('%s/%s/%s', __DIR__, static::CONFIGURABLE_PRODUCT_RESOURCES_PATH, static::CONFIGURABLE_PRODUCT_SCHEMA_FILE_NAME);
    }

    /**
     * Specification:
     * - Returns the path of the basis configuration the Back Office offers as template for configurable products.
     *
     * @api
     */
    public function getConfigurableProductTemplateFilePath(): string
    {
        return sprintf('%s/%s/%s', __DIR__, static::CONFIGURABLE_PRODUCT_RESOURCES_PATH, static::CONFIGURABLE_PRODUCT_TEMPLATE_FILE_NAME);
    }

    /**
     * Path to the built configurator frontend directory.
     *
     * @api
     */
    public function getFrontendOriginPath(): string
    {
        return sprintf('%s/%s', __DIR__, static::FRONTEND_ORIGIN_PATH);
    }

    /**
     * Path to the configurator frontend web root directory.
     *
     * @api
     */
    public function getFrontendTargetPath(): string
    {
        return sprintf('%s/%s', APPLICATION_ROOT_DIR, static::FRONTEND_TARGET_PATH);
    }
}
