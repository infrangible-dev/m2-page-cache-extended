<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Test\Unit\Model;

use Infrangible\PageCacheExtended\Model\Pattern;
use PHPUnit\Framework\TestCase;

/**
 * Tests the patterns of the rules.
 */
class PatternTest extends TestCase
{
    /**
     * Invalid patterns are recognized, also if warnings are turned into exceptions.
     *
     * @return void
     */
    public function testValidation(): void
    {
        $pattern = new Pattern();

        $this->assertTrue($pattern->isValid('^summer$'));
        $this->assertTrue($pattern->isValid(''));
        $this->assertFalse($pattern->isValid('('));
        $this->assertFalse($pattern->isValid('a>b'));
    }

    /**
     * Values are compared with the regular expression; an invalid one matches nothing.
     *
     * @return void
     */
    public function testMatching(): void
    {
        $pattern = new Pattern();

        $this->assertTrue($pattern->isMatching('^summer', 'summer-sale'));
        $this->assertFalse($pattern->isMatching('^summer$', 'summer-sale'));
        $this->assertFalse($pattern->isMatching('(', '('));
    }
}
