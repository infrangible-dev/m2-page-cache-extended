<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Plugin\Framework\App\Response;

use Infrangible\PageCacheExtended\Helper\Data;
use Magento\Framework\App\Response\Http as Subject;

/**
 * Sends the cookie with the markers of the visitor.
 *
 * This happens as late as for the cookies of Magento, because storing a page in the cache removes all cookies.
 */
class Http
{
    /**
     * @param Data $helper
     */
    public function __construct(protected Data $helper)
    {
    }

    /**
     * Adds the cookie to the response.
     *
     * @param Subject $subject
     *
     * @return void
     */
    public function beforeSendResponse(Subject $subject): void
    {
        if (! $subject->headersSent()) {
            $this->helper->sendCookie();
        }
    }
}
