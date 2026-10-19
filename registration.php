<?php
/**
 * SMCstylus_ProductTypeAttribute – Module Registration.
 *
 * Registers the module within Magento's component registrar.
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-product-type-attribute
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(ComponentRegistrar::MODULE, 'SMCstylus_ProductTypeAttribute', __DIR__);
