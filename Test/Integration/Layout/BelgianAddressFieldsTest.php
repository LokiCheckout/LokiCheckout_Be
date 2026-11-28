<?php
declare(strict_types=1);

namespace LokiCheckout\Be\Test\Integration\Layout;

use Loki\Components\Util\Controller\LayoutLoader;
use LokiCheckout\Be\Test\Integration\ObjectManagerTrait;
use LokiCheckout\Core\Config\Config;
use LokiCheckout\Core\ViewModel\CheckoutState;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\LayoutInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote;
use Magento\Quote\Test\Fixture\GuestCart as GuestCartFixture;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\Config as ConfigFixture;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use PHPUnit\Framework\TestCase;

#[DataFixture(GuestCartFixture::class, as: 'cart')]
#[AppArea('frontend')]
class BelgianAddressFieldsTest extends TestCase
{
    use ObjectManagerTrait;

    #[ConfigFixture('loki_checkout/general/theme', 'default', 'store', 'default')]
    public function testBelgianFieldsWithDefaultSkin(): void
    {
        $layout = $this->getLayout('BE', 'BE');
        foreach (['shipping', 'billing'] as $addressType) {
            $this->assertBelgianFields($layout, $addressType);
        }
    }

    #[ConfigFixture('loki_checkout/general/theme', 'onestep', 'store', 'default')]
    public function testBelgianFieldsWithOnestepSkin(): void
    {
        $layout = $this->getLayout('BE', 'BE');
        foreach (['shipping', 'billing'] as $addressType) {
            $this->assertBelgianFields($layout, $addressType);
        }
    }

    #[ConfigFixture('loki_checkout/general/theme', 'default', 'store', 'default')]
    public function testMixedCountriesWithBelgianBillingAddress(): void
    {
        $layout = $this->getLayout('DE', 'BE');
        $this->assertBelgianFields($layout, 'billing');
        $this->assertNotBelgianFields($layout, 'shipping');
        $this->assertGridNames($layout, 'billing', 'shipping');
    }

    #[ConfigFixture('loki_checkout/general/theme', 'default', 'store', 'default')]
    public function testMixedCountriesWithBelgianShippingAddress(): void
    {
        $layout = $this->getLayout('BE', 'DE');
        $this->assertBelgianFields($layout, 'shipping');
        $this->assertNotBelgianFields($layout, 'billing');
        $this->assertGridNames($layout, 'shipping', 'billing');
    }

    private function assertBelgianFields(LayoutInterface $layout, string $addressType): void
    {
        foreach ($this->getExpectedLabels() as $field => $expectedLabel) {
            $block = $this->getBlock($layout, $addressType, $field);
            $this->assertEquals($expectedLabel, (string)$block->getFieldLabel(), $block->getNameInLayout());
        }
    }

    private function assertNotBelgianFields(LayoutInterface $layout, string $addressType): void
    {
        foreach (['street1' => 'Housenumber', 'street2' => 'Addition'] as $field => $label) {
            $block = $this->getBlock($layout, $addressType, $field);
            $this->assertNotEquals($label, (string)$block->getFieldLabel(), $block->getNameInLayout());
        }
    }

    private function assertGridNames(LayoutInterface $layout, string $belgianAddressType, string $otherAddressType): void
    {
        $config = $this->get(Config::class);
        $belgianForm = $layout->getBlock('loki-checkout.'.$belgianAddressType.'.address.form');
        $otherForm = $layout->getBlock('loki-checkout.'.$otherAddressType.'.address.form');
        $this->assertInstanceOf(AbstractBlock::class, $belgianForm);
        $this->assertInstanceOf(AbstractBlock::class, $otherForm);
        $this->assertEquals('belgium', $config->getGrid($belgianForm)->getName());
        $this->assertNotEquals('belgium', $config->getGrid($otherForm)->getName());
    }

    /**
     * @return array<string, string>
     */
    private function getExpectedLabels(): array
    {
        return [
            'street0' => 'Street Name',
            'street1' => 'Housenumber',
            'street2' => 'Addition',
        ];
    }

    private function getBlock(LayoutInterface $layout, string $addressType, string $field): AbstractBlock
    {
        $blockName = 'loki-checkout.'.$addressType.'.address.'.$field;
        $block = $layout->getBlock($blockName);
        $this->assertInstanceOf(AbstractBlock::class, $block, $blockName);

        return $block;
    }

    private function getLayout(string $shippingCountryId, string $billingCountryId): LayoutInterface
    {
        $fixture = $this->get(DataFixtureStorageManager::class)->getStorage()->get('cart');
        $this->assertInstanceOf(DataObject::class, $fixture);

        $cart = $this->get(CartRepositoryInterface::class)->get((int)$fixture->getId());
        $this->assertInstanceOf(Quote::class, $cart);
        $cart->getShippingAddress()->setCountryId($shippingCountryId);
        $cart->getBillingAddress()->setCountryId($billingCountryId);

        $checkoutState = $this->get(CheckoutState::class);
        $checkoutState->setQuote($cart);
        $quoteId = $cart->getId();
        $this->assertIsNumeric($quoteId);
        $checkoutState->setQuoteId((int)$quoteId);
        $this->get(CheckoutSession::class)->replaceQuote($cart);

        return $this->get(LayoutLoader::class)->load(['checkout_index_index'], [], true);
    }
}
