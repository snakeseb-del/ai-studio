<?php
namespace AIStudio\Services\AI\Http;

class HttpClient
{
    public static function postJson(string $url, array $payload, array $headers = [], int $timeout = 60): array
    {
        $data = json_encode($payload);
        $defaultHeaders = [
            'Content-Type: application/json',
        ];
        foreach ($headers as $key => $value) {
            $defaultHeaders[] = sprintf('%s: %s', $key, $value);
        }

        if (!function_exists('curl_version')) {
            $httpsWrapperAvailable = in_array('https', stream_get_wrappers(), true);
            if (!$httpsWrapperAvailable) {
                $allowUrlFopen = ini_get('allow_url_fopen');
                $message = 'No HTTPS transport available in PHP. Enable the curl extension or configure OpenSSL/HTTPS stream wrapper.';
                if (!$allowUrlFopen) {
                    $message .= ' Also ensure allow_url_fopen is enabled.';
                }
                return [
                    'ok' => false,
                    'status' => 0,
                    'error' => $message,
                    'body' => null,
                    'response' => null,
                ];
            }
        }

        if (function_exists('curl_version')) {
            if (function_exists('set_time_limit')) {
                @set_time_limit(max(30, $timeout + 5));
            }
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $defaultHeaders);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_FAILONERROR, false);
            $body = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($body === false) {
                return [
                    'ok' => false,
                    'status' => $status ?: 0,
                    'error' => $error ?: 'HTTP request failed',
                    'body' => null,
                    'response' => null,
                ];
            }

            $response = json_decode($body, true);
            $ok = ($response !== null || $status === 204) && $status >= 200 && $status < 400;
            return [
                'ok' => $ok,
                'status' => $status,
                'error' => $response === null ? 'Invalid JSON response' : ($ok ? null : 'HTTP error ' . $status),
                'body' => $body,
                'response' => $response,
            ];
        }

        try {
            if (function_exists('set_time_limit')) {
                @set_time_limit(max(30, $timeout + 5));
            }
            if (!ini_get('allow_url_fopen')) {
                return [
                    'ok' => false,
                    'status' => 0,
                    'error' => 'allow_url_fopen is disabled in PHP, so HTTP requests cannot be performed using the fallback transport.',
                    'body' => null,
                    'response' => null,
                ];
            }
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => implode("\r\n", $defaultHeaders),
                    'content' => $data,
                    'timeout' => $timeout,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);
            $body = @file_get_contents($url, false, $context);
            $status = 0;
            $headers = self::getLastResponseHeaders();
            foreach ($headers as $headerLine) {
                if (preg_match('#^HTTP/.*\s(\d+)#i', $headerLine, $matches)) {
                    $status = (int)$matches[1];
                    break;
                }
            }
            $response = json_decode((string)$body, true);
            if ($response === null && $body !== false) {
                return [
                    'ok' => false,
                    'status' => $status,
                    'error' => 'Invalid JSON response',
                    'body' => $body,
                    'response' => null,
                ];
            }
            $ok = ($body !== false) && ($status >= 200 && $status < 400);
            return [
                'ok' => $ok,
                'status' => $status,
                'error' => $body === false ? 'HTTP request failed' : ($ok ? null : 'HTTP error ' . $status),
                'body' => $body,
                'response' => $response,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 0,
                'error' => $e->getMessage(),
                'body' => null,
                'response' => null,
            ];
        }
    }

    public static function getJson(string $url, array $headers = [], int $timeout = 30): array
    {
        $defaultHeaders = [];
        foreach ($headers as $key => $value) {
            $defaultHeaders[] = sprintf('%s: %s', $key, $value);
        }

        if (!function_exists('curl_version')) {
            $httpsWrapperAvailable = in_array('https', stream_get_wrappers(), true);
            if (!$httpsWrapperAvailable) {
                $allowUrlFopen = ini_get('allow_url_fopen');
                $message = 'No HTTPS transport available in PHP. Enable the curl extension or configure OpenSSL/HTTPS stream wrapper.';
                if (!$allowUrlFopen) {
                    $message .= ' Also ensure allow_url_fopen is enabled.';
                }
                return [
                    'ok' => false,
                    'status' => 0,
                    'error' => $message,
                    'body' => null,
                    'response' => null,
                ];
            }
        }

        if (function_exists('curl_version')) {
            if (function_exists('set_time_limit')) {
                @set_time_limit(max(30, $timeout + 5));
            }
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $defaultHeaders);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_FAILONERROR, false);
            $body = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($body === false) {
                return [
                    'ok' => false,
                    'status' => $status ?: 0,
                    'error' => $error ?: 'HTTP request failed',
                    'body' => null,
                    'response' => null,
                ];
            }

            $response = json_decode($body, true);
            return [
                'ok' => $response !== null || $status === 204,
                'status' => $status,
                'error' => $response === null ? 'Invalid JSON response' : null,
                'body' => $body,
                'response' => $response,
            ];
        }

        try {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => implode("\r\n", $defaultHeaders),
                    'timeout' => $timeout,
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);
            $body = @file_get_contents($url, false, $context);
            $status = 0;
            $headers = self::getLastResponseHeaders();
            foreach ($headers as $headerLine) {
                if (preg_match('#^HTTP/.*\s(\d+)#i', $headerLine, $matches)) {
                    $status = (int)$matches[1];
                    break;
                }
            }
            $response = json_decode((string)$body, true);
            if ($response === null && $body !== false) {
                return [
                    'ok' => false,
                    'status' => $status,
                    'error' => 'Invalid JSON response',
                    'body' => $body,
                    'response' => null,
                ];
            }
            return [
                'ok' => $body !== false,
                'status' => $status,
                'error' => $body === false ? 'HTTP request failed - unable to fetch URL via file_get_contents' : null,
                'body' => $body,
                'response' => $response,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status' => 0,
                'error' => $e->getMessage(),
                'body' => null,
                'response' => null,
            ];
        }
    }

    private static function getLastResponseHeaders(): array
    {
        if (function_exists('http_get_last_response_headers')) {
            $headers = @http_get_last_response_headers();
            return is_array($headers) ? $headers : [];
        }

        $headers = $GLOBALS['http_response_header'] ?? null;
        return is_array($headers) ? $headers : [];
    }
}
