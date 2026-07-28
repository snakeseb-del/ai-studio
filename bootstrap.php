<?php
/**
 * AI Development Studio - bootstrap
 * Registers a lightweight autoloader and core services.
 * This file is intentionally non-invasive and only affects the
 * `ai-development-studio/` folder. It does not modify the host project.
 */

if (defined('AI_STUDIO_BOOTSTRAPPED')) {
    return;
}
define('AI_STUDIO_BOOTSTRAPPED', true);
define('AI_STUDIO_PATH', __DIR__);

// Start PHP session if not already started
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Simple PSR-like autoloader for AIStudio\ namespace
spl_autoload_register(function ($class) {
    $class = ltrim($class, '\\');
    $prefix = 'AIStudio\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = preg_replace('/^\\\\+/', '', substr($class, strlen($prefix)));
    $parts = explode('\\', $relative);
    $mapping = [
        'services' => 'services',
        'controllers' => 'controllers',
        'models' => 'models',
        'modules' => 'modules',
    ];
    $base = AI_STUDIO_PATH;
    if (!empty($parts) && isset($mapping[strtolower($parts[0])])) {
        $base = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . $mapping[strtolower($parts[0])];
        array_shift($parts);
    }

    $normalizeSegment = function (string $segment): string {
        return strtolower(preg_replace('/[^a-z0-9]+/i', '', $segment));
    };

    $resolveSegments = function (string $base, array $segments) use ($normalizeSegment): ?string {
        $current = rtrim($base, "\\/");
        $count = count($segments);
        foreach ($segments as $idx => $segment) {
            if ($idx === $count - 1) {
                // Last segment is the filename
                $entries = @scandir($current);
                if (!is_array($entries)) {
                    return null;
                }
                $normalizedSegment = $normalizeSegment($segment);
                $found = null;
                foreach ($entries as $entry) {
                    if ($entry === '.' || $entry === '..') {
                        continue;
                    }
                    if (!is_file($current . DIRECTORY_SEPARATOR . $entry)) {
                        continue;
                    }
                    $name = pathinfo($entry, PATHINFO_FILENAME);
                    if (strcasecmp($name, $segment) === 0 || $normalizeSegment($name) === $normalizedSegment) {
                        $found = $entry;
                        break;
                    }
                }
                if ($found === null) {
                    return null;
                }
                return $current . DIRECTORY_SEPARATOR . $found;
            }
            if (!is_dir($current)) {
                return null;
            }
            $entries = @scandir($current);
            if (!is_array($entries)) {
                return null;
            }
            $normalizedSegment = $normalizeSegment($segment);
            $found = null;
            foreach ($entries as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                if (strcasecmp($entry, $segment) === 0 || $normalizeSegment($entry) === $normalizedSegment) {
                    if (is_dir($current . DIRECTORY_SEPARATOR . $entry)) {
                        $found = $entry;
                        break;
                    }
                }
            }
            if ($found === null) {
                return null;
            }
            $current .= DIRECTORY_SEPARATOR . $found;
        }
        return null;
    };

    $resolved = $resolveSegments($base, $parts);
    if ($resolved !== null && is_file($resolved)) {
        require_once $resolved;
        return;
    }
});

// Lazy-initialized core services
if (!function_exists('ai_studio')) {
    function ai_studio(): AIStudio\Services\ModuleManager
    {
        static $manager = null;
        if ($manager === null) {
            // load config service
            if (class_exists('\AIStudio\\Services\\Config')) {
                $config = \AIStudio\Services\Config::load();
            } else {
                $config = [];
            }
            $manager = new \AIStudio\Services\ModuleManager(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage', $config);
        }
        return $manager;
    }
}

// Ensure storage folder exists (safe, local only)
if (!is_dir(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage')) {
    @mkdir(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage', 0755, true);
}

// Ensure subfolders exist
$subdirs = ['config','cache','logs','exports','imports','registry','plugins'];
foreach ($subdirs as $d) {
    $p = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . $d;
    if (!is_dir($p)) {
        @mkdir($p, 0755, true);
    }
}

// Expose a simple version constant
if (!defined('AI_STUDIO_VERSION')) {
    define('AI_STUDIO_VERSION', '0.1.0');
}

// End of bootstrap

// Discover modules (non-invasive: only scans folders and module.json)
try {
    if (function_exists('ai_studio')) {
        $mm = ai_studio();
        if (method_exists($mm, 'discoverModules')) {
            $mm->discoverModules(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules');
        }
    }
} catch (\Throwable $e) {
    // Discovery failures must not break the host application
}

// Initialize Service Container and core services (non-invasive)
try {
    if (!function_exists('ai_studio_container')) {
        function ai_studio_container(): \AIStudio\Services\ServiceContainer
        {
            static $c = null;
            if ($c === null) {
                $c = new \AIStudio\Services\ServiceContainer();
                // register simple services with factories to avoid heavy init
                $c->set('module_manager', ai_studio());
                $c->setFactory('event_dispatcher', function () { return new \AIStudio\Services\EventDispatcher(); });
                $c->setFactory('plugin_manager', function ($c) { return new \AIStudio\Services\PluginManager(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'plugins', $c); });
                $c->setFactory('asset_manager', function () { return new \AIStudio\Services\AssetManager(); });
                $c->setFactory('router_manager', function () { $r = new \AIStudio\Services\RouterManager(); $r->loadModuleRoutes(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules'); return $r; });
                $c->setFactory('configuration', function () { return new \AIStudio\Services\Configuration(\AIStudio\Services\Config::load()); });
                $c->setFactory('logger', function () { return new \AIStudio\Services\Logger(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR . 'ai_studio.log'); });
                $c->setFactory('cache', function () { return new \AIStudio\Services\CacheManager(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'cache'); });
                $c->setFactory('hook_manager', function () { return new \AIStudio\Services\HookManager(); });
                $c->setFactory('version_manager', function () { return new \AIStudio\Services\VersionManager(); });

                // Register module bootstrap hooks if Module classes are present.
                try {
                    $moduleManager = $c->get('module_manager');
                    foreach ($moduleManager->getDiscovered() as $moduleName => $moduleMeta) {
                        $normalized = str_replace(['-', '_'], ' ', $moduleName);
                        $className = '\\AIStudio\\Modules\\' . str_replace(' ', '', ucwords($normalized)) . '\\Module';
                        if (class_exists($className)) {
                            try {
                                $moduleManager->enableModule($moduleName);
                                $className::register($c);
                            } catch (\Throwable $e) {
                                // ignore module registration failures
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    // avoid module registration failures leaking into host
                }
            }
            return $c;
        }
    }
} catch (\Throwable $e) {
    // avoid any exceptions leaking into the host
}
