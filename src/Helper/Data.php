<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\PageCacheExtended\Helper;

use InvalidArgumentException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\Session\SessionManagerInterface;
use Magento\Framework\Stdlib\Cookie\CookieMetadataFactory;
use Magento\Framework\Stdlib\CookieManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Provides the markers of the visitor and remembers them in a cookie.
 */
class Data
{
    /** @var string */
    public const COOKIE_NAME = 'mage_fpc_extended';

    /** @var array<string, string>|null */
    private ?array $data = null;

    /** @var bool */
    private bool $hasCookie = false;

    /**
     * @param CookieManagerInterface $cookieManager
     * @param Json $serializer
     * @param CookieMetadataFactory $cookieMetadataFactory
     * @param SessionManagerInterface $sessionManager
     * @param Process $processHelper
     * @param LoggerInterface $logger
     */
    public function __construct(
        protected CookieManagerInterface $cookieManager,
        protected Json $serializer,
        protected CookieMetadataFactory $cookieMetadataFactory,
        protected SessionManagerInterface $sessionManager,
        protected Process $processHelper,
        protected LoggerInterface $logger
    ) {
    }

    /**
     * Returns the markers of the request.
     *
     * They are determined once: Magento looks up a page before the routing and stores it afterwards, when the request
     * can have more parameters.
     *
     * @return array<string, string>
     */
    public function getData(): array
    {
        if ($this->data === null) {
            $cookie = $this->cookieManager->getCookie(self::COOKIE_NAME);

            $this->hasCookie = $cookie !== null;
            $this->data = $this->processHelper->processChecks(is_string($cookie) ? $this->readCookie($cookie) : []);
        }

        return $this->data;
    }

    /**
     * Writes the cookie, or deletes it if there are no markers, once the page was looked up in the cache.
     *
     * @return void
     */
    public function sendCookie(): void
    {
        if ($this->data === null || (count($this->data) === 0 && ! $this->hasCookie)) {
            return;
        }

        $metadata = $this->cookieMetadataFactory->createPublicCookieMetadata();
        $metadata->setPath($this->sessionManager->getCookiePath());
        $metadata->setDomain($this->sessionManager->getCookieDomain());

        try {
            if (count($this->data) === 0) {
                $this->cookieManager->deleteCookie(self::COOKIE_NAME, $metadata);

                return;
            }

            $metadata->setDuration($this->sessionManager->getCookieLifetime());

            $this->cookieManager->setPublicCookie(
                self::COOKIE_NAME,
                rawurlencode((string)$this->serializer->serialize($this->data)),
                $metadata
            );
        } catch (LocalizedException $exception) {
            $this->logger->error($exception);
        }
    }

    /**
     * Reads the markers of the cookie, which visitors can change.
     *
     * @param string $cookie
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     */
    private function readCookie(string $cookie): array
    {
        try {
            // phpcs:ignore Magento2.Functions.DiscouragedFunction -- the value of the cookie is encoded
            $data = $this->serializer->unserialize(rawurldecode($cookie));
        } catch (InvalidArgumentException) {
            return [];
        }

        return is_array($data) ? $data : [];
    }
}
