<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Infrangible\CatalogProductOptionInfo\Observer\ModelSaveAfter;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests which info boxes are saved.
 */
class ModelSaveAfterTest extends TestCase
{
    /**
     * The info box of an option is saved for its store view.
     *
     * @return void
     */
    public function testOption(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');
        $option->method('getData')->willReturn('2');

        $info = $this->createMock(Info::class);
        $info->expects($this->once())->method('saveOption')->with($option, 5, 2);
        $info->expects($this->never())->method('saveValue');

        $this->save($option, $info);
    }

    /**
     * The info box of a value without a store view belongs to all of them.
     *
     * @return void
     */
    public function testValue(): void
    {
        $value = $this->createStub(Value::class);
        $value->method('getId')->willReturn('7');
        $value->method('getData')->willReturn(null);

        $info = $this->createMock(Info::class);
        $info->expects($this->once())->method('saveValue')->with($value, 7, 0);
        $info->expects($this->never())->method('saveOption');

        $this->save($value, $info);
    }

    /**
     * Other models are ignored.
     *
     * @return void
     */
    public function testOtherModel(): void
    {
        $info = $this->createMock(Info::class);
        $info->expects($this->never())->method('saveOption');
        $info->expects($this->never())->method('saveValue');

        $this->save($this->createStub(Product::class), $info);
    }

    /**
     * Calls the observer.
     *
     * @param object $object
     * @param Info $info
     *
     * @return void
     */
    private function save(object $object, Info $info): void
    {
        (new ModelSaveAfter($info, new Variables()))->execute(new Observer(['object' => $object]));
    }
}
