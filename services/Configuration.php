<?php
namespace AIStudio\Services;

class Configuration
{
    private array $defaults = [];

    public function __construct(array $defaults = [])
    {
        $this->defaults = $defaults;
    }

    public function merge(array $global, array $module = [], array $plugin = []): array
    {
        // priority: plugin > module > global > defaults
        $cfg = $this->defaults;
        $cfg = array_replace_recursive($cfg, $global);
        $cfg = array_replace_recursive($cfg, $module);
        $cfg = array_replace_recursive($cfg, $plugin);
        return $cfg;
    }
}
