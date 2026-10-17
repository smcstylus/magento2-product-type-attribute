<?php
/**
 * ============================================================
 *  SMCstylus_ProductTypeAttribute – Module Registration
 * ============================================================
 *
 * Registers the module within Magento's component registrar.
 *
 * @package   SMCstylus_ProductTypeAttribute
 * @category  Registration
 * @version   1.1.0
 * @license   MIT
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com>
 * @author    SMCstylus Dev Team <https://www.smcstylus.com/>
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(ComponentRegistrar::MODULE, 'SMCstylus_ProductTypeAttribute', __DIR__);
