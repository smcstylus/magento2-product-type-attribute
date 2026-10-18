# SMCstylus Product Type Attribute (Magento 2)

Adds a global, optional dropdown attribute, **Product Type** (`product_type`), to every
product attribute set and gives existing products its default option.

`product_type` is also a column name that Magento's own product import reads as the product
type (simple, configurable…), so the native import cannot update this attribute. That is the
point: the module is the test case for **SMCstylus Native CSV Update Fix**, which updates such
attributes through a CSV column alias.

## What it does

On `setup:upgrade`, once:

- creates the product attribute `product_type`: a global, **optional** dropdown with the
  options Flat, Corner, Sample, Grout, Glue, Protection and Toolkit, default Flat;
- adds it to every product attribute set, in the General group (or the set's default group);
- gives every existing product without a value the default, Flat; values already set stay.

## Changing the code, options or default

They are constants at the top of `Setup/Patch/Data/AddProductTypeAttribute.php`:

- `ATTRIBUTE_CODE` – the attribute code, `product_type` by default;
- `OPTIONS` – the dropdown options, Flat, Corner, Sample, Grout, Glue, Protection and Toolkit by default;
- `DEFAULT_OPTION` – the option given to existing products, Flat by default.

For other options: list your labels in `OPTIONS`, put the one existing products receive in
`DEFAULT_OPTION`, change `ATTRIBUTE_CODE` only if you want another code (keep `product_type`
while the attribute is the test case for Native CSV Update Fix), then run `setup:upgrade`.

Change them **before the first `setup:upgrade`**: the setup runs once, so a later change is not
applied where it already ran. Once installed, use **Stores → Attributes → Product**, open the
attribute, **Manage Options**.

## An existing attribute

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
