<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Database;
use Infrangible\Core\Helper\MediaImage;
use Magento\Framework\DataObject;
use Magento\Store\Model\Store;

/**
 * Stores the info boxes of options and option values.
 */
class Info
{
    /** @var string */
    public const FIELD_HEADLINE = 'headline';

    /** @var string */
    public const FIELD_DESCRIPTION = 'description';

    /** @var string */
    public const FIELD_IMAGE = 'image';

    /** @var string[] */
    public const FIELD_NAMES = [self::FIELD_HEADLINE, self::FIELD_DESCRIPTION, self::FIELD_IMAGE];

    /** @var string */
    public const OPTION_TABLE_NAME = 'catalog_product_option_info';

    /** @var string */
    public const VALUE_TABLE_NAME = 'catalog_product_option_type_info';

    /**
     * @param Database $databaseHelper
     * @param MediaImage $mediaImage
     * @param Variables $variables
     */
    public function __construct(
        protected Database $databaseHelper,
        protected MediaImage $mediaImage,
        protected Variables $variables
    ) {
    }

    /**
     * Saves the info box of an option.
     *
     * @param DataObject $option
     * @param int $optionId
     * @param int $storeId
     *
     * @return void
     */
    public function saveOption(DataObject $option, int $optionId, int $storeId): void
    {
        $this->save($option, self::OPTION_TABLE_NAME, 'option_id', $optionId, $storeId);
    }

    /**
     * Saves the info box of an option value.
     *
     * @param DataObject $value
     * @param int $valueId
     * @param int $storeId
     *
     * @return void
     */
    public function saveValue(DataObject $value, int $valueId, int $storeId): void
    {
        $this->save($value, self::VALUE_TABLE_NAME, 'option_type_id', $valueId, $storeId);
    }

    /**
     * Copies the info boxes of an option and its values to the copy of the option in a duplicated product.
     *
     * @param int $optionId
     * @param int $newOptionId
     *
     * @return void
     */
    public function duplicate(int $optionId, int $newOptionId): void
    {
        $this->copy(self::OPTION_TABLE_NAME, 'option_id', $optionId, $newOptionId);

        $valueIds = $this->getValueIds($optionId);
        $newValueIds = $this->getValueIds($newOptionId);

        // Magento copies the values one after another
        if (count($valueIds) === count($newValueIds)) {
            foreach ($valueIds as $key => $valueId) {
                $this->copy(self::VALUE_TABLE_NAME, 'option_type_id', $valueId, $newValueIds[$key]);
            }
        }
    }

    /**
     * Saves an info box, if the object has data for it: other code can save options without it.
     *
     * Store views only keep what differs from the default info box, so that they follow its later changes. Empty fields
     * of a store view hide the default ones. The form does not send removed images.
     *
     * @param DataObject $object
     * @param string $tableName
     * @param string $idFieldName
     * @param int $id
     * @param int $storeId
     *
     * @return void
     */
    private function save(DataObject $object, string $tableName, string $idFieldName, int $id, int $storeId): void
    {
        if (! array_filter(self::FIELD_NAMES, $object->hasData(...))) {
            return;
        }

        $defaultData = $storeId === Store::DEFAULT_STORE_ID ? [] : $this->load($tableName, $idFieldName, $id);
        $data = [];

        foreach (self::FIELD_NAMES as $fieldName) {
            $isImage = $fieldName === self::FIELD_IMAGE;
            $defaultValue = $defaultData[$fieldName] ?? '';
            $value = $object->getData($fieldName);
            $value = $isImage ? $this->mediaImage->encode($value) : $this->variables->stringValueOrDefault($value);

            if ($value !== $defaultValue && (! $isImage || ! $this->mediaImage->isSame($value, $defaultValue))) {
                $data[$fieldName] = $value;
            }
        }

        $connection = $this->databaseHelper->getDefaultConnection();
        $tableName = $this->databaseHelper->getTableName($tableName);

        $connection->delete($tableName, [$idFieldName . ' = ?' => $id, 'store_id = ?' => $storeId]);

        if ($data) {
            $connection->insert($tableName, [$idFieldName => $id, 'store_id' => $storeId] + $data);
        }
    }

    /**
     * Loads the default info box.
     *
     * @param string $tableName
     * @param string $idFieldName
     * @param int $id
     *
     * @return array<string, string>
     */
    private function load(string $tableName, string $idFieldName, int $id): array
    {
        $select = $this->databaseHelper->select($this->databaseHelper->getTableName($tableName), self::FIELD_NAMES);
        $select->where($idFieldName . ' = ?', $id);
        $select->where('store_id = ?', Store::DEFAULT_STORE_ID);

        return array_map($this->variables->stringValueOrDefault(...), $this->databaseHelper->fetchRow($select) ?? []);
    }

    /**
     * Copies the info boxes of all store views.
     *
     * @param string $tableName
     * @param string $idFieldName
     * @param int $id
     * @param int $newId
     *
     * @return void
     */
    private function copy(string $tableName, string $idFieldName, int $id, int $newId): void
    {
        $tableName = $this->databaseHelper->getTableName($tableName);

        $select = $this->databaseHelper->select($tableName, ['store_id', ...self::FIELD_NAMES]);
        $select->where($idFieldName . ' = ?', $id);

        foreach ($this->databaseHelper->fetchAll($select) as $row) {
            $this->databaseHelper->getDefaultConnection()->insert($tableName, [$idFieldName => $newId] + $row);
        }
    }

    /**
     * Returns the IDs of the values of an option in the order in which they were created.
     *
     * @param int $optionId
     *
     * @return int[]
     */
    private function getValueIds(int $optionId): array
    {
        $select = $this->databaseHelper->select(
            $this->databaseHelper->getTableName('catalog_product_option_type_value'),
            ['option_type_id']
        );
        $select->where('option_id = ?', $optionId);
        $select->order('option_type_id');

        return array_map(
            fn(array $row): int => $this->variables->intValue($row['option_type_id']),
            array_values($this->databaseHelper->fetchAll($select))
        );
    }
}
