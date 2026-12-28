<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Helper;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Magento\Catalog\Model\ResourceModel\Product\Option\Collection;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value\Collection as ValueCollection;
use Magento\Store\Model\Store;

/**
 * Adds the info boxes to collections of options and option values.
 */
class Data
{
    /**
     * @param Variables $variables
     */
    public function __construct(protected Variables $variables)
    {
    }

    /**
     * Adds the info boxes for the store view to a collection of options.
     *
     * @param Collection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addInfoToResult(Collection $collection, int|string $storeId): void
    {
        $this->addToResult($collection, Info::OPTION_TABLE_NAME, 'option_id', $storeId);
    }

    /**
     * Adds the info boxes for the store view to a collection of option values.
     *
     * @param ValueCollection $collection
     * @param int|string $storeId
     *
     * @return void
     */
    public function addValueInfoToResult(ValueCollection $collection, int|string $storeId): void
    {
        $this->addToResult($collection, Info::VALUE_TABLE_NAME, 'option_type_id', $storeId);
    }

    /**
     * Joins the info boxes of the store view and the default ones.
     *
     * @param Collection|ValueCollection $collection
     * @param string $tableName
     * @param string $idFieldName
     * @param int|string $storeId
     *
     * @return void
     */
    private function addToResult(
        Collection|ValueCollection $collection,
        string $tableName,
        string $idFieldName,
        int|string $storeId
    ): void {
        if ($collection->isLoaded() || $collection->hasFlag('info')) {
            return;
        }

        $select = $collection->getSelect();
        $tables = ['default' => Store::DEFAULT_STORE_ID, 'store' => $this->variables->intValue($storeId)];

        foreach ($tables as $prefix => $tableStoreId) {
            $alias = $prefix . '_option_info';
            $columns = [];

            foreach (Info::FIELD_NAMES as $fieldName) {
                $columns[$prefix . '_' . $fieldName] = $fieldName;
            }

            $select->joinLeft(
                [$alias => $collection->getTable($tableName)],
                sprintf(
                    '%s.%s = main_table.%s AND %s.store_id = %d',
                    $alias,
                    $idFieldName,
                    $idFieldName,
                    $alias,
                    $tableStoreId
                ),
                $columns
            );
        }

        foreach (Info::FIELD_NAMES as $fieldName) {
            $select->columns([
                $fieldName => $collection->getConnection()->getIfNullSql(
                    'store_option_info.' . $fieldName,
                    'default_option_info.' . $fieldName
                )
            ]);
        }

        $collection->setFlag('info', true);
    }
}
