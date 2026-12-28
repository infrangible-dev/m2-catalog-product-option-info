<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Test\Unit\Block\Product\View\Options\Info;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Block\Product\View\Options\Info\DefaultType\Value;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Framework\View\Element\Template\Context;
use PHPUnit\Framework\TestCase;

/**
 * Tests the content of an info box.
 */
class ValueTest extends TestCase
{
    /**
     * An info box is shown as soon as it has a text or an image.
     *
     * @return void
     */
    public function testHasInfo(): void
    {
        $this->assertFalse($this->createBlock([])->hasInfo());
        $this->assertFalse($this->createBlock(['headline' => '', 'image' => []])->hasInfo());
        $this->assertTrue($this->createBlock(['headline' => 'A'])->hasText());
        $this->assertTrue($this->createBlock(['description' => 'A'])->hasInfo());

        $block = $this->createBlock(['image' => [['url' => 'https://shop.example/a.png']]]);

        $this->assertTrue($block->hasInfo());
        $this->assertFalse($block->hasText());
    }

    /**
     * The address of the image cannot end the address in the style.
     *
     * @return void
     */
    public function testImageUrl(): void
    {
        $this->assertSame('', $this->createBlock(['image' => null])->getImageUrl());
        $this->assertSame(
            "https://shop.example/a%27%29%20b.png",
            $this->createBlock(['image' => [['url' => "https://shop.example/a') b.png"]]])->getImageUrl()
        );
    }

    /**
     * Creates the block for an option value.
     *
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     *
     * @return Value
     */
    private function createBlock(array $data): Value
    {
        $optionValue = $this->createStub(OptionValue::class);
        $optionValue->method('getData')->willReturnCallback(static fn(string $key): mixed => $data[$key] ?? null);

        return new Value($this->createStub(Context::class), new Variables(), ['option_value' => $optionValue]);
    }
}
