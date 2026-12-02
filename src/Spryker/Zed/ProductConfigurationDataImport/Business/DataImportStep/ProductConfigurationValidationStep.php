<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Spryker\Zed\ProductConfigurationDataImport\Business\DataImportStep;

use ArrayObject;
use Generated\Shared\Transfer\ProductConfigurationCollectionRequestTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Spryker\Zed\DataImport\Business\Exception\InvalidDataException;
use Spryker\Zed\DataImport\Business\Model\DataImportStep\DataImportStepInterface;
use Spryker\Zed\DataImport\Business\Model\DataSet\DataSetInterface;
use Spryker\Zed\ProductConfiguration\Business\ProductConfigurationFacadeInterface;
use Spryker\Zed\ProductConfigurationDataImport\Business\Model\DataSet\ProductConfigurationDataSet;
use Spryker\Zed\Translator\Business\TranslatorFacadeInterface;

class ProductConfigurationValidationStep implements DataImportStepInterface
{
    protected const string ERROR_MESSAGE_INVALID_CONFIGURATION = 'The product configuration of the product with SKU "%s" is invalid:%s%s';

    /**
     * @uses \Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface::validate()
     */
    protected const string PARAMETER_PATH = '%path%';

    protected const string FORMAT_PATH_AND_MESSAGE = '%s: %s';

    public function __construct(
        protected ProductConfigurationFacadeInterface $productConfigurationFacade,
        protected TranslatorFacadeInterface $translatorFacade
    ) {
    }

    /**
     * @throws \Spryker\Zed\DataImport\Business\Exception\InvalidDataException
     */
    public function execute(DataSetInterface $dataSet): void
    {
        $productConfigurationCollectionResponseTransfer = $this->productConfigurationFacade->validateProductConfigurationCollection(
            (new ProductConfigurationCollectionRequestTransfer())
                ->setIsValidatorRequired(false)
                ->addProductConfiguration(
                    (new ProductConfigurationTransfer())
                        ->setFkProduct($dataSet[ProductConfigurationDataSet::ID_PRODUCT_CONCRETE])
                        ->setSku($dataSet[ProductConfigurationDataSet::KEY_CONCRETE_SKU])
                        ->setConfiguratorKey($dataSet[ProductConfigurationDataSet::KEY_CONFIGURATION_KEY])
                        ->setDefaultConfiguration($dataSet[ProductConfigurationDataSet::KEY_DEFAULT_CONFIGURATION]),
                ),
        );

        if ($productConfigurationCollectionResponseTransfer->getErrors()->count() === 0) {
            return;
        }

        throw new InvalidDataException(sprintf(
            static::ERROR_MESSAGE_INVALID_CONFIGURATION,
            $dataSet[ProductConfigurationDataSet::KEY_CONCRETE_SKU],
            PHP_EOL,
            implode(PHP_EOL, $this->getErrorMessages($productConfigurationCollectionResponseTransfer->getErrors())),
        ));
    }

    /**
     * @param \ArrayObject<array-key, \Generated\Shared\Transfer\ErrorTransfer> $errorTransfers
     *
     * @return list<string>
     */
    protected function getErrorMessages(ArrayObject $errorTransfers): array
    {
        $errorMessages = [];

        foreach ($errorTransfers as $errorTransfer) {
            $parameters = $errorTransfer->getParameters();
            $errorMessage = $this->translatorFacade->trans($errorTransfer->getMessageOrFail(), $parameters);
            $path = (string)($parameters[static::PARAMETER_PATH] ?? '');

            $errorMessages[] = $path === '' ? $errorMessage : sprintf(static::FORMAT_PATH_AND_MESSAGE, $path, $errorMessage);
        }

        return $errorMessages;
    }
}
