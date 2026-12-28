<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Observer;

use Infrangible\CatalogProductOptionInfo\Model\Info;
use Infrangible\Core\Helper\MediaImage;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection as OptionCollection;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection as ValueCollection;
use Magento\Framework\DataObject;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

/**
 * Prepares the images of loaded options and option values.
 */
class CoreCollectionAbstractLoadAfter implements ObserverInterface
{
    /**
     * @param MediaImage $mediaImage
     */
    public function __construct(protected MediaImage $mediaImage)
    {
    }

    /**
     * Prepares the images. Images that are already prepared stay unchanged.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $collection = $observer->getData('collection');

        if (! $collection instanceof OptionCollection && ! $collection instanceof ValueCollection) {
            return;
        }

        /** @var DataObject $object */
        foreach ($collection as $object) {
            $image = $object->getData(Info::FIELD_IMAGE);

            if (is_string($image)) {
                $object->setData(Info::FIELD_IMAGE, $this->mediaImage->decode($image));
            }
        }
    }
}
