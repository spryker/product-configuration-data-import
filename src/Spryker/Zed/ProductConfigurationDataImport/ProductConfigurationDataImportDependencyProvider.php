<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\ProductConfigurationDataImport;

use Spryker\Zed\DataImport\DataImportDependencyProvider;
use Spryker\Zed\Kernel\Container;

/**
 * @method \Spryker\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportConfig getConfig()
 */
class ProductConfigurationDataImportDependencyProvider extends DataImportDependencyProvider
{
    public const string FACADE_PRODUCT_CONFIGURATION = 'FACADE_PRODUCT_CONFIGURATION';

    public const string FACADE_TRANSLATOR = 'FACADE_TRANSLATOR';

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addProductConfigurationFacade($container);
        $container = $this->addTranslatorFacade($container);

        return $container;
    }

    protected function addProductConfigurationFacade(Container $container): Container
    {
        $container->set(static::FACADE_PRODUCT_CONFIGURATION, function (Container $container) {
            return $container->getLocator()->productConfiguration()->facade();
        });

        return $container;
    }

    protected function addTranslatorFacade(Container $container): Container
    {
        $container->set(static::FACADE_TRANSLATOR, function (Container $container) {
            return $container->getLocator()->translator()->facade();
        });

        return $container;
    }
}
