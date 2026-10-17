# SMCstylus Product Type Attribute (Magento 2)

Adds a **Product Type** attribute to the catalogue, so products can be grouped by what they
are (flat piece, corner, sample, grout, glue, protection, toolkit) independently of
Magento's own product types.

## What it does

On `setup:upgrade`, once:

- creates the product attribute `product_type`: a global, **optional** dropdown with the
  options Flat, Corner, Sample, Grout, Glue, Protection and Toolkit, default Flat;
- adds it to every product attribute set, in the General group (or the set's default group);
- gives every existing product without a value the default, Flat; values already set stay.

If the attribute already exists, it is reused: only missing options are added and existing
product values are kept. Edit it afterwards like any attribute under **Stores → Attributes →
Product**.

Uninstalling a Composer install with `bin/magento module:uninstall` removes the attribute and
all its product values; disabling the module keeps them.

## Requirements

- Magento 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.3
- SMCstylus_MainCore>=1.7.0

## Admin

- **SMCstylus Tools → Product Type Attribute → Help / About**
- Admin texts in English, Romanian, French, German and Italian.

## Install

```bash
bin/magento module:enable SMCstylus_ProductTypeAttribute
bin/magento setup:upgrade
bin/magento cache:flush
```

## Links

- [Repository](https://github.com/smcstylus/magento2-product-type-attribute)
- [Documentation](https://smcstylus.com/docs/magento/modules/product-type-attribute)
- [Changelog](https://smcstylus.com/changelog/magento/modules/product-type-attribute)

## License

MIT
