<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Plugin\Framework\App\PageCache;

use Infrangible\PageCacheExtended\Helper\Data;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * Adds the markers of the visitor to the key of a page in the cache.
 *
 * Magento 2.4.6 uses one class for the key, 2.4.7 another one to store pages, and 2.4.8 and newer only that one. The
 * key has to change in the same way in both.
 */
class Identifier
{
    /**
     * @param Data $helper
     * @param Json $serializer
     */
    public function __construct(protected Data $helper, protected Json $serializer)
    {
    }

    /**
     * Changes the key if there are markers.
     *
     * @param object $subject
     * @param string $result
     *
     * @return string
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterGetValue(object $subject, string $result): string
    {
        $data = $this->helper->getData();

        if (count($data) === 0) {
            return $result;
        }

        return sha1((string)$this->serializer->serialize(['core' => $result, 'extended' => $data]));
    }
}
