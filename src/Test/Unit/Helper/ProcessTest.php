<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Test\Unit\Helper;

use Infrangible\PageCacheExtended\Helper\Process;
use Infrangible\PageCacheExtended\Model\Pattern;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Serialize\Serializer\Json;
use PHPUnit\Framework\TestCase;

/**
 * Tests how the rules are applied to a request.
 */
class ProcessTest extends TestCase
{
    /** Remembered rule for the parameter "campaign". */
    private const CAMPAIGN = [
        'type'      => 'param',
        'name'      => 'campaign',
        'pattern'   => '^summer$',
        'fpc_name'  => 'season',
        'fpc_value' => '1',
        'collect'   => '1'
    ];

    /**
     * A matching rule sets the marker, which is remembered if it should be.
     *
     * @return void
     */
    public function testParameter(): void
    {
        $this->assertSame(['season' => '1'], $this->process([self::CAMPAIGN], ['campaign' => 'summer']));
        $this->assertSame([], $this->process([self::CAMPAIGN], ['campaign' => 'winter']));
        $this->assertSame(['season' => '1'], $this->process([self::CAMPAIGN], [], ['season' => '1']));

        $notRemembered = array_merge(self::CAMPAIGN, ['collect' => '0']);

        $this->assertSame([], $this->process([$notRemembered], [], ['season' => '1']));
    }

    /**
     * Markers that no rule can set are ignored.
     *
     * @return void
     */
    public function testForeignMarkers(): void
    {
        $markers = ['other' => '1', 'season' => '2'];

        $this->assertSame([], $this->process([self::CAMPAIGN], [], $markers));
        $this->assertSame([], $this->process([self::CAMPAIGN], [], ['season' => ['1']]));
        $this->assertSame([], $this->process([], [], ['season' => '1']));
    }

    /**
     * The markers do not depend on the order in which they were set.
     *
     * @return void
     */
    public function testOrder(): void
    {
        $other = array_merge(self::CAMPAIGN, ['name' => 'app', 'pattern' => '.', 'fpc_name' => 'app']);

        $first = $this->process([self::CAMPAIGN, $other], ['app' => 'x'], ['season' => '1']);
        $second = $this->process([self::CAMPAIGN, $other], ['campaign' => 'summer'], ['app' => '1']);

        $this->assertSame(['app' => '1', 'season' => '1'], $first);
        $this->assertSame($first, $second);
    }

    /**
     * Lists in the URL, unknown types and incomplete rules set no markers.
     *
     * @return void
     */
    public function testUnusableValues(): void
    {
        $all = array_merge(self::CAMPAIGN, ['pattern' => '']);

        $this->assertSame([], $this->process([$all], ['campaign' => ['summer']]));
        $this->assertSame([], $this->process([array_merge($all, ['type' => 'other'])]));
        $this->assertSame([], $this->process([array_merge($all, ['fpc_name' => ''])]));
        $this->assertSame([], $this->process(['x']));
        $this->assertSame(['season' => '1'], $this->process([$all]));
    }

    /**
     * Returns the markers of a request.
     *
     * @param array $checks
     * @param array $params
     * @param array $data
     * @phpstan-param array<int, mixed> $checks
     * @phpstan-param array<string, mixed> $params
     * @phpstan-param array<string, mixed> $data
     *
     * @return array<string, string>
     */
    private function process(array $checks, array $params = [], array $data = []): array
    {
        $serializer = new Json();

        $scopeConfig = $this->createStub(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn($serializer->serialize($checks));

        $request = $this->createStub(Http::class);
        $request->method('getParam')->willReturnCallback(
            fn (string $name, mixed $default): mixed => $params[$name] ?? $default
        );

        return (new Process($serializer, $scopeConfig, $request, new Pattern()))->processChecks($data);
    }
}
