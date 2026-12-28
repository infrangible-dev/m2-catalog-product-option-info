# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-core` 5.0, `infrangible/m2-foundation` 3.0 and
  `infrangible/m2-catalog-product-option-wrapper` 2.0.
- The headline and the text of an info box can only contain simple HTML tags, which are listed in the README. Scripts,
  images and other tags are removed.
- The boxes are no longer dialogs of jQuery UI, and their elements have new classes. Own styles, scripts and copies of
  the templates need to be changed.
- The unused permission "Product Option Info" is removed.

### Fixed

- Duplicating a product lost all info boxes.
- Saving a product in a store view copied all texts to this store view, so later changes of the default were not shown
  there. Copies of older versions are removed when the product is saved in the store view and they still match the
  default.
- The boxes could not be opened by touch or with the keyboard.
- Scripts in the texts were executed on the product page.
- The address of an image was stored with the domain, so the images were missing after a change of the domain. This also
  works for images that were saved with older versions.
- Text on dark images was hard to read. It has a light background now.
- `composer.json` did not require all used packages.

### Changed

- Uploading images requires the permission for products. Before, each user of the admin could do this.
- The tables are declared in `db_schema.xml`, and the info boxes are kept.

### Added

- Translations into 24 languages and regions.
- Unit tests.
