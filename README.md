# Infrangible Catalog Product Option Info

Explains custom options and their values on the product page with info boxes, for example materials, finishes or service
packages.

## Features

- An info box with a headline, a text and an image for each custom option and each value of drop-downs, radio buttons,
  checkboxes and multiple selects.
- The box of an option opens at its title, the box of a value at the radio button or the checkbox.
- The boxes open with the mouse, by touch and with the keyboard. The key "Escape" closes them.
- Values of drop-downs show their boxes in Select2 lists (`infrangible/m2-catalog-product-option-select2`). Browsers do
  not support this in normal drop-downs.
- Own headlines, texts and images per store view. A store view only keeps what differs from the default.
- The info boxes are copied if a product is duplicated.

## Configuration

Open a product in the admin and fill in "Info Headline", "Info Description" and "Info Image" in the section
"Customizable Options". The images can have the formats JPG, PNG and GIF. There are no settings.

If a field is emptied in a store view, the box does not show the default there.

The headline and the text can contain the HTML tags `a`, `b`, `br`, `em`, `i`, `li`, `ol`, `p`, `span`, `strong`, `u`
and `ul`. All others are removed.

## For developers

The block `Block\Product\View\Options\Info` renders each option with its child block `default`. A child block with the
name of an option group, for example `select` or `text`, is used for the options of this group instead.

The boxes have the classes `option-info` and `option-value-info`, and contain elements with the classes
`option-info-headline` and `option-info-description`, or `option-value-info-headline` and
`option-value-info-description`.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Info Hyvä](https://www.infrangible.dev/modules/catalog-product-option-info-hyva)
(`infrangible/m2-catalog-product-option-info-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-info
bin/magento module:enable Infrangible_CatalogProductOptionInfo
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Info is licensed under the MIT License - see the LICENSE file for details.
