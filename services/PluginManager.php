<?php
namespace AIStudio\Services;

class PluginManager
{
    private string $pluginsPath;
    private array $plugins = [];
    private ServiceContainer $c;

    public function __construct(string $pluginsPath, ServiceContainer $container)
    {
        $this->pluginsPath = rtrim($pluginsPath, "\\/");
        $this->c = $container;
        $this->discover();
    }

    private function discover(): void
    {
        if (!is_dir($this->pluginsPath)) return;
        $dirs = glob($this->pluginsPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
        foreach ($dirs as $d) {
            $metaFile = $d . DIRECTORY_SEPARATOR . 'plugin.json';
            $meta = ['name' => basename($d), 'version' => '0.0.0'];
            if (is_file($metaFile)) {
                $raw = json_decode(file_get_contents($metaFile), true);
                if (is_array($raw)) $meta = array_merge($meta, $raw);
            }
            $this->plugins[$meta['name']] = array_merge($meta, ['path' => $d, 'enabled' => false]);
        }
    }

    public function getPlugins(): array
    {
        return $this->plugins;
    }

    public function enable(string $name): bool
    {
        if (!isset($this->plugins[$name])) return false;
        $this->plugins[$name]['enabled'] = true;
        // trigger hook
        $this->c->get('event_dispatcher')->dispatch('PluginLoaded', new Event('PluginLoaded', ['name'=>$name]));
        return true;
    }

    public function disable(string $name): bool
    {
        if (!isset($this->plugins[$name])) return false;
        $this->plugins[$name]['enabled'] = false;
        return true;
    }
}
