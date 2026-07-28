<?php
namespace AIStudio\Services;

/**
 * Minimal ModuleManager to track enabled/disabled modules and provide a
 * loading hook. This is intentionally small for Phase 1.
 */
final class ModuleManager
{
    private string $storagePath;
    private array $config;
    private array $state = [];
    private string $modulesPath = '';
    private array $discovered = [];

    public function __construct(string $storagePath, array $config = [])
    {
        $this->storagePath = rtrim($storagePath, "\\/");
        $this->config = $config;
        $this->loadState();
    }

    private function loadState(): void
    {
        $file = $this->storagePath . DIRECTORY_SEPARATOR . 'modules.json';
        if (!is_file($file)) {
            $this->state = ['modules' => []];
            return;
        }
        $data = json_decode(file_get_contents($file), true);
        $this->state = is_array($data) ? $data : ['modules' => []];
    }

    private function saveState(): void
    {
        $file = $this->storagePath . DIRECTORY_SEPARATOR . 'modules.json';
        @file_put_contents($file, json_encode($this->state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /** Discover modules under a path. Read module.json for metadata. */
    public function discoverModules(string $modulesPath): void
    {
        $this->modulesPath = rtrim($modulesPath, "\\/");
        if (!is_dir($this->modulesPath)) {
            return;
        }
        $dirs = glob($this->modulesPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
        foreach ($dirs as $d) {
            $name = basename($d);
            $metaFile = $d . DIRECTORY_SEPARATOR . 'module.json';
            $meta = ['name' => $name, 'version' => '0.0.0', 'dependencies' => []];
            if (is_file($metaFile)) {
                $raw = json_decode(file_get_contents($metaFile), true);
                if (is_array($raw)) {
                    $meta = array_merge($meta, $raw);
                }
            }
            $this->discovered[$name] = array_merge($meta, ['path' => $d]);
            // register known modules in state without enabling
            if (!isset($this->state['modules'][$name])) {
                $this->state['modules'][$name] = ['enabled' => false, 'meta' => $meta];
            }
        }
        // attempt to resolve load order
        $order = $this->resolveDependenciesOrder();
        // store discovery result
        $this->state['discovered_order'] = $order;
        $this->saveState();
    }

    /** Return discovered modules metadata. */
    public function getDiscovered(): array
    {
        return $this->discovered;
    }

    /** Topological sort to resolve dependencies. */
    private function resolveDependenciesOrder(): array
    {
        $graph = [];
        foreach ($this->discovered as $name => $meta) {
            $deps = $meta['dependencies'] ?? [];
            $graph[$name] = array_values($deps);
        }
        // Kahn's algorithm
        $inDegree = [];
        foreach ($graph as $n => $edges) {
            if (!isset($inDegree[$n])) $inDegree[$n] = 0;
            foreach ($edges as $m) {
                $inDegree[$m] = ($inDegree[$m] ?? 0) + 1;
            }
        }
        $queue = [];
        foreach ($graph as $n => $_) {
            if (empty($inDegree[$n])) $queue[] = $n;
        }
        $order = [];
        while (!empty($queue)) {
            $n = array_shift($queue);
            $order[] = $n;
            foreach ($graph[$n] as $m) {
                $inDegree[$m]--; 
                if ($inDegree[$m] === 0) $queue[] = $m;
            }
        }
        // if cycle or missing deps, append remaining
        foreach (array_keys($graph) as $n) {
            if (!in_array($n, $order, true)) $order[] = $n;
        }
        return $order;
    }

    public function registerModule(string $name, array $meta = []): void
    {
        $this->state['modules'][$name] = $this->state['modules'][$name] ?? ['enabled' => false, 'meta' => $meta];
        $this->saveState();
    }

    public function enableModule(string $name): void
    {
        $this->state['modules'][$name] = $this->state['modules'][$name] ?? ['enabled' => false, 'meta' => []];
        $this->state['modules'][$name]['enabled'] = true;
        $this->saveState();
    }

    public function disableModule(string $name): void
    {
        $this->state['modules'][$name] = $this->state['modules'][$name] ?? ['enabled' => false, 'meta' => []];
        $this->state['modules'][$name]['enabled'] = false;
        $this->saveState();
    }

    public function isEnabled(string $name): bool
    {
        return !empty($this->state['modules'][$name]['enabled']);
    }

    public function getModules(): array
    {
        return $this->state['modules'] ?? [];
    }

    public function getModuleMeta(string $name): array
    {
        return $this->discovered[$name] ?? ($this->state['modules'][$name]['meta'] ?? []);
    }

    public function installModule(string $name): bool
    {
        if (!isset($this->discovered[$name])) return false;
        // placeholder for install hooks: migrations, copying assets, etc.
        $this->state['modules'][$name] = $this->state['modules'][$name] ?? ['enabled' => false, 'meta' => $this->discovered[$name]];
        $this->state['modules'][$name]['installed_at'] = date('c');
        $this->saveState();
        return true;
    }

    public function uninstallModule(string $name): bool
    {
        if (isset($this->state['modules'][$name])) {
            // mark as uninstalled but keep discovered metadata
            unset($this->state['modules'][$name]);
            $this->saveState();
            return true;
        }
        return false;
    }

}
