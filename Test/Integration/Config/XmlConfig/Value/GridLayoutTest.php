<?php
declare(strict_types=1);

namespace LokiCheckout\Be\Test\Integration\Config\XmlConfig\Value;

use LokiCheckout\Be\Test\Integration\ObjectManagerTrait;
use LokiCheckout\Core\Config\XmlConfig;
use PHPUnit\Framework\TestCase;

class GridLayoutTest extends TestCase
{
    use ObjectManagerTrait;

    public function testGetGridByCountryId(): void
    {
        $xmlConfig = $this->get(XmlConfig::class);
        $grid = $xmlConfig->getGridLayout('default_grid')->getGridByCountryId('BE');

        $this->assertSame('belgium', $grid->getName());
        $this->assertSame('default', $grid->getParent());
    }
}
