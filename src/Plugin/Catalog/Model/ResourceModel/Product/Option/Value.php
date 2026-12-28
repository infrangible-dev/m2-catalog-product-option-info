<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value as OptionValueResource;

/**
 * Copies the info boxes if a product is duplicated.
 */
class Value
{
    /**
     * @param Info $info
     * @param Variables $variables
     */
    public function __construct(protected Info $info, protected Variables $variables)
    {
    }

    /**
     * Copies the info boxes after the values. Magento calls the method for each option, also for those without values.
     *
     * @param OptionValueResource $subject
     * @param OptionValue $result
     * @param OptionValue $object
     * @param int|string $oldOptionId
     * @param int|string $newOptionId
     *
     * @return OptionValue
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterDuplicate(
        OptionValueResource $subject,
        OptionValue $result,
        OptionValue $object,
        $oldOptionId,
        $newOptionId
    ): OptionValue {
        $this->info->duplicate(
            $this->variables->intValue($oldOptionId),
            $this->variables->intValue($newOptionId)
        );

        return $result;
    }
}
