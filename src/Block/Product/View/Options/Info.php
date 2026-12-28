<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Block\Product\View\Options;

use Infrangible\Core\Helper\Registry;
use LogicException;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\Product\Option;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Template;

/**
 * Adds the info boxes of all options to the product page.
 */
class Info extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the product of the page.
     *
     * @return Product
     */
    public function getProduct(): Product
    {
        $product = $this->registryHelper->registry('current_product');

        if (! $product instanceof Product) {
            throw new LogicException('Product is not defined');
        }

        return $product;
    }

    /**
     * Returns the info boxes of all options and their values, or nothing if there are none.
     *
     * @return string
     */
    public function getOptionsInfoHtml(): string
    {
        $html = '';

        foreach ($this->getProduct()->getOptions() ?? [] as $option) {
            if ($option instanceof Option) {
                $html .= $this->getOptionInfoHtml($option);
            }
        }

        return trim($html);
    }

    /**
     * Returns the info boxes of an option and its values.
     *
     * A child block can render the options of a group, for example "select", instead of the default one.
     *
     * @param Option $option
     *
     * @return string
     */
    public function getOptionInfoHtml(Option $option): string
    {
        $group = $option->getGroupByType($option->getType());

        $renderer = ($group === '' ? false : $this->getChildBlock($group)) ?: $this->getChildBlock('default');

        if (! $renderer instanceof AbstractBlock) {
            return '';
        }

        $renderer->setData('option', $option);

        return $renderer->toHtml();
    }
}
