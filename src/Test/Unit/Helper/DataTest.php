<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Test\Unit\Helper;

use Infrangible\PageCacheExtended\Helper\Data;
use Infrangible\PageCacheExtended\Helper\Process;
use Infrangible\PageCacheExtended\Plugin\Framework\App\PageCache\Identifier;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Session\SessionManagerInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\Cookie\PublicCookieMetadata;
use Magento\Framework\Stdlib\CookieManagerInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use stdClass;

/**
 * Tests the cookie of the markers and the key of the pages.
 */
class DataTest extends TestCase
{
    /**
     * Without markers and cookie, the key stays the one of Magento and no cookie is sent.
     *
     * @return void
     * @throws Exception
     */
    public function testNoMarkers(): void
    {
        $data = $this->createData(null, [], 0, 0);

        $this->assertSame('key', (new Identifier($data, new Json()))->afterGetValue(new stdClass(), 'key'));

        $data->sendCookie();
    }

    /**
     * Markers change the key and are written to the cookie.
     *
     * @return void
     * @throws Exception
     */
    public function testMarkers(): void
    {
        $data = $this->createData(null, ['season' => '1'], 1, 0);
        $plugin = new Identifier($data, new Json());

        $this->assertNotSame('key', $plugin->afterGetValue(new stdClass(), 'key'));
        $this->assertSame(
            $plugin->afterGetValue(new stdClass(), 'key'),
            $plugin->afterGetValue(new stdClass(), 'key')
        );

        $data->sendCookie();
    }

    /**
     * A cookie without valid markers is deleted.
     *
     * @return void
     * @throws Exception
     */
    public function testUnusableCookie(): void
    {
        $data = $this->createData('{broken', [], 0, 1);

        $this->assertSame([], $data->getData());

        $data->sendCookie();
    }

    /**
     * No cookie is sent if the page was not looked up in the cache.
     *
     * @return void
     * @throws Exception
     */
    public function testNotLookedUp(): void
    {
        $this->createData('{}', ['season' => '1'], 0, 0)->sendCookie();
    }

    /**
     * Creates the helper with a cookie and the markers of the rules.
     *
     * @param string|null $cookie
     * @param array $markers
     * @param int $written
     * @param int $deleted
     * @phpstan-param array<string, string> $markers
     *
     * @return Data
     * @throws Exception
     */
    private function createData(?string $cookie, array $markers, int $written, int $deleted): Data
    {
        $cookieManager = $this->createMock(CookieManagerInterface::class);
        $cookieManager->method('getCookie')->willReturn($cookie);
        $cookieManager->expects($this->exactly($written))->method('setPublicCookie');
        $cookieManager->expects($this->exactly($deleted))->method('deleteCookie');

        $metadataFactory = $this->createStub(CookieMetadataFactory::class);
        $metadataFactory->method('createPublicCookieMetadata')->willReturn(new PublicCookieMetadata());

        $process = $this->createStub(Process::class);
        $process->method('processChecks')->willReturn($markers);

        return new Data(
            $cookieManager,
            new Json(),
            $metadataFactory,
            $this->createStub(SessionManagerInterface::class),
            $process,
            $this->createStub(LoggerInterface::class)
        );
    }
}
