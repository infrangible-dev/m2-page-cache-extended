<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Helper;

use Infrangible\PageCacheExtended\Model\Pattern;
use InvalidArgumentException;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Store\Model\ScopeInterface;

/**
 * Applies the rules to the request.
 */
class Process
{
    /** Values of missing columns. */
    private const DEFAULTS = [
        'type'      => '',
        'name'      => '',
        'pattern'   => '',
        'fpc_name'  => '',
        'fpc_value' => '1',
        'collect'   => '1'
    ];

    /**
     * @param Json $serializer
     * @param ScopeConfigInterface $scopeConfig
     * @param Http $request
     * @param Pattern $pattern
     */
    public function __construct(
        protected Json $serializer,
        protected ScopeConfigInterface $scopeConfig,
        protected Http $request,
        protected Pattern $pattern
    ) {
    }

    /**
     * Returns the markers of the request: the remembered ones of the visitor and those of the matching rules.
     *
     * Only markers that a rule can set are remembered. Otherwise, visitors could create any number of versions of a
     * page with changed cookies.
     *
     * @param array $data
     * @phpstan-param array<int|string, mixed> $data
     *
     * @return array<string, string>
     */
    public function processChecks(array $data): array
    {
        $checks = $this->getChecks();
        $markers = [];

        foreach ($checks as $check) {
            if ($check['collect'] !== '0' && ($data[$check['fpc_name']] ?? null) === $check['fpc_value']) {
                $markers[$check['fpc_name']] = $check['fpc_value'];
            }
        }

        foreach ($checks as $check) {
            $value = $this->getRequestValue($check['type'], $check['name']);

            if ($value !== null && $this->pattern->isMatching($check['pattern'], $value)) {
                $markers[$check['fpc_name']] = $check['fpc_value'];
            } elseif ($check['collect'] === '0') {
                unset($markers[$check['fpc_name']]);
            }
        }

        // the order in which the markers were set must not create different versions
        ksort($markers);

        return $markers;
    }

    /**
     * Returns the complete rules of the store view.
     *
     * @return array<int, array<string, string>>
     */
    private function getChecks(): array
    {
        $value = $this->scopeConfig->getValue(
            'infrangible_pagecachextended/settings/checks',
            ScopeInterface::SCOPE_STORE
        );

        try {
            $rows = is_string($value) && $value !== '' ? $this->serializer->unserialize($value) : [];
        } catch (InvalidArgumentException) {
            $rows = [];
        }

        $checks = [];

        foreach (is_array($rows) ? $rows : [] as $row) {
            if (! is_array($row)) {
                continue;
            }

            $check = array_map(
                fn (mixed $column): string => is_scalar($column) ? (string)$column : '',
                $row + self::DEFAULTS
            );

            if ($check['name'] !== '' && $check['fpc_name'] !== '') {
                $checks[] = $check;
            }
        }

        return $checks;
    }

    /**
     * Returns the value of the request; it is empty if there is none, and null if it cannot be compared.
     *
     * @param string $type
     * @param string $name
     *
     * @return string|null
     */
    private function getRequestValue(string $type, string $name): ?string
    {
        $value = match ($type) {
            'param' => $this->request->getParam($name, ''),
            'header' => $this->request->getHeader($name, ''),
            'cookie' => $this->request->getCookie($name, ''),
            'server' => $this->request->getServer($name, ''),
            'env' => $this->request->getEnv($name, ''),
            default => null
        };

        return is_scalar($value) ? (string)$value : null;
    }
}
