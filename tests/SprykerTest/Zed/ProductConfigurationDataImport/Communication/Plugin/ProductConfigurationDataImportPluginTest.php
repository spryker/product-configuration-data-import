<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\ProductConfigurationDataImport\Communication\Plugin;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\DataImporterConfigurationTransfer;
use Generated\Shared\Transfer\DataImporterReaderConfigurationTransfer;
use Generated\Shared\Transfer\ProductConcreteTransfer;
use Spryker\Zed\DataImport\Business\Exception\DataImportException;
use Spryker\Zed\ProductConfigurationDataImport\Communication\Plugin\ProductConfigurationDataImportPlugin;
use Spryker\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportConfig;
use SprykerTest\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportBusinessTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group ProductConfigurationDataImport
 * @group Communication
 * @group Plugin
 * @group ProductConfigurationDataImportPluginTest
 * Add your own group annotations below this line
 */
class ProductConfigurationDataImportPluginTest extends Unit
{
    protected const string PRODUCT_CONFIGURATION_TEST_SKU = 'product_configuration_test_sku';

    protected const string FILE_NAME = 'import/product_configuration.csv';

    protected const string FILE_NAME_PRODUCT_NOT_EXISTS = 'import/product_configuration_product_not_exists.csv';

    protected const string FILE_NAME_VALID_CONFIGURATION = 'import/product_configuration_valid_configuration.csv';

    protected const string FILE_NAME_INVALID_CONFIGURATION = 'import/product_configuration_invalid_configuration.csv';

    protected const string ERROR_MESSAGE_INVALID_CONFIGURATION = 'The product configuration of the product with SKU "%s" is invalid:%sgroups[0].default: The option ss316 does not exist.';

    protected ProductConfigurationDataImportBusinessTester $tester;

    public function testImportImportsData(): void
    {
        // Arrange
        $this->haveProductWithProductConfigurationCleanup();

        // Act
        (new ProductConfigurationDataImportPlugin())->import($this->createDataImporterConfiguration(static::FILE_NAME));

        // Assert
        $this->assertGreaterThan(0, $this->tester->getProductConfigurationQuery()->count(), 'Expected at least one entry in the database table but database table is empty.');
    }

    public function testImportThrowsExceptionWhenProductNotFound(): void
    {
        // Arrange
        $dataImporterConfigurationTransfer = $this->createDataImporterConfiguration(static::FILE_NAME_PRODUCT_NOT_EXISTS)->setThrowException(true);

        // Expect
        $this->expectException(DataImportException::class);
        $this->expectExceptionMessage('Could not find product concrete by sku');

        // Act
        (new ProductConfigurationDataImportPlugin())->import($dataImporterConfigurationTransfer);
    }

    public function testImportImportsADefaultConfigurationThatPassesTheValidatorOfItsConfigurator(): void
    {
        // Arrange
        $this->tester->haveConfiguratorValidatorPlugin();
        $productConcreteTransfer = $this->haveProductWithProductConfigurationCleanup();

        // Act
        $dataImporterReportTransfer = (new ProductConfigurationDataImportPlugin())->import(
            $this->createDataImporterConfiguration(static::FILE_NAME_VALID_CONFIGURATION),
        );

        // Assert
        $this->assertTrue($dataImporterReportTransfer->getIsSuccess());
        $this->assertSame(1, $this->tester->getProductConfigurationQuery()->filterByFkProduct($productConcreteTransfer->getIdProductConcrete())->count());
    }

    public function testImportImportsARowOfAConfiguratorWithoutValidatorWhileOtherConfiguratorsAreValidated(): void
    {
        // Arrange
        $this->tester->haveConfiguratorValidatorPlugin();
        $productConcreteTransfer = $this->haveProductWithProductConfigurationCleanup();

        // Act
        $dataImporterReportTransfer = (new ProductConfigurationDataImportPlugin())->import($this->createDataImporterConfiguration(static::FILE_NAME));

        // Assert
        $this->assertTrue($dataImporterReportTransfer->getIsSuccess());
        $this->assertSame(1, $this->tester->getProductConfigurationQuery()->filterByFkProduct($productConcreteTransfer->getIdProductConcrete())->count());
    }

    public function testImportReportsEveryErrorOfTheValidatorWithTheSkuAndImportsNothing(): void
    {
        // Arrange
        $this->tester->haveConfiguratorValidatorPlugin();
        $this->tester->haveTranslatorWithTestTranslationFile();
        $productConcreteTransfer = $this->haveProductWithProductConfigurationCleanup();

        // Act
        $dataImporterReportTransfer = (new ProductConfigurationDataImportPlugin())->import(
            $this->createDataImporterConfiguration(static::FILE_NAME_INVALID_CONFIGURATION),
        );

        // Assert
        $this->assertFalse($dataImporterReportTransfer->getIsSuccess());
        $this->assertStringContainsString(
            sprintf(static::ERROR_MESSAGE_INVALID_CONFIGURATION, static::PRODUCT_CONFIGURATION_TEST_SKU, PHP_EOL),
            $dataImporterReportTransfer->getMessages()->offsetGet(0)->getMessage(),
        );
        $this->assertSame(0, $this->tester->getProductConfigurationQuery()->filterByFkProduct($productConcreteTransfer->getIdProductConcrete())->count());
    }

    public function testGetImportTypeReturnsTypeOfImporter(): void
    {
        // Arrange
        $productConfigurationDataImportPlugin = new ProductConfigurationDataImportPlugin();

        // Act
        $importType = $productConfigurationDataImportPlugin->getImportType();

        // Assert
        $this->assertSame(ProductConfigurationDataImportConfig::IMPORT_TYPE_PRODUCT_CONFIGURATION, $importType);
    }

    protected function haveProductWithProductConfigurationCleanup(): ProductConcreteTransfer
    {
        $productConcreteTransfer = $this->tester->haveProduct([ProductConcreteTransfer::SKU => static::PRODUCT_CONFIGURATION_TEST_SKU]);
        $this->tester->addProductConfigurationCleanupForProductConcrete($productConcreteTransfer->getIdProductConcreteOrFail());

        return $productConcreteTransfer;
    }

    protected function createDataImporterConfiguration(string $fileName): DataImporterConfigurationTransfer
    {
        return (new DataImporterConfigurationTransfer())->setReaderConfiguration(
            (new DataImporterReaderConfigurationTransfer())->setFileName(codecept_data_dir() . $fileName),
        );
    }
}
