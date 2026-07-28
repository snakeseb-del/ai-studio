<?php
namespace AIStudio\Services;

class VersionManager
{
    public function parseModuleMeta(string $modulePath): array
    {
        $metaFile = rtrim($modulePath, "\\/") . DIRECTORY_SEPARATOR . 'module.json';
        $meta = ['name' => basename($modulePath), 'version' => '0.0.0'];
        if (is_file($metaFile)) {
            $raw = json_decode(file_get_contents($metaFile), true);
            if (is_array($raw)) $meta = array_merge($meta, $raw);
        }
        return $meta;
    }
}
