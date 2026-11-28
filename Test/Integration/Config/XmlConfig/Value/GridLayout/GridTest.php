<?php
declare(strict_types=1);

namespace LokiCheckout\Be\Test\Integration\Config\XmlConfig\Value\GridLayout;

use LokiCheckout\Be\Test\Integration\ObjectManagerTrait;
use LokiCheckout\Core\Config\XmlConfig;
use LokiCheckout\Core\Config\XmlConfig\Value\GridLayout\Grid;
use Magento\TestFramework\Fixture\Cache;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GridTest extends TestCase
{
    use ObjectManagerTrait;

    #[Cache('config', false)]
    #[DataProvider('getBlockColSpans')]
    public function testBlockColSpans(string $blockAlias, int $colSpan, int $mdColSpan): void
    {
        $block = $this->getGrid('belgium')->getBlock($blockAlias);
        $this->assertSame($colSpan, $block->getColSpan());
        $this->assertSame($mdColSpan, $block->getMdColSpan());
    }

    /**
     * @return array<int, array{string, int, int}>
     */
    public static function getBlockColSpans(): array
    {
        return [
            ['postcode', 12, 3],
            ['city', 12, 9],
            ['street0', 12, 6],
            ['street1', 12, 3],
            ['street2', 12, 3],
            ['street3', 12, 6],
            ['region', 12, 6],
            ['country_id', 12, 12],
        ];
    }

    #[Cache('config', false)]
    #[DataProvider('getInheritedBlockAliases')]
    public function testSortOrderIsInheritedFromDefaultGrid(string $blockAlias): void
    {
        $belgianBlock = $this->getGrid('belgium')->getBlock($blockAlias);
        $defaultBlock = $this->getGrid('default')->getBlock($blockAlias);

        $this->assertSame($defaultBlock->getSortOrder(), $belgianBlock->getSortOrder());
    }

    /**
     * @return array<int, array{string}>
     */
    public static function getInheritedBlockAliases(): array
    {
        return [
            ['postcode'],
            ['city'],
            ['street0'],
            ['street1'],
            ['street2'],
            ['country_id'],
            ['telephone'],
        ];
    }

    private function getGrid(string $gridName): Grid
    {
        $gridLayout = $this->get(XmlConfig::class)->getGridLayout('default_grid');
        $this->assertContains($gridName, $gridLayout->getGridNames());

        return $gridLayout->getGridByName($gridName);
    }
}
