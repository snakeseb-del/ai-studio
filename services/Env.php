<?php
namespace AIStudio\Services;

class Env
{
    private static array $values = [];
    private static bool $loaded = false;

    public static function load(string $path = __DIR__ . '/../.env'): array
    {
        if (self::$loaded) {
            return self::$values;
        }

        self::$values = [];
        if (!is_file($path)) {
            self::$loaded = true;
            return self::$values;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $delimiterPos = strpos($line, '=');
            if ($delimiterPos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $delimiterPos));
            $value = trim(substr($line, $delimiterPos + 1));

            if ($key === '') {
                continue;
            }

            if (preg_match('/^(["\'])(.*)\1$/', $value, $matches)) {
                $value = $matches[2];
            }

            self::$values[$key] = $value;
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        self::$loaded = true;
        return self::$values;
    }

    public static function get(string $key, $default = null)
    {
        self::load();

        if (array_key_exists($key, self::$values)) {
            return self::$values[$key];
        }

        $value = getenv($key);
        if ($value !== false) {
            return $value;
        }

        return $default;
    }
}
