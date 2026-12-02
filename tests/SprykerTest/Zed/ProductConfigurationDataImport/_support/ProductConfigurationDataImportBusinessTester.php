<?php

/**
 * MIT License
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace SprykerTest\Zed\ProductConfigurationDataImport;

use Codeception\Actor;
use Generated\Shared\Transfer\ErrorCollectionTransfer;
use Generated\Shared\Transfer\ErrorTransfer;
use Generated\Shared\Transfer\ProductConfigurationTransfer;
use Orm\Zed\ProductConfiguration\Persistence\SpyProductConfigurationQuery;
use Spryker\Shared\Translator\TranslatorConstants;
use Spryker\Zed\Locale\LocaleDependencyProvider;
use Spryker\Zed\ProductConfiguration\ProductConfigurationDependencyProvider;
use Spryker\Zed\ProductConfigurationDataImport\ProductConfigurationDataImportDependencyProvider;
use Spryker\Zed\ProductConfigurationExtension\Dependency\Plugin\ProductConfigurationValidatorStrategyPluginInterface;

/**
 * Inherited Methods
 *
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method \Codeception\Lib\Friend haveFriend($name, $actorClass = NULL)
 * @method \Spryker\Zed\ProductConfigurationDataImport\Business\ProductConfigurationDataImportFacadeInterface getFacade()
 *
 * @SuppressWarnings(PHPMD)
 */
class ProductConfigurationDataImportBusinessTester extends Actor
{
    use _generated\ProductConfigurationDataImportBusinessTesterActions;

    public const string CONFIGURATOR_KEY = 'TEST_CONFIGURATOR';

    public const string INVALID_DEFAULT_CONFIGURATION = 'invalid';

    public const string ERROR_MESSAGE = 'test_configurator.validation.option_not_found';

    public const string ERROR_PATH = 'groups[0].default';

    public const string ERROR_OPTION = 'ss316';

    protected const string LOCALE_NAME = 'en_US';

    protected const string TRANSLATION_FILE_PATH_PATTERN = 'translation/[a-z][a-z]_[A-Z][A-Z].csv';

    protected const string TRANSLATOR_CACHE_DIRECTORY = 'product-configuration-data-import-translator';

    public function haveConfiguratorValidatorPlugin(): void
    {
        $this->setDependency(ProductConfigurationDependencyProvider::PLUGINS_PRODUCT_CONFIGURATION_VALIDATOR_STRATEGY, [
            new class implements ProductConfigurationValidatorStrategyPluginInterface {
                public function isApplicable(ProductConfigurationTransfer $productConfigurationTransfer): bool
                {
                    return $productConfigurationTransfer->getConfiguratorKey() === ProductConfigurationDataImportBusinessTester::CONFIGURATOR_KEY;
                }

                public function validate(ProductConfigurationTransfer $productConfigurationTransfer): ErrorCollectionTransfer
                {
                    $errorCollectionTransfer = new ErrorCollectionTransfer();

                    if ($productConfigurationTransfer->getDefaultConfiguration() !== ProductConfigurationDataImportBusinessTester::INVALID_DEFAULT_CONFIGURATION) {
                        return $errorCollectionTransfer;
                    }

                    return $errorCollectionTransfer->addError(
                        (new ErrorTransfer())
                            ->setMessage(ProductConfigurationDataImportBusinessTester::ERROR_MESSAGE)
                            ->setParameters([
                                '%path%' => ProductConfigurationDataImportBusinessTester::ERROR_PATH,
                                '%option%' => ProductConfigurationDataImportBusinessTester::ERROR_OPTION,
                            ]),
                    );
                }
            },
        ]);
    }

    public function haveTranslatorWithTestTranslationFile(): void
    {
        $this->setDependency(LocaleDependencyProvider::LOCALE_CURRENT, static::LOCALE_NAME);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_FILE_PATH_PATTERNS, [codecept_data_dir() . static::TRANSLATION_FILE_PATH_PATTERN]);
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_CACHE_DIRECTORY, sprintf('%s/%s', sys_get_temp_dir(), static::TRANSLATOR_CACHE_DIRECTORY));
        $this->setConfig(TranslatorConstants::TRANSLATION_ZED_DEBUG_ENABLED, true);

        $translatorFacade = $this->getLocator()->translator()->facade();
        $translatorFacade->setLocale(static::LOCALE_NAME);

        $this->setDependency(ProductConfigurationDataImportDependencyProvider::FACADE_TRANSLATOR, $translatorFacade);
    }

    public function getProductConfigurationQuery(): SpyProductConfigurationQuery
    {
        return SpyProductConfigurationQuery::create();
    }
}
