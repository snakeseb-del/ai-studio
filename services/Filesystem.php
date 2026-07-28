<?php
namespace AIStudio\Services;

class Filesystem
{
    public function mkdir(string $path): bool
    {
        return @mkdir($path, 0755, true) || is_dir($path);
    }

    public function put(string $path, string $content): bool
    {
        $dir = dirname($path);
        if (!is_dir($dir)) $this->mkdir($dir);
        return (bool) @file_put_contents($path, $content);
    }
}
