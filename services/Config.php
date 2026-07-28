<?php
namespace AIStudio\Services;

/**
 * Lightweight configuration loader for AI Studio.
 */
final class Config
{
    public static function load(): array
    {
        $file = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
        if (is_file($file)) {
            $data = @include $file;
            if (is_array($data)) {
                return $data;
            }
        }
        return [];
    }

    public static function save(array $config): bool
    {
        $file = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'config.json';
        return (bool) @file_put_contents($file, json_encode($config, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
