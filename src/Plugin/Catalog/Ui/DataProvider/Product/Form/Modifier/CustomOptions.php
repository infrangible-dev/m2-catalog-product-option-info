<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionInfo\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionInfo\Model\Info;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Framework\Phrase;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the fields for the info boxes to the options and their values in the product form.
 */
class CustomOptions
{
    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds the fields.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        $optionPath = [
            CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
            'children',
            CustomOptionsModifier::GRID_OPTIONS_NAME,
            'children',
            'record',
            'children',
            CustomOptionsModifier::CONTAINER_OPTION,
            'children'
        ];

        $meta = $this->addFields(
            $meta,
            [...$optionPath, CustomOptionsModifier::CONTAINER_COMMON_NAME, 'children'],
            60
        );

        return $this->addFields(
            $meta,
            [...$optionPath, CustomOptionsModifier::GRID_TYPE_SELECT_NAME, 'children', 'record', 'children'],
            80
        );
    }

    /**
     * Adds the fields of an info box.
     *
     * @param array $meta
     * @param array $path
     * @param int $sortOrder
     *
     * @phpstan-param array<int|string, mixed> $meta
     * @phpstan-param array<int, string> $path
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     */
    private function addFields(array $meta, array $path, int $sortOrder): array
    {
        $configs = [
            Info::FIELD_HEADLINE    => $this->getTextFieldConfig(
                Info::FIELD_HEADLINE,
                __('Info Headline'),
                $sortOrder
            ),
            Info::FIELD_DESCRIPTION => $this->getTextFieldConfig(
                Info::FIELD_DESCRIPTION,
                __('Info Description'),
                $sortOrder + 10
            ),
            Info::FIELD_IMAGE       => $this->getImageFieldConfig($sortOrder + 20)
        ];

        foreach ($configs as $fieldName => $config) {
            $meta = $this->arrays->addDeepValue($meta, [...$path, $fieldName], $config);
        }

        return $meta;
    }

    /**
     * Returns the configuration of a text field.
     *
     * @param string $fieldName
     * @param Phrase $label
     * @param int $sortOrder
     *
     * @return array<string, mixed>
     */
    protected function getTextFieldConfig(string $fieldName, Phrase $label, int $sortOrder): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'         => $label,
                        'componentType' => Field::NAME,
                        'formElement'   => Input::NAME,
                        'dataScope'     => $fieldName,
                        'dataType'      => Text::NAME,
                        'sortOrder'     => $sortOrder
                    ]
                ]
            ]
        ];
    }

    /**
     * Returns the configuration of the field for the image.
     *
     * @param int $sortOrder
     *
     * @return array<string, mixed>
     */
    protected function getImageFieldConfig(int $sortOrder): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'             => __('Info Image'),
                        'componentType'     => Field::NAME,
                        'dataScope'         => Info::FIELD_IMAGE,
                        'dataType'          => Text::NAME,
                        'sortOrder'         => $sortOrder,
                        'formElement'       => 'imageUploader',
                        'elementTmpl'       => 'ui/form/element/uploader/image',
                        'previewTmpl'       => 'Magento_Catalog/image-preview',
                        'allowedExtensions' => 'jpg jpeg png gif',
                        'uploaderConfig'    => ['url' => 'product_option_info/image/upload'],
                        'additionalClasses' => 'catalog-product-option-info-image'
                    ]
                ]
            ]
        ];
    }
}
