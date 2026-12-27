<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Model;

/**
 * Compares values with the patterns of the rules, which are regular expressions without delimiters.
 */
class Pattern
{
    /**
     * Checks if the pattern is a valid regular expression.
     *
     * @param string $pattern
     *
     * @return bool
     */
    public function isValid(string $pattern): bool
    {
        return $this->match($pattern, '') !== false;
    }

    /**
     * Checks if the value matches the pattern; an invalid pattern matches nothing.
     *
     * @param string $pattern
     * @param string $value
     *
     * @return bool
     */
    public function isMatching(string $pattern, string $value): bool
    {
        return $this->match($pattern, $value) === 1;
    }

    /**
     * Compares the value without the warning of an invalid pattern, which Magento would turn into an exception.
     *
     * @param string $pattern
     * @param string $value
     *
     * @return int|false
     */
    private function match(string $pattern, string $value): int|false
    {
        set_error_handler(fn (): bool => true);

        try {
            return preg_match(sprintf('<%s>', $pattern), $value);
        } finally {
            restore_error_handler();
        }
    }
}
