<?php
namespace AIStudio\Modules\Dashboard;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private ServiceContainer $container;
    private string $cachePath;
    private string $logFile;
    private string $modulesPath;
    private string $configFile;
    private string $preferencesFile;

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->cachePath = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'cache';
        $this->logFile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ai_studio.log';
        $this->modulesPath = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules';
        $this->configFile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
        $this->preferencesFile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'dashboard-widget-preferences.json';
    }

    public function getInstalledModules(): array
    {
        $moduleManager = $this->container->get('module_manager');
        $modules = [];
        foreach ($moduleManager->getModules() as $name => $meta) {
            $modules[] = [
                'name' => $name,
                'version' => $meta['meta']['version'] ?? '0.0.0',
                'enabled' => !empty($meta['enabled']),
                'description' => $meta['meta']['description'] ?? '',
                'installed_at' => $meta['installed_at'] ?? null,
            ];
        }
        return $modules;
    }

    public function getPlugins(): array
    {
        $pluginManager = $this->container->get('plugin_manager');
        $plugins = [];
        foreach ($pluginManager->getPlugins() as $name => $plugin) {
            $plugins[] = [
                'name' => $plugin['name'] ?? $name,
                'version' => $plugin['version'] ?? '0.0.0',
                'enabled' => !empty($plugin['enabled']),
                'path' => $plugin['path'] ?? '',
            ];
        }
        return $plugins;
    }

    public function getSystemStatus(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'os_family' => PHP_OS_FAMILY,
            'memory_limit' => ini_get('memory_limit') ?: 'unknown',
            'timezone' => date_default_timezone_get(),
            'storage_path' => AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage',
            'logger_file' => $this->logFile,
            'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? '',
            'extensions' => array_values(array_slice(get_loaded_extensions(), 0, 40)),
            'version' => defined('AI_STUDIO_VERSION') ? AI_STUDIO_VERSION : 'unknown',
        ];
    }

    public function getServiceStates(): array
    {
        $services = [
            'module_manager' => $this->container->has('module_manager'),
            'plugin_manager' => $this->container->has('plugin_manager'),
            'event_dispatcher' => $this->container->has('event_dispatcher'),
            'router_manager' => $this->container->has('router_manager'),
            'logger' => $this->container->has('logger'),
            'cache' => $this->container->has('cache'),
            'configuration' => $this->container->has('configuration'),
            'hook_manager' => $this->container->has('hook_manager'),
            'asset_manager' => $this->container->has('asset_manager'),
        ];

        return array_map(fn($available) => $available ? 'active' : 'missing', $services);
    }

    public function getRoutes(): array
    {
        if (!$this->container->has('router_manager')) {
            return [];
        }
        $router = $this->container->get('router_manager');
        return $router->getRoutes();
    }

    public function getAssets(): array
    {
        $assets = [];
        $total = 0;
        if (is_dir($this->modulesPath)) {
            $dirs = glob($this->modulesPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
            foreach ($dirs as $moduleDir) {
                $assetDir = $moduleDir . DIRECTORY_SEPARATOR . 'Assets';
                if (!is_dir($assetDir)) {
                    continue;
                }
                $moduleAssets = [];
                $cssFiles = glob($assetDir . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . '*.css') ?: [];
                $jsFiles = glob($assetDir . DIRECTORY_SEPARATOR . 'js' . DIRECTORY_SEPARATOR . '*.js') ?: [];
                $moduleAssets['css'] = array_values(array_map(fn($file) => str_replace(AI_STUDIO_PATH, '', $file), $cssFiles));
                $moduleAssets['js'] = array_values(array_map(fn($file) => str_replace(AI_STUDIO_PATH, '', $file), $jsFiles));
                $moduleAssets['count'] = count($cssFiles) + count($jsFiles);
                $assets[basename($moduleDir)] = $moduleAssets;
                $total += $moduleAssets['count'];
            }
        }
        return ['modules' => $assets, 'count' => $total];
    }

    public function getCacheInfo(): array
    {
        $info = [
            'enabled' => $this->container->has('cache'),
            'files' => 0,
            'size_bytes' => 0,
        ];
        if ($this->container->has('cache')) {
            $cacheDir = $this->cachePath;
            if (is_dir($cacheDir)) {
                $files = glob($cacheDir . DIRECTORY_SEPARATOR . '*.cache') ?: [];
                $info['files'] = count($files);
                foreach ($files as $file) {
                    $info['size_bytes'] += filesize($file) ?: 0;
                }
            }
        }
        return $info;
    }

    public function getConfiguration(): array
    {
        $config = [];
        if (is_file($this->configFile)) {
            $raw = include $this->configFile;
            if (is_array($raw)) {
                $config = $raw;
            }
        }
        return [
            'source' => $this->configFile,
            'count' => count($config),
            'data' => array_slice($config, 0, 20),
        ];
    }

    public function getStorageInfo(): array
    {
        $storageDir = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage';
        $fileCount = 0;
        $totalSize = 0;
        if (is_dir($storageDir)) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($storageDir, \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                $fileCount++;
                $totalSize += $file->getSize();
            }
        }
        return [
            'path' => $storageDir,
            'files' => $fileCount,
            'size_bytes' => $totalSize,
            'free_space' => disk_free_space($storageDir) ?: 0,
            'total_space' => disk_total_space($storageDir) ?: 0,
        ];
    }

    public function getHooks(): array
    {
        if (!$this->container->has('hook_manager')) {
            return [];
        }
        $hookManager = $this->container->get('hook_manager');
        if (method_exists($hookManager, 'getRegisteredHooks')) {
            return $hookManager->getRegisteredHooks();
        }
        return [];
    }

    public function getWidgetDefaults(): array
    {
        return [
            ['id' => 'overview', 'label' => 'Vue d\'ensemble', 'visible' => true],
            ['id' => 'system', 'label' => 'Santé du système', 'visible' => true],
            ['id' => 'modules', 'label' => 'Modules', 'visible' => true],
            ['id' => 'plugins', 'label' => 'Plugins', 'visible' => true],
            ['id' => 'services', 'label' => 'Services', 'visible' => true],
            ['id' => 'routes', 'label' => 'Routes', 'visible' => true],
            ['id' => 'assets', 'label' => 'Assets', 'visible' => true],
            ['id' => 'hooks', 'label' => 'Hooks', 'visible' => true],
            ['id' => 'events', 'label' => 'Évènements', 'visible' => true],
            ['id' => 'logs', 'label' => 'Logs', 'visible' => true],
            ['id' => 'cache', 'label' => 'Cache', 'visible' => true],
            ['id' => 'configuration', 'label' => 'Configuration', 'visible' => true],
            ['id' => 'sdk', 'label' => 'SDK', 'visible' => true],
            ['id' => 'cli', 'label' => 'CLI', 'visible' => true],
            ['id' => 'version', 'label' => 'Version', 'visible' => true],
            ['id' => 'activities', 'label' => 'Activité récente', 'visible' => true],
            ['id' => 'statistics', 'label' => 'Statistiques', 'visible' => true],
        ];
    }

    public function getWidgetPreferences(): array
    {
        $defaults = array_column($this->getWidgetDefaults(), null, 'id');
        if (!is_file($this->preferencesFile)) {
            return array_values($defaults);
        }
        $raw = @file_get_contents($this->preferencesFile);
        $saved = json_decode($raw, true);
        if (!is_array($saved)) {
            return array_values($defaults);
        }
        foreach ($defaults as $id => $widget) {
            if (isset($saved[$id]) && is_array($saved[$id])) {
                $defaults[$id] = array_merge($defaults[$id], $saved[$id]);
            }
        }
        return array_values($defaults);
    }

    public function saveWidgetPreferences(array $preferences): bool
    {
        @file_put_contents($this->preferencesFile, json_encode($preferences, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return true;
    }

    public function getOverview(): array
    {
        $moduleManager = $this->container->get('module_manager');
        $enabled = array_filter($moduleManager->getModules(), function ($item) {
            return !empty($item['enabled']);
        });

        return [
            'modules_total' => count($moduleManager->getDiscovered()),
            'modules_enabled' => count($enabled),
            'plugins_total' => count($this->getPlugins()),
            'active_module' => 'dashboard',
            'last_updated' => date('Y-m-d H:i:s'),
        ];
    }

    public function getQuickActions(): array
    {
        return [
            ['label' => 'Créer un module', 'command' => 'php cli.php create:module <nom>'],
            ['label' => 'Créer un plugin', 'command' => 'php cli.php create:plugin <nom>'],
            ['label' => 'Créer un service', 'command' => 'php cli.php create:service <Nom>'],
            ['label' => 'Créer un contrôleur', 'command' => 'php cli.php create:controller <Nom>'],
            ['label' => 'Créer une vue', 'command' => 'php cli.php create:view <nom>'],
            ['label' => 'Créer une API', 'command' => 'php cli.php create:api <nom>'],
            ['label' => 'Créer un test', 'command' => 'php cli.php create:test <Nom>'],
            ['label' => 'Créer une route', 'command' => 'php cli.php create:route <nom>'],
        ];
    }

    public function getSdkInfo(): array
    {
        // Provide minimal SDK info; real implementation may query installed SDKs
        return [
            'installed' => false,
            'name' => null,
            'version' => null,
            'path' => null,
        ];
    }

    public function getCliCommands(): array
    {
        $items = $this->getQuickActions();
        $commands = [];
        foreach ($items as $it) {
            $commands[] = [
                'label' => $it['label'] ?? '',
                'command' => $it['command'] ?? $it['help'] ?? '',
            ];
        }
        return $commands;
    }

    public function getShortcuts(): array
    {
        return [
            ['label' => 'Dashboard', 'path' => '/ai-studio/dashboard'],
            ['label' => 'System Health', 'path' => '/ai-studio/dashboard/system-health'],
            ['label' => 'Activity Monitor', 'path' => '/ai-studio/dashboard/activity-monitor'],
            ['label' => 'Statistics', 'path' => '/ai-studio/dashboard/statistics'],
            ['label' => 'Quick Actions', 'path' => '/ai-studio/dashboard/quick-actions'],
            ['label' => 'Recent Projects', 'path' => '/ai-studio/dashboard/recent-projects'],
            ['label' => 'Notifications', 'path' => '/ai-studio/dashboard/notifications'],
        ];
    }

    public function getRecentProjects(): array
    {
        $file = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'recent-projects.json';
        if (is_file($file)) {
            $raw = json_decode(file_get_contents($file), true);
            if (is_array($raw)) {
                return $raw;
            }
        }
        return [
            ['name' => 'AI Studio Admin', 'path' => '/var/www/admin', 'last_used' => date('Y-m-d H:i:s', strtotime('-1 day'))],
            ['name' => 'Studio Builder', 'path' => '/var/www/studio-builder', 'last_used' => date('Y-m-d H:i:s', strtotime('-2 days'))],
            ['name' => 'Prompt Workshop', 'path' => '/var/www/prompt-workshop', 'last_used' => date('Y-m-d H:i:s', strtotime('-5 days'))],
        ];
    }

    public function getNotifications(): array
    {
        $summary = ['errors' => 0, 'warnings' => 0, 'infos' => 0, 'success' => 0, 'samples' => []];
        if (!is_file($this->logFile)) {
            return $summary;
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            if (stripos($line, '[ERROR]') !== false || stripos($line, '[CRITICAL]') !== false) {
                $summary['errors']++;
                if (count($summary['samples']) < 5) {
                    $summary['samples'][] = ['type' => 'error', 'message' => $line];
                }
                continue;
            }
            if (stripos($line, '[WARN]') !== false || stripos($line, '[WARNING]') !== false) {
                $summary['warnings']++;
                if (count($summary['samples']) < 5) {
                    $summary['samples'][] = ['type' => 'warning', 'message' => $line];
                }
                continue;
            }
            if (stripos($line, '[SUCCESS]') !== false) {
                $summary['success']++;
                if (count($summary['samples']) < 5) {
                    $summary['samples'][] = ['type' => 'success', 'message' => $line];
                }
                continue;
            }
            if (stripos($line, '[INFO]') !== false) {
                $summary['infos']++;
                if (count($summary['samples']) < 5) {
                    $summary['samples'][] = ['type' => 'info', 'message' => $line];
                }
                continue;
            }
        }
        return $summary;
    }

    public function getRecentEvents(int $limit = 10): array
    {
        return $this->loadLogLines($limit, ['INFO', 'DEBUG']);
    }

    public function getRecentErrors(int $limit = 10): array
    {
        return $this->loadLogLines($limit, ['ERROR', 'CRITICAL', 'WARN', 'WARNING']);
    }

    public function getRecentActivities(int $limit = 8): array
    {
        $events = $this->getRecentEvents($limit);
        $activities = [];
        foreach ($events as $line) {
            $activities[] = ['label' => trim($line), 'when' => date('Y-m-d H:i:s')];
        }
        if (empty($activities)) {
            $activities[] = ['label' => 'Aucune activité récente', 'when' => date('Y-m-d H:i:s')];
        }
        return $activities;
    }

    public function getLogsTail(int $lineCount = 40): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        return array_slice($lines, -$lineCount);
    }

    public function getStatistics(): array
    {
        $routes = $this->getRoutes();
        $assets = $this->getAssets();
        $logLines = file_exists($this->logFile) ? count(file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: []) : 0;
        $hookCount = count($this->getHooks());
        $templates = $this->countTemplateFiles();
        $tests = $this->countTestFiles();

        return [
            'modules' => count($this->getInstalledModules()),
            'plugins' => count($this->getPlugins()),
            'services' => count(array_filter($this->getServiceStates(), fn($value) => $value === 'active')),
            'routes' => count($routes),
            'assets' => $assets['count'],
            'events' => $logLines,
            'hooks' => $hookCount,
            'templates' => $templates,
            'tests' => $tests,
        ];
    }

    public function getGlobalStatus(): string
    {
        $errors = $this->getRecentErrors(1);
        if (!empty($errors)) {
            return 'attention';
        }
        return 'healthy';
    }

    private function loadLogLines(int $limit, array $levels = []): array
    {
        if (!is_file($this->logFile)) {
            return [];
        }
        $lines = file($this->logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        if (empty($levels)) {
            return array_slice($lines, -$limit);
        }
        $matched = array_filter($lines, function ($line) use ($levels) {
            foreach ($levels as $level) {
                if (stripos($line, "[{$level}]") !== false) {
                    return true;
                }
            }
            return false;
        });
        return array_slice(array_reverse($matched), 0, $limit);
    }

    private function countTemplateFiles(): int
    {
        $count = 0;
        if (is_dir($this->modulesPath)) {
            $dirs = glob($this->modulesPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
            foreach ($dirs as $moduleDir) {
                $viewDir = $moduleDir . DIRECTORY_SEPARATOR . 'Views';
                if (is_dir($viewDir)) {
                    $files = glob($viewDir . DIRECTORY_SEPARATOR . '*.{php,html}', GLOB_BRACE) ?: [];
                    $count += count($files);
                }
            }
        }
        return $count;
    }

    private function countTestFiles(): int
    {
        $count = 0;
        if (is_dir($this->modulesPath)) {
            $dirs = glob($this->modulesPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
            foreach ($dirs as $moduleDir) {
                $testDir = $moduleDir . DIRECTORY_SEPARATOR . 'Tests';
                if (is_dir($testDir)) {
                    $files = glob($testDir . DIRECTORY_SEPARATOR . '*.{php}', GLOB_BRACE) ?: [];
                    $count += count($files);
                }
            }
        }
        return $count;
    }
}
