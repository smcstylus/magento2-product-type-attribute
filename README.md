<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Product Type Attribute

**A ready-made `product_type` dropdown on every attribute set — and the test case for an attribute Magento's own import cannot update.**

[![Magento](https://img.shields.io/badge/Magento-2.4.5%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![Languages](https://img.shields.io/badge/i18n-en%20·%20ro%20·%20fr%20·%20de%20·%20it-0a7bbb)](#requirements)

[What it does](#what-it-does) · [Changing the options](#changing-the-code-options-or-default) · [Install](#install) · [Documentation](https://github.com/smcstylus/magento2-product-type-attribute#readme)

<br>

<a href="media/readme/attribute.png"><img src="media/readme/attribute.png" alt="The product_type attribute with its options" width="900"></a>

<sub>The attribute as the module creates it: an optional dropdown with its options, the default one marked.</sub>

</div>

---

## Why

`product_type` is a column name Magento's own product import reads as the product type
(simple, configurable…), so **System → Data Transfer → Import** cannot update an attribute with
that code. This module creates exactly such an attribute, so you can see the problem — and test
[SMCstylus Native CSV Update Fix](https://github.com/smcstylus/magento2-native-csv-update-fix),
which updates it through a CSV column alias.

> [!TIP]
> Typical use: enable it on a staging copy, run your CSV tests against `product_type`, then
> remove it. Or keep it as a real attribute with your own options.

## What it does

On `setup:upgrade`, once:

| Step | Result |
| --- | --- |
| Creates the attribute | `product_type`, **Product Type**: a global, optional dropdown |
| Adds the options | Flat, Corner, Sample, Grout, Glue, Protection, Toolkit — default Flat |
| Adds it to every attribute set | in the General group, or the set's default group |
| Fills existing products | every product without a value gets the default; values already set stay |

If the attribute already exists it is reused: only missing options are added, and existing
product values are kept.

## Changing the code, options or default

They are constants at the top of `Setup/Patch/Data/AddProductTypeAttribute.php`:

```php
public const ATTRIBUTE_CODE = 'product_type';
public const DEFAULT_OPTION = 'Flat';
public const OPTIONS = ['Flat', 'Corner', 'Sample', 'Grout', 'Glue', 'Protection', 'Toolkit'];
```

For other options, list your labels in `OPTIONS`, put the one existing products receive in
`DEFAULT_OPTION`, and change `ATTRIBUTE_CODE` only if you want another code (keep
`product_type` while the attribute is the test case for Native CSV Update Fix). Then run
`setup:upgrade`.

> [!IMPORTANT]
> Change them **before the first `setup:upgrade`**: the setup runs once, so a later change is
> not applied where it already ran. Once installed, edit the attribute under **Stores →
> Attributes → Product → Manage Options**.

## Removing it

Disabling the module keeps the attribute and its values. Uninstalling a Composer install with
`bin/magento module:uninstall` removes the attribute and all its product values, but only when this
module created it. A `product_type` the store already had before the install is kept, with its options and
values. Installs made before 1.1.7 did not record that, so their attribute is kept too.

## Requirements

- Magento Open Source 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.2
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

## Install

```bash
composer require smcstylus/module-product-type-attribute
bin/magento module:enable SMCstylus_ProductTypeAttribute
bin/magento setup:upgrade
bin/magento cache:flush
```

Composer also installs SMCstylus Main Core, which the module needs.

<details>
<summary>Without Composer</summary>

Copy the module to `app/code/SMCstylus/ProductTypeAttribute` and [Main Core](https://github.com/smcstylus/magento2-main-core) to `app/code/SMCstylus/MainCore`, then run
the `bin/magento` commands above, enabling `SMCstylus_MainCore` together with the module.

</details>

**Update:** `composer update smcstylus/module-product-type-attribute`, then `setup:upgrade` and `cache:flush`.

In the admin: **SMCstylus Tools → Product Type Attribute** — Help and About. Admin texts in
English, Romanian, French, German and Italian.

## Links

- Repository: <https://github.com/smcstylus/magento2-product-type-attribute>
- Changelog: [CHANGELOG.md](CHANGELOG.md)
- Issues: <https://github.com/smcstylus/magento2-product-type-attribute/issues>
- Packagist: <https://packagist.org/packages/smcstylus/module-product-type-attribute>

## License

MIT. See [LICENSE](LICENSE).

© Mihai-Călin SIMION · smcstylus@gmail.com · [www.smcstylus.com](https://www.smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
