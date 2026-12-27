<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * Provides the types of values that rules can check.
 */
class Type implements OptionSourceInterface
{
    /**
     * Returns the types.
     *
     * @return array<int, array<string, mixed>>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'param', 'label' => __('Parameter')],
            ['value' => 'header', 'label' => __('Header')],
            ['value' => 'cookie', 'label' => __('Cookie')],
            ['value' => 'server', 'label' => __('Server')],
            ['value' => 'env', 'label' => __('Environment')]
        ];
    }
}
