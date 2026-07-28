<?php
namespace AIStudio\Tools\ModuleGenerator;

class ModuleGenerator
{
    private string $root;

    public function __construct(string $root)
    {
        $this->root = rtrim($root, "\/\\");
    }

    public function generate(string $name, array $options = []): array
    {
        $moduleName = trim($name);
        $className = $this->normalizeClassName($moduleName);
        $dir = $this->root . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $moduleName;
        if (is_dir($dir) && empty($options['force'])) {
            return ['success' => false, 'message' => 'Module exists (use --force to overwrite)'];
        }

        // normalize options
        $opt = array_fill_keys(['force','api','admin','frontend','tests','example','empty','full'], false);
        foreach ($options as $k => $v) { $opt[$k] = (bool)$v; }
        if ($opt['full']) {
            // full implies others
            $opt['api'] = $opt['admin'] = $opt['frontend'] = $opt['tests'] = $opt['example'] = true;
        }

        $files = [];
        $this->rrmdir($dir);
        $structure = [];
        if (!$opt['empty']) {
            $views = ['index.php','create.php','edit.php','show.php'];
            if ($opt['admin']) {
                $views[] = 'admin.php';
            }
            if ($opt['example']) {
                $views[] = 'example_widget.php';
            }
            $structure['Views'] = $views;
            $structure['Views/components'] = [];
            $structure['Assets/css'] = $opt['frontend'] || $opt['admin'] ? ['style.css'] : [];
            $structure['Assets/js'] = $opt['frontend'] || $opt['admin'] ? ['app.js'] : [];
            $structure['Assets/images'] = [];
            $structure['Assets/icons'] = [];
            if ($opt['tests']) {
                $structure['Tests'] = ['run.php','integration.php','unit.php'];
            }
            $structure['Storage/cache'] = [];
            $structure['Storage/logs'] = [];
            $structure['Storage/uploads'] = [];
        } else {
            // empty generates only minimal structure
            $structure['Views'] = [];
        }

        // create directories
        foreach ($structure as $sub => $filesList) {
            $path = $dir . DIRECTORY_SEPARATOR . $sub;
            @mkdir($path, 0777, true);
            foreach ($filesList as $f) {
                $filePath = $path . DIRECTORY_SEPARATOR . $f;
                file_put_contents($filePath, $this->renderTemplate($f, $moduleName));
                $files[] = $filePath;
            }
        }

        // core files
        // core files to generate depending on options
        $core = [
            'module.json' => $this->templateModuleJson($moduleName),
            'Module.php' => $this->templateModulePhp($moduleName, $className),
        ];
        if (!$opt['empty']) {
            // always create Controller/Service/Repository/Routes
            $core['Controller.php'] = $this->templateController($moduleName, $className, $opt['example']);
            $core['Service.php'] = $this->templateService($moduleName, $className, $opt['example']);
            $core['Repository.php'] = $this->templateRepository($moduleName, $className, $opt['example']);
            $core['Routes.php'] = $this->templateRoutes($moduleName, $className, $opt['api'], $opt['admin'], $opt['frontend']);
            if ($opt['api']) $core['Api.php'] = $this->templateApi($moduleName, $className);
            $core['Config.php'] = $this->templateConfig($moduleName);
            $core['Events.php'] = $this->templateEvents($moduleName);
            $core['Hooks.php'] = $this->templateHooks($moduleName);
            $core['Permissions.php'] = $this->templatePermissions($moduleName);
            $core['Helpers.php'] = $this->templateHelpers($moduleName, $className);
            $core['README.md'] = $this->templateReadme($moduleName);
        }

        foreach ($core as $namef => $content) {
            $path = $dir . DIRECTORY_SEPARATOR . $namef;
            file_put_contents($path, $content);
            $files[] = $path;
        }

        // if assets were created, write an assets manifest for runtime registration
        if ((!empty($structure['Assets/css']) || !empty($structure['Assets/js']))) {
            $assets = ['css'=>[], 'js'=>[]];
            foreach ($structure['Assets/css'] as $c) { $assets['css'][] = 'assets/css/' . $c; }
            foreach ($structure['Assets/js'] as $j) { $assets['js'][] = 'assets/js/' . $j; }
            $assetsFile = $dir . DIRECTORY_SEPARATOR . 'assets.json';
            file_put_contents($assetsFile, json_encode($assets, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            $files[] = $assetsFile;
        }

        // basic registration: add to modules directory index (modules.json)
        $indexFile = $this->root . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . 'modules.json';
        $modulesIndex = [];
        if (is_file($indexFile)) {
            $raw = @file_get_contents($indexFile);
            $modulesIndex = json_decode($raw, true) ?: [];
        }
        $modulesIndex[$moduleName] = ['version' => '0.1.0', 'path' => 'modules/' . $moduleName];
        file_put_contents($indexFile, json_encode($modulesIndex, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $files[] = $indexFile;

        // register module state in storage/modules.json so ModuleManager discovers it
        $storageIndex = $this->root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'modules.json';
        $storageIndexData = [];
        if (is_file($storageIndex)) {
            $storageIndexData = json_decode(file_get_contents($storageIndex), true) ?: [];
        }
        $storageIndexData['modules'] = $storageIndexData['modules'] ?? [];
        $storageIndexData['modules'][$moduleName] = $storageIndexData['modules'][$moduleName] ?? ['enabled' => false, 'meta' => ['name'=>$moduleName,'version'=>'0.1.0']];
        file_put_contents($storageIndex, json_encode($storageIndexData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $files[] = $storageIndex;

        return ['success' => true, 'files' => $files];
    }

    private function rrmdir($dir)
    {
        if (!is_dir($dir)) return;
        $objects = scandir($dir);
        foreach ($objects as $object) {
            if ($object === '.' || $object === '..') continue;
            $path = $dir . DIRECTORY_SEPARATOR . $object;
            if (is_dir($path)) $this->rrmdir($path); else @unlink($path);
        }
        @rmdir($dir);
    }

    private function renderTemplate(string $file, string $moduleName): string
    {
        // simple placeholders for view files
        return "<?php\n// View: $file for module $moduleName\n?>\n";
    }

    private function templateModuleJson(string $name): string
    {
        return json_encode(['name'=>$name,'version'=>'0.1.0','description'=>"Module $name"], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    private function templateModulePhp(string $name, string $className): string
    {
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Module
{
    public static function register(ServiceContainer $container): void
    {
        // Register routes from Routes.php
        $routesFile = __DIR__ . DIRECTORY_SEPARATOR . 'Routes.php';
        if (is_file($routesFile)) {
            $map = @include $routesFile;
            if (is_array($map)) {
                foreach ($map as $p => $h) {
                    try { $container->get('router_manager')->add($p, $h); } catch (\Throwable $e) { }
                }
            }
        }

        // Register assets from assets.json
        $assetsFile = __DIR__ . DIRECTORY_SEPARATOR . 'assets.json';
        if (is_file($assetsFile)) {
            try {
                $assets = json_decode(file_get_contents($assetsFile), true) ?: [];
                $container->get('asset_manager')->register('%2$s', $assets);
            } catch (\Throwable $e) { }
        }

        // Register events
        $eventsFile = __DIR__ . DIRECTORY_SEPARATOR . 'Events.php';
        if (is_file($eventsFile)) {
            $events = @include $eventsFile;
            if (is_array($events)) {
                foreach ($events as $ename => $spec) {
                    try {
                        if (is_array($spec) && isset($spec['callable'])) {
                            $call = $spec['callable'];
                            $priority = $spec['priority'] ?? 0;
                            $container->get('event_dispatcher')->addListener($ename, function($e) use ($call) {
                                try {
                                    if (is_string($call) && strpos($call,'::')!==false) {
                                        [$cls,$m] = explode('::',$call,2);
                                        if (class_exists($cls)) { (new $cls())->$m($e); }
                                    } elseif (is_callable($call)) {
                                        call_user_func($call, $e);
                                    }
                                } catch (\Throwable $ex) { }
                            }, $priority);
                        }
                    } catch (\Throwable $ex) { }
                }
            }
        }

        // Register hooks
        $hooksFile = __DIR__ . DIRECTORY_SEPARATOR . 'Hooks.php';
        if (is_file($hooksFile)) {
            $hooks = @include $hooksFile;
            if (is_array($hooks)) {
                foreach ($hooks as $hname => $call) {
                    try { $container->get('hook_manager')->add($hname, $call); } catch (\Throwable $e) { }
                }
            }
        }
    }
}

PHP;
        return sprintf($template, $className, $name);
    }

    private function templateController(string $name, string $className, bool $example = false): string
    {
        if ($example) {
            $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from %s';
    }

    public function adminList(): string
    {
        return 'Admin list for %s';
    }

    public function apiGet(array $params = []): array
    {
        return ['ok' => true, 'module' => '%s', 'params' => $params];
    }
}

PHP;
            return sprintf($template, $className, $name, $name, $name);
        }
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Controller
{
    public function index(): string
    {
        return 'Hello from %s';
    }
}

PHP;
        return sprintf($template, $className, $name);
    }

    private function templateService(string $name, string $className, bool $example = false): string
    {
        if ($example) {
            $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Service
{
    public function __construct(ServiceContainer $c){ }

    public function getSampleData(): array
    {
        return ['items' => [['id'=>1,'title'=>'Hello']], 'generated' => date('c')];
    }
}

PHP;
            return sprintf($template, $className);
        }
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Service
{
    public function __construct(ServiceContainer $c){}
}

PHP;
        return sprintf($template, $className);
    }

    private function templateRepository(string $name, string $className, bool $example = false): string
    {
        if ($example) {
            $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Repository
{
    public function __construct(ServiceContainer $c){ }

    public function findAll(): array
    {
        return [['id'=>1,'title'=>'Example post']];
    }
}

PHP;
            return sprintf($template, $className);
        }
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

use AIStudio\Services\ServiceContainer;

class Repository
{
    public function __construct(ServiceContainer $c){}
}

PHP;
        return sprintf($template, $className);
    }

    private function templateRoutes(string $name, string $className, bool $api=false, bool $admin=false, bool $frontend=false): string
    {
        $routes = [];
        // public route
        if ($frontend) {
            $routes['/' . strtolower($name)] = '\\AIStudio\\Modules\\' . $className . '\\Controller::index';
        } else {
            $routes['/' . strtolower($name)] = '\\AIStudio\\Modules\\' . $className . '\\Controller::index';
        }
        if ($admin) {
            $routes['/admin/' . strtolower($name)] = '\\AIStudio\\Modules\\' . $className . '\\Controller::adminList';
        }
        if ($api) {
            $routes['/api/' . strtolower($name)] = '\\AIStudio\\Modules\\' . $className . '\\Controller::apiGet';
        }
        return "<?php" . PHP_EOL . "// Routes for $name" . PHP_EOL . "return " . var_export($routes, true) . ";" . PHP_EOL . PHP_EOL;
    }

    private function templateApi(string $name, string $className): string
    {
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

class Api
{
    // API endpoints placeholder
}

PHP;
        return sprintf($template, $className);
    }

    private function templateConfig(string $name): string
    {
        return "<?php\nreturn [ 'name' => '$name' ];\n";
    }

    private function templateEvents(string $name): string
    {
        $template = <<<'PHP'
<?php
// Event listeners for %s
// return an associative array: eventName => ['callable' => 'Fully\\Qualified\\Class::method', 'priority' => 0]
return [
    // 'app.start' => ['callable' => '\\AIStudio\\Modules\\%s\\Controller::onAppStart', 'priority' => 0],
];

PHP;
        return sprintf($template, $name, $name);
    }

    private function templateHooks(string $name): string
    {
        $template = <<<'PHP'
<?php
// Hooks for %s
// return array of hookName => callable
return [
    // 'after_install' => function() { /* ... */ },
];

PHP;
        return sprintf($template, $name);
    }

    private function templatePermissions(string $name): string
    {
        return "<?php\nreturn [ ];\n";
    }

    private function templateHelpers(string $name, string $className): string
    {
        $template = <<<'PHP'
<?php
namespace AIStudio\Modules\%s;

class Helpers
{
    public static function example(){}
}

PHP;
        return sprintf($template, $className);
    }

    private function templateReadme(string $name): string
    {
        return "# Module $name\n\nGenerated by AI Studio Module Generator.\n";
    }

    private function normalizeClassName(string $name): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9 ]+/', ' ', $name);
        $clean = trim(preg_replace('/\s+/', ' ', $clean));
        $parts = explode(' ', ucwords($clean));
        return implode('', $parts);
    }
}
