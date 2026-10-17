<?php
/**
 * Copyright © 2026 SMCstylus. See LICENSE for license details.
 *
 * @package SMCstylus_ProductTypeAttribute
 * @version 1.1.0
 * @license MIT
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
                    ['type' => 'warn', 'text' => (string)__('Uninstalling a Composer install with `bin/magento module:uninstall` reverts the setup and deletes the attribute together with every product value it holds. Disabling the module keeps both.')],
                ],
            ],
        ];
    }
}
