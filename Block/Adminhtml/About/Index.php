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

namespace SMCstylus\ProductTypeAttribute\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_ProductTypeAttribute';
    }

    public function getIconClass(): string
    {
        return 'ri-price-tag-3-line';
    }

    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcproducttypeattribute/help/index');
    }

    public function getCapabilityGroups(): array
    {
        return [[
            'label' => (string)__('Catalogue data'),
            'items' => [
                ['icon' => 'ri-price-tag-3-line', 'title' => (string)__('Product Type attribute'), 'text' => (string)__('A global, optional dropdown in every attribute set; its code, options and default are set in the setup patch.')],
                ['icon' => 'ri-checkbox-multiple-line', 'title' => (string)__('Existing products filled in'), 'text' => (string)__('Products without a value receive Flat once, at installation; existing values are kept.')],
            ],
        ]];
    }

    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Review the attribute'),
                'text' => (string)__('Open the attribute to adjust its options or storefront visibility.'),
                'url' => $this->getUrl('catalog/product_attribute/index'),
                'link' => (string)__('Open product attributes'),
            ],
        ];
    }
}
