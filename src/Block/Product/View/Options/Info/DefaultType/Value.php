<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Block\Product\View\Options\Info\DefaultType;

use Infrangible\CatalogProductOptionInfo\Block\Product\View\Options\Info\AbstractInfo;
use LogicException;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Framework\DataObject;

/**
 * Shows the info box of an option value.
 */
class Value extends AbstractInfo
{
    /**
     * Returns the option value.
     *
     * @return OptionValue
     */
    public function getOptionValue(): OptionValue
    {
        $optionValue = $this->getData('option_value');

        if (! $optionValue instanceof OptionValue) {
            throw new LogicException('No option value');
        }

        return $optionValue;
    }

    /**
     * Returns the option value with the info box.
     *
     * @return DataObject
     */
    protected function getInfoObject(): DataObject
    {
        return $this->getOptionValue();
    }
}
