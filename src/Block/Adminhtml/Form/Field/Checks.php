<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Block\Adminhtml\Form\Field;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\Html\Select;

/**
 * Table with the rules in the configuration.
 */
class Checks extends AbstractFieldArray
{
    /** @var array<class-string<Select>, Select> */
    private array $renderers = [];

    /**
     * Adds the columns.
     *
     * @return void
     */
    protected function _prepareToRender(): void
    {
        $this->addColumn('type', ['label' => __('Type'), 'renderer' => $this->getRenderer(Type::class)]);

        $columns = [
            'name'      => __('Name'),
            'pattern'   => __('Pattern'),
            'fpc_name'  => __('FPC Name'),
            'fpc_value' => __('FPC Value')
        ];

        foreach ($columns as $name => $label) {
            $this->addColumn($name, ['label' => $label, 'style' => 'width:150px;', 'class' => 'required-entry']);
        }

        $this->addColumn('collect', ['label' => __('Collect'), 'renderer' => $this->getRenderer(Collect::class)]);

        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add')->render();
    }

    /**
     * Selects the values of the row in the select fields.
     *
     * @param DataObject $row
     *
     * @return void
     */
    protected function _prepareArrayRow(DataObject $row): void
    {
        $options = [];

        foreach (['type' => Type::class, 'collect' => Collect::class] as $column => $className) {
            $value = $row->getData($column);

            if (is_scalar($value)) {
                $hash = $this->getRenderer($className)->calcOptionHash((string)$value);

                $options['option_' . $hash] = 'selected="selected"';
            }
        }

        $row->setData('option_extra_attrs', $options);
    }

    /**
     * Returns the block that renders the select field.
     *
     * @param string $className
     * @phpstan-param class-string<Select> $className
     *
     * @return Select
     */
    private function getRenderer(string $className): Select
    {
        if (! isset($this->renderers[$className])) {
            /** @var Select $renderer */
            $renderer = $this->_layout->createBlock($className, '', [
                'data' => ['is_render_to_js_template' => true, 'extra_params' => 'style="width:120px;"']
            ]);

            $this->renderers[$className] = $renderer;
        }

        return $this->renderers[$className];
    }
}
