<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Block\Adminhtml\Form\Field;

use Infrangible\PageCacheExtended\Model\Config\Source\Type as TypeSource;
use Magento\Framework\View\Element\Context;
use Magento\Framework\View\Element\Html\Select;

/**
 * Select field with the types of values that rules can check.
 */
class Type extends Select
{
    /**
     * @param Context $context
     * @param TypeSource $source
     * @param array $data
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(Context $context, protected TypeSource $source, array $data = [])
    {
        parent::__construct($context, $data);
    }

    /**
     * Sets the name of the select field.
     *
     * @param string $value
     *
     * @return Type
     */
    public function setInputName(string $value): Type
    {
        return $this->setData('name', $value);
    }

    /**
     * Sets the ID of the select field.
     *
     * @param string $value
     *
     * @return Type
     */
    public function setInputId(string $value): Type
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
