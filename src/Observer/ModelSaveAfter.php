<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\Store;

/**
 * Saves the info box with the option or the option value of a product.
 */
class ModelSaveAfter implements ObserverInterface
{
    /**
     * @param Info $info
     * @param Variables $variables
     */
    public function __construct(protected Info $info, protected Variables $variables)
    {
    }

    /**
     * Saves the info box for the store view.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $object = $observer->getData('object');

        if (! $object instanceof Option && ! $object instanceof Value) {
            return;
        }

        $id = $this->variables->intValue($object->getId());
        $storeId = $this->variables->intValue($object->getData('store_id') ?? Store::DEFAULT_STORE_ID);

        if ($object instanceof Option) {
            $this->info->saveOption($object, $id, $storeId);
        } else {
            $this->info->saveValue($object, $id, $storeId);
        }
    }
}
