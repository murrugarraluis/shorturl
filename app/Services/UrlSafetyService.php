<?php

namespace App\Services;

use App\Exceptions\UnsafeUrlException;

class UrlSafetyService
{
    private array $blockedDomains = ['localhost', '127.0.0.1', 'example-malware.com'];

    private array $blockedExtensions = ['.exe', '.bat', '.cmd', '.js'];

    public function __construct() {}

    /**
     * @throws UnsafeUrlException
     */
    public function validateOrFail(string $url): void
    {
        $this->validateFormat($url);
        $this->validatePrivateIp($url);
        $this->validateBlockedDomain($url);
        $this->validateBlockedExtension($url);
    }

    /**
     * @throws UnsafeUrlException
     */
    private function validateFormat(string $url): void
    {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            throw new UnsafeUrlException(__('shortener.error_invalid_url'));
        }
    }

    /**
     * @throws UnsafeUrlException
     */
    private function validatePrivateIp(string $url): void
    {
        $host = parse_url($url, PHP_URL_HOST);
        $ip = gethostbyname($host);

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            throw new UnsafeUrlException(__('shortener.error_private_ip'));
        }
    }

    /**
     * @throws UnsafeUrlException
     */
    private function validateBlockedDomain(string $url): void
    {
        $host = parse_url($url, PHP_URL_HOST);
        if (in_array($host, $this->blockedDomains)) {
            throw new UnsafeUrlException(__('shortener.error_blocked_domain'));
        }
    }

    /**
     * @throws UnsafeUrlException
     */
    private function validateBlockedExtension(string $url): void
    {
        foreach ($this->blockedExtensions as $ext) {
            if (str_ends_with(strtolower($url), $ext)) {
                throw new UnsafeUrlException(__('shortener.error_blocked_extension'));
            }
        }
    }
}
