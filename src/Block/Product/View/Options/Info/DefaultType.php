<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Block\Product\View\Options\Info;

use LogicException;
use Magento\Catalog\Api\Data\ProductCustomOptionValuesInterface;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\AbstractBlock;

/**
 * Shows the info boxes of an option and its values.
 */
class DefaultType extends AbstractInfo
{
    /**
     * Returns the option.
     *
     * @return Option
     */
    public function getOption(): Option
    {
        $option = $this->getData('option');

        if (! $option instanceof Option) {
            throw new LogicException('No option');
        }

        return $option;
    }

    /**
     * Returns the option with the info box.
     *
     * @return DataObject
     */
    protected function getInfoObject(): DataObject
    {
        return $this->getOption();
    }

    /**
     * Returns the info box of an option value.
     *
     * @param ProductCustomOptionValuesInterface $optionValue
     *
     * @return string
     */
    public function getOptionValueInfoHtml(ProductCustomOptionValuesInterface $optionValue): string
    {
        $renderer = $this->getChildBlock('value');

        if (! $renderer instanceof AbstractBlock) {
            return '';
        }

        $renderer->setData('option_value', $optionValue);

        return $renderer->toHtml();
    }
}
