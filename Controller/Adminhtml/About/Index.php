<?php
/**
 * Copyright © 2026 SMCstylus. See LICENSE for license details.
 *
 * @package SMCstylus_ProductTypeAttribute
 * @version 1.1.0
 * @license MIT
 */

declare(strict_types=1);

namespace SMCstylus\ProductTypeAttribute\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_ProductTypeAttribute::about';

    public function __construct(Context $context, private readonly PageFactory $resultPageFactory)
    {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_ProductTypeAttribute::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Product Type Attribute - About'));

        return $page;
    }
}
