<?php /** @noinspection PhpDeprecationInspection The constructor of Magento's models needs the registry. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Model\Config\Backend;

use Infrangible\PageCacheExtended\Model\Pattern;
use Magento\Config\Model\Config\Backend\Serialized\ArraySerialized;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\Serialize\Serializer\Json;

/**
 * Checks the patterns of the rules before they are saved.
 */
class Checks extends ArraySerialized
{
    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param Pattern $pattern
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     * @param Json|null $serializer
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        ScopeConfigInterface $config,
        TypeListInterface $cacheTypeList,
        protected Pattern $pattern,
        ?AbstractResource $resource = null,
        ?AbstractDb $resourceCollection = null,
        array $data = [],
        ?Json $serializer = null
    ) {
        parent::__construct(
            $context,
            $registry,
            $config,
            $cacheTypeList,
            $resource,
            $resourceCollection,
            $data,
            $serializer
        );
    }

    /**
     * Refuses rules with an invalid pattern.
     *
     * @return Checks
     * @throws LocalizedException
     */
    public function beforeSave(): Checks
    {
        $checks = $this->getData('value');

        foreach (is_array($checks) ? $checks : [] as $check) {
            $pattern = is_array($check) ? $check['pattern'] ?? '' : '';

            if (is_string($pattern) && ! $this->pattern->isValid($pattern)) {
                throw new LocalizedException(__('The pattern "%1" is not a valid regular expression.', $pattern));
            }
        }

        parent::beforeSave();

        return $this;
    }
}
