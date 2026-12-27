<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Block\Adminhtml\Form\Field;

use Magento\Config\Model\Config\Source\Yesno;
use Magento\Framework\View\Element\Context;
use Magento\Framework\View\Element\Html\Select;

/**
 * Select field to choose if a marker is remembered.
 */
class Collect extends Select
{
    /**
     * @param Context $context
     * @param Yesno $source
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected Yesno $source, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Sets the name of the select field.
     *
     * @param string $value
     *
     * @return Collect
     */
    public function setInputName(string $value): Collect
    {
        return $this->setData('name', $value);
    }

    /**
     * Sets the ID of the select field.
     *
     * @param string $value
     *
     * @return Collect
     */
    public function setInputId(string $value): Collect
    {
        return $this->setId($value);
    }

    /**
     * Adds the options, if none were set, and renders the select field.
     *
     * @return string
     */
    public function _toHtml(): string
    {
        if (! $this->getOptions()) {
            $this->setOptions($this->source->toOptionArray());
        }

        return parent::_toHtml();
    }
}
