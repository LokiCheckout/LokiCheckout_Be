<?php
declare(strict_types=1);

namespace LokiCheckout\Be\Test\Integration\I18n;

use LokiCheckout\Be\Test\Integration\ObjectManagerTrait;
use Magento\Framework\App\Area;
use Magento\Framework\TranslateInterface;
use Magento\TestFramework\Fixture\AppArea;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[AppArea('frontend')]
class TranslationTest extends TestCase
{
    use ObjectManagerTrait;

    #[DataProvider('getTranslations')]
    public function testBelgianTranslation(string $locale, string $text, string $expectedTranslation): void
    {
        $translate = $this->create(TranslateInterface::class);
        $translate->setLocale($locale);
        $translate->loadData(Area::AREA_FRONTEND, true);

        $translations = $translate->getData();
        $this->assertArrayHasKey($text, $translations, 'No '.$locale.' translation for "'.$text.'"');
        $this->assertSame($expectedTranslation, $translations[$text]);
    }

    /**
     * @return array<int, array{string, string, string}>
     */
    public static function getTranslations(): array
    {
        return [
            ['nl_BE', 'Street Name', 'Straatnaam'],
            ['nl_BE', 'Housenumber', 'Huisnummer'],
            ['nl_BE', 'Addition', 'Bus'],
            ['fr_BE', 'Street Name', 'Rue'],
            ['fr_BE', 'Housenumber', 'Numéro'],
            ['fr_BE', 'Addition', 'Boîte'],
            ['de_BE', 'Street Name', 'Straße'],
            ['de_BE', 'Housenumber', 'Hausnummer'],
            ['de_BE', 'Addition', 'Zusatz'],
        ];
    }
}
