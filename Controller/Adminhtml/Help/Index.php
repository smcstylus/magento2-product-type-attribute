<?php
/**
 * Copyright © 2026 SMCstylus. See LICENSE for license details.
 *
 * @package SMCstylus_ProductTypeAttribute
 * @version 1.1.0
 * @license MIT
 */

declare(strict_types=1);

namespace SMCstylus\ProductTypeAttribute\Controller\Adminhtml\Help;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_ProductTypeAttribute::help';

    public function __construct(Context $context, private readonly PageFactory $resultPageFactory)
    {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_ProductTypeAttribute::help');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Product Type Attribute - Help'));

        return $page;
    }
}
