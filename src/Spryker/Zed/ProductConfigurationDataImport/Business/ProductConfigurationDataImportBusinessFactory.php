<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\ProductConfigurationDataImport\Business;

use Spryker\Zed\DataImport\Business\DataImportBusinessFactory;
use Spryker\Zed\DataImport\Business\Model\DataImporterInterface;
use Spryker\Zed\DataImport\Business\Model\DataImportStep\DataImportStepInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationDataImport\Business\DataImportStep\ProductConfigurationValidationStep;
use Spryker\Zed\ProductConfigurationDataImport\Business\Model\ProductConfigurationWriterStep;
use Spryker\Zed\ProductConfigurationDataImport\Business\Model\Step\ProductConcreteSkuToIdProductConcreteStep;
use Spryker\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportDependencyProvider;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;

/**
 * @method \Spryker\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportConfig getConfig()
 * @method \Spryker\Zed\DataImport\Business\Model\DataSet\DataSetStepBrokerTransactionAware createTransactionAwareDataSetStepBroker($bulkSize = null)
 * @method \Spryker\Zed\DataImport\Business\Model\DataImporter getCsvDataImporterFromConfig(\Generated\Shared\Transfer\DataImporterConfigurationTransfer $dataImporterConfigurationTransfer)
 */
class ProductConfigurationDataImportBusinessFactory extends DataImportBusinessFactory
{
    public function createProductConfigurationDataImport(): DataImporterInterface
    {
        $dataImporter = $this->getCsvDataImporterFromConfig($this->getConfig()->getProductConfigurationDataImporterConfiguration());

        $dataSetStepBroker = $this->createTransactionAwareDataSetStepBroker();

        $dataSetStepBroker->addStep($this->createConcreteSkuToIdProductStep());
        $dataSetStepBroker->addStep($this->createProductConfigurationValidationStep());
        $dataSetStepBroker->addStep(new ProductConfigurationWriterStep());

        $dataImporter->addDataSetStepBroker($dataSetStepBroker);

        return $dataImporter;
    }

    public function createConcreteSkuToIdProductStep(): ProductConcreteSkuToIdProductConcreteStep
    {
        return new ProductConcreteSkuToIdProductConcreteStep();
    }

    public function createProductConfigurationValidationStep(): DataImportStepInterface
    {
        return new ProductConfigurationValidationStep(
            $this->getProductConfigurationFacade(),
            $this->getTranslatorFacade(),
        );
    }

    public function getProductConfigurationFacade(): ProductConfigurationFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationDataImportDependencyProvider::FACADE_PRODUCT_CONFIGURATION);
    }

    public function getTranslatorFacade(): TranslatorFacadeInterface
    {
        return $this->getProvidedDependency(ProductConfigurationDataImportDependencyProvider::FACADE_TRANSLATOR);
    }
}
