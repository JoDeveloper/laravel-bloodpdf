<?php

declare(strict_types=1);

namespace JoDeveloper\LaravelPdf\Assets;

use JoDeveloper\LaravelPdf\RenderException;
use Psr\Http\Message\UriInterface;

/** @internal One HTTPS transport per route export. */
class RemoteAssets
{
    private const MAX_REQUESTS = 32;

    private const MAX_REDIRECTS = 3;

    private const PREFETCH_WINDOW = 8;

    private int $requests = 0;

    private int $remaining = PublicAssets::MAX_BYTES;

    private array $addresses = [];

    private ?int $deadline = null;

    /** @var \CurlShareHandle|resource|null */
    private $share = null;

    /** @var array<string, array{type: string, body: string, uri: UriInterface}|null|false> */
    private array $cache = [];

    /** @return array{type: string, body: string, uri: UriInterface}|null */
    public function fetch(UriInterface $uri, int $maxBytes, string $pageHost = ''): ?array
    {
        if (! $this->curlAvailable()) {
            return null;
        }

        $key = (string) $uri->withFragment('');
        if (array_key_exists($key, $this->cache)) {
            $cached = $this->cache[$key];
            if ($cached === false || ($cached !== null && strlen($cached['body']) > $maxBytes)) {
                throw new RenderException('A remote PDF asset exceeded its byte limit.');
            }

            return $cached;
        }

        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $uri = $uri->withFragment('');
            $host = strtolower($uri->getHost());
            if ($host === strtolower($pageHost) || ! $this->allowed($uri, $host)) {
                return null;
            }

            $this->deadline ??= hrtime(true) + 15_000_000_000;
            if (++$this->requests > self::MAX_REQUESTS || hrtime(true) >= $this->deadline) {
                throw new RenderException('Remote PDF assets exceeded the request or time budget.');
            }

            $ip = $this->addresses[$host] ??= $this->publicAddress($host);
            if ($ip === null) {
                return null;
            }

            $timeout = min(5000, intdiv($this->deadline - hrtime(true), 1_000_000));
            if ($timeout <= 0) {
                throw new RenderException('Remote PDF assets exceeded the time budget.');
            }
            $limit = min($maxBytes, $this->remaining);
            $response = $this->transfer($uri, $ip, $limit, $timeout);
            if ($response === null) {
                return null;
            }

            // Count redirect and error bodies against the download budget too.
            $size = strlen($response['body']);
            if ($size > $limit) {
                throw new RenderException('A remote PDF asset exceeded its byte limit.');
            }
            $this->remaining -= $size;

            if ($response['status'] >= 300 && $response['status'] < 400) {
                $uri = PublicAssets::resolve($uri, $response['location']);
                if ($uri === null) {
                    return null;
                }

                continue;
            }

            $type = strtolower(trim(explode(';', $response['type'], 2)[0]));
            if ($response['status'] !== 200 || $type === '' || $size === 0) {
                return null;
            }

            return ['type' => $type, 'body' => $response['body'], 'uri' => $uri];
        }

        return null;
    }

    /**
     * Fetch validated URLs in parallel and reuse the responses from later fetch() calls.
     *
     * @param  list<UriInterface>  $uris
     */
    public function prefetch(array $uris, int $maxBytes, string $pageHost = ''): void
    {
        if (! $this->curlAvailable() || ! function_exists('curl_multi_init') || $uris === []) {
            return;
        }

        $pending = [];
        foreach ($uris as $uri) {
            $uri = $uri->withFragment('');
            $key = (string) $uri;
            if (isset($pending[$key]) || array_key_exists($key, $this->cache)) {
                continue;
            }
            $host = strtolower($uri->getHost());
            if ($host === strtolower($pageHost) || ! $this->allowed($uri, $host)) {
                continue;
            }
            $pending[$key] = ['origin' => $key, 'uri' => $uri, 'hops' => 0];
        }
        if ($pending === []) {
            return;
        }

        $this->deadline ??= hrtime(true) + 15_000_000_000;
        $budget = min($maxBytes, $this->remaining);
        if ($budget <= 0) {
            return;
        }

        $multi = curl_multi_init();
        $handles = $handleSlots = $bodies = $tooLarge = [];
        $used = 0;
        $slot = 0;

        while ($pending !== [] || $handles !== []) {
            foreach (array_keys($pending) as $key) {
                if (count($handles) >= self::PREFETCH_WINDOW) {
                    break;
                }
                if ($this->requests >= self::MAX_REQUESTS || hrtime(true) >= $this->deadline) {
                    $pending = [];
                    break;
                }
                $job = $pending[$key];
                unset($pending[$key]);
                $uri = $job['uri'];
                $host = strtolower($uri->getHost());
                $ip = $this->addresses[$host] ??= $this->publicAddress($host);
                if ($ip === null) {
                    continue;
                }
                $timeout = min(5000, intdiv($this->deadline - hrtime(true), 1_000_000));
                if ($timeout <= 0) {
                    $pending = [];
                    break;
                }
                $this->requests++;
                $handle = curl_init((string) $uri);
                if ($handle === false) {
                    continue;
                }
                $index = $slot++;
                $bodies[$index] = '';
                $tooLarge[$index] = false;
                $write = static function ($curl, string $chunk) use (&$bodies, &$tooLarge, &$used, $index, $maxBytes, $budget): int {
                    $length = strlen($chunk);
                    if (strlen($bodies[$index]) + $length > $maxBytes || $used + $length > $budget) {
                        $tooLarge[$index] = true;

                        return 0;
                    }
                    $used += $length;
                    $bodies[$index] .= $chunk;

                    return $length;
                };
                if (! curl_setopt_array($handle, $this->curlOptions($uri, $ip, $timeout, $write))) {
                    curl_close($handle);
                    unset($bodies[$index], $tooLarge[$index]);

                    continue;
                }
                $handles[$index] = ['handle' => $handle, 'origin' => $job['origin'], 'uri' => $uri, 'hops' => $job['hops']];
                $handleSlots[is_object($handle) ? spl_object_id($handle) : (int) $handle] = $index;
                curl_multi_add_handle($multi, $handle);
            }
            if ($handles === []) {
                break;
            }

            $status = curl_multi_exec($multi, $running);
            if ($status === CURLM_CALL_MULTI_PERFORM) {
                continue;
            }
            while (($info = curl_multi_info_read($multi)) !== false) {
                $handle = $info['handle'];
                $handleId = is_object($handle) ? spl_object_id($handle) : (int) $handle;
                if (! isset($handleSlots[$handleId])) {
                    curl_multi_remove_handle($multi, $handle);
                    curl_close($handle);

                    continue;
                }
                $index = $handleSlots[$handleId];
                unset($handleSlots[$handleId]);
                $entry = $handles[$index];
                unset($handles[$index]);
                $body = $bodies[$index];
                $failed = $tooLarge[$index];
                unset($bodies[$index], $tooLarge[$index]);
                $code = $info['result'] === CURLE_OK ? (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE) : 0;
                $type = (string) curl_getinfo($handle, CURLINFO_CONTENT_TYPE);
                $location = (string) curl_getinfo($handle, CURLINFO_REDIRECT_URL);
                curl_multi_remove_handle($multi, $handle);
                curl_close($handle);

                if ($failed) {
                    $this->cache[$entry['origin']] = false;

                    continue;
                }
                $size = strlen($body);
                $this->remaining -= $size;

                if ($code >= 300 && $code < 400) {
                    $next = PublicAssets::resolve($entry['uri'], $location);
                    if ($next === null || $entry['hops'] >= self::MAX_REDIRECTS) {
                        $this->cache[$entry['origin']] = null;

                        continue;
                    }
                    $next = $next->withFragment('');
                    $host = strtolower($next->getHost());
                    if ($host === strtolower($pageHost) || ! $this->allowed($next, $host)) {
                        $this->cache[$entry['origin']] = null;

                        continue;
                    }
                    $pending[$entry['origin']] = ['origin' => $entry['origin'], 'uri' => $next, 'hops' => $entry['hops'] + 1];

                    continue;
                }

                $type = strtolower(trim(explode(';', $type, 2)[0]));
                if ($code !== 200 || $type === '' || $size === 0) {
                    $this->cache[$entry['origin']] = null;
                } else {
                    $this->cache[$entry['origin']] = ['type' => $type, 'body' => $body, 'uri' => $entry['uri']];
                }
            }
            if ($running > 0 && $handles !== []) {
                curl_multi_select($multi, 0.05);
            }
        }
        curl_multi_close($multi);
    }

    private function allowed(UriInterface $uri, string $host): bool
    {
        if ($uri->getScheme() !== 'https' || ! in_array($uri->getPort(), [null, 443], true)
            || $uri->getUserInfo() !== '' || ! preg_match('/\.[a-z][a-z0-9-]*$/D', $host)
            || ! filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return false;
        }

        $hosts = config('bloodpdf.remote_asset_hosts');
        if (is_array($hosts)) {
            foreach ($hosts as $candidate) {
                if (is_string($candidate) && strtolower($candidate) === $host) {
                    return true;
                }
            }
        }

        return false;
    }

    private function publicAddress(string $host): ?string
    {
        $ip = null;
        $ipv6 = null;
        foreach ($this->lookupAddresses($host) as $address) {
            // Reject mixed answers, multicast and transition mechanisms such as 6to4.
            if (! filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)) {
                return null;
            }
            $packed = inet_pton($address);
            if (strlen($packed) === 4) {
                if (ord($packed[0]) >= 224) {
                    return null;
                }
                $ip ??= $address;
            } elseif ((ord($packed[0]) & 0xE0) !== 0x20 || str_starts_with($packed, "\x20\x02")
                || str_starts_with($packed, "\x20\x01\x00\x00")) {
                return null;
            } else {
                $ipv6 ??= $address;
            }
        }

        return $ip ?? $ipv6;
    }

    protected function curlAvailable(): bool
    {
        return extension_loaded('curl') && function_exists('dns_get_record');
    }

    /** @return list<string> */
    protected function lookupAddresses(string $host): array
    {
        $records = @dns_get_record($host, DNS_A | DNS_AAAA) ?: [];

        return array_merge(array_column($records, 'ip'), array_column($records, 'ipv6'));
    }

    /** @return array{status: int, type: string, location: string, body: string}|null */
    protected function transfer(UriInterface $uri, string $ip, int $maxBytes, int $timeoutMs): ?array
    {
        $handle = curl_init((string) $uri);
        if ($handle === false) {
            return null;
        }

        $body = '';
        $tooLarge = false;
        $write = static function ($curl, string $chunk) use (&$body, &$tooLarge, $maxBytes): int {
            if (strlen($body) + strlen($chunk) > $maxBytes) {
                $tooLarge = true;

                return 0;
            }
            $body .= $chunk;

            return strlen($chunk);
        };
        $options = $this->curlOptions($uri, $ip, $timeoutMs, $write);
        if (! curl_setopt_array($handle, $options)) {
            return null;
        }
        $success = curl_exec($handle);
        if ($tooLarge) {
            throw new RenderException('A remote PDF asset exceeded its byte limit.');
        }

        return [
            'status' => $success === false ? 0 : (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE),
            'type' => (string) curl_getinfo($handle, CURLINFO_CONTENT_TYPE),
            'location' => (string) curl_getinfo($handle, CURLINFO_REDIRECT_URL),
            'body' => $body,
        ];
    }

    /** @param callable(mixed, string): int $write */
    private function curlOptions(UriInterface $uri, string $ip, int $timeoutMs, callable $write): array
    {
        $pinnedIp = str_contains($ip, ':') ? '['.$ip.']' : $ip;
        // Pin the validated address and recheck each redirect ourselves. Handles
        // share one connection cache, so a reused host skips new TCP/TLS handshakes.
        $options = [
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROXY => '',
            CURLOPT_RESOLVE => [$uri->getHost().':443:'.$pinnedIp],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_ENCODING => '',
            CURLOPT_TIMEOUT_MS => $timeoutMs,
            CURLOPT_NOSIGNAL => true,
            CURLOPT_USERAGENT => 'Laravel-BloodPDF',
            CURLOPT_WRITEFUNCTION => $write,
        ];
        if (defined('CURLOPT_PROTOCOLS_STR')) {
            $options[CURLOPT_PROTOCOLS_STR] = 'https';
        } else {
            $options[CURLOPT_PROTOCOLS] = CURLPROTO_HTTPS;
        }
        if (($share = $this->connectionShare()) !== null) {
            $options[CURLOPT_SHARE] = $share;
        }

        return $options;
    }

    /** @return \CurlShareHandle|resource|null */
    private function connectionShare()
    {
        if ($this->share === null && function_exists('curl_share_init')
            && defined('CURLOPT_SHARE') && defined('CURLSHOPT_SHARE') && defined('CURL_LOCK_DATA_CONNECT')) {
            $share = curl_share_init();
            if ($share !== false && curl_share_setopt($share, CURLSHOPT_SHARE, CURL_LOCK_DATA_CONNECT)) {
                $this->share = $share;
            }
        }

        return $this->share;
    }

    public function __destruct()
    {
        if ($this->share !== null) {
            curl_share_close($this->share);
            $this->share = null;
        }
    }
}
