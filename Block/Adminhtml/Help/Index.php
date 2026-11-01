<?php
/**
 * SMCstylus_ProductTypeAttribute
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-product-type-attribute
 */

declare(strict_types=1);

namespace SMCstylus\ProductTypeAttribute\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_ProductTypeAttribute';
    }

    public function getIconClass(): string
    {
        return 'ri-price-tag-3-line';
    }

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcproducttypeattribute/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'attribute',
                'title' => (string)__('What it adds'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('On `setup:upgrade` the module creates the product attribute `product_type` (label **Product Type**): a global dropdown with the options Flat, Corner, Sample, Grout, Glue, Protection and Toolkit. It is optional, so imports and API calls that create products without it keep working.')],
                    ['type' => 'ul', 'items' => [
                        (string)__('It is added to every product attribute set, in the **General** group (or the set\'s default group when there is none).'),
                        (string)__('Every existing product without a value receives **Flat**, the default; values already set are left as they are.'),
                        (string)__('Edit it like any attribute under **Stores > Attributes > Product**: rename options, add new ones, or show it on the storefront.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('The setup runs once. Products created later get Flat preselected in the admin form; set the value in imports explicitly when it matters.')],
                ],
            ],
            [
                'id' => 'why',
                'title' => (string)__('Why the code product_type'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('`product_type` is also the name of a column that Magento\'s own product import reads as the product type (simple, configurable and so on). An attribute with this code therefore cannot be updated through **System > Data Transfer > Import**.')],
                    ['type' => 'p', 'text' => (string)__('The module creates one on purpose: it is the test case for **SMCstylus Native CSV Update Fix**, which updates such attributes through a CSV column alias.')],
                ],
            ],
            [
                'id' => 'customise',
                'title' => (string)__('Changing the code, options or default'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The options are an example. The attribute code, its options and the default option are constants at the top of `Setup/Patch/Data/AddProductTypeAttribute.php`; as shipped they read:')],
                    ['type' => 'code', 'text' => "public const ATTRIBUTE_CODE = 'product_type';\npublic const DEFAULT_OPTION = 'Flat';\npublic const OPTIONS = ['Flat', 'Corner', 'Sample', 'Grout', 'Glue', 'Protection', 'Toolkit'];"],
                    ['type' => 'p', 'text' => (string)__('To create other options, before installing the module:')],
                    ['type' => 'ol', 'items' => [
                        (string)__('In `OPTIONS`, list your option labels, in the order they should appear.'),
                        (string)__('In `DEFAULT_OPTION`, put the label, from that list, that existing products receive.'),
                        (string)__('Change `ATTRIBUTE_CODE` only if you want another code: lowercase letters, digits and underscores. Keep `product_type` while the attribute is the test case for SMCstylus Native CSV Update Fix.'),
                        (string)__('Run `bin/magento setup:upgrade`.'),
                    ]],
                    ['type' => 'warn', 'text' => (string)__('Change them before the first `setup:upgrade`. The setup runs only once, so a change made afterwards is not applied to an installation that already ran it.')],
                    ['type' => 'p', 'text' => (string)__('Once installed, change the options in the admin instead: **Stores > Attributes > Product**, open the attribute, then **Manage Options** to add, rename, reorder or delete them and to mark the default.')],
                ],
            ],
            [
                'id' => 'existing',
                'title' => (string)__('A store that already has the attribute'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('If `product_type` already exists, it is reused: only the missing options are added (compared without regard to case), and products that already carry a value keep it.')],
                ],
            ],
            [
                'id' => 'uninstall',
                'title' => (string)__('Removing the module'),
                'blocks' => [
                    ['type' => 'warn', 'text' => (string)__('Uninstalling a Composer install with `bin/magento module:uninstall` deletes the attribute and every product value it holds, but only when this module created it: a `product_type` the store already had stays. Disabling the module keeps both.')],
                ],
            ],
        ];
    }
}
