<?php
namespace AIStudio\Services;

class CacheManager
{
    private string $cachePath;

    public function __construct(string $cachePath)
    {
        $this->cachePath = rtrim($cachePath, "\\/");
        if (!is_dir($this->cachePath)) @mkdir($this->cachePath, 0755, true);
    }

    public function set(string $key, $value, int $ttl = 3600): void
    {
        $data = ['value' => $value, 'expires' => time() + $ttl];
        @file_put_contents($this->cachePath . DIRECTORY_SEPARATOR . sha1($key) . '.cache', serialize($data));
    }

    public function get(string $key)
    {
        $f = $this->cachePath . DIRECTORY_SEPARATOR . sha1($key) . '.cache';
        if (!is_file($f)) return null;
        $raw = @file_get_contents($f);
        $data = @unserialize($raw);
        if (!is_array($data) || ($data['expires'] ?? 0) < time()) {
            @unlink($f);
            return null;
        }
        return $data['value'];
    }

    public function invalidate(string $key): void
    {
        $f = $this->cachePath . DIRECTORY_SEPARATOR . sha1($key) . '.cache';
        if (is_file($f)) @unlink($f);
    }
}
