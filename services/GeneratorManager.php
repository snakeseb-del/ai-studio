<?php
namespace AIStudio\Services;

class GeneratorManager
{
    private ServiceContainer $c;
    private ConsoleLogger $logger;
    private TemplateManager $templates;
    private Filesystem $fs;

    public function __construct(ServiceContainer $container, ConsoleLogger $logger)
    {
        $this->c = $container;
        $this->logger = $logger;
        $this->templates = new TemplateManager(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'templates');
        $this->fs = new Filesystem();
    }

    public function createModule(?string $name): void
    {
        if (!$name) { $this->logger->error("Module name required\n"); return; }
        $slug = $this->slugify($name);
        $base = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . $slug;
        if (is_dir($base)) { $this->logger->error("Module already exists: $slug\n"); return; }
        $this->fs->mkdir($base);
        $vars = ['NAME' => $name, 'SLUG' => $slug, 'DATE' => date('c')];
        $files = [
            'module.json' => $this->templates->render('module/json.tpl', $vars),
            'Module.php' => $this->templates->render('module/Module.php.tpl', $vars),
            'Controller.php' => $this->templates->render('module/Controller.php.tpl', $vars),
            'Service.php' => $this->templates->render('module/Service.php.tpl', $vars),
            'Repository.php' => $this->templates->render('module/Repository.php.tpl', $vars),
            'Routes.php' => $this->templates->render('module/Routes.php.tpl', $vars),
            'Events.php' => $this->templates->render('module/Events.php.tpl', $vars),
            'Hooks.php' => $this->templates->render('module/Hooks.php.tpl', $vars),
            'README.md' => $this->templates->render('module/README.md.tpl', $vars),
        ];
        foreach ($files as $name => $content) {
            $this->fs->put($base . DIRECTORY_SEPARATOR . $name, $content);
        }
        $this->fs->mkdir($base . DIRECTORY_SEPARATOR . 'assets');
        $this->fs->mkdir($base . DIRECTORY_SEPARATOR . 'views');
        $this->fs->mkdir($base . DIRECTORY_SEPARATOR . 'tests');
        $this->logger->info("Module created: $slug\n");
    }

    public function createPlugin(?string $name): void
    {
        if (!$name) { $this->logger->error("Plugin name required\n"); return; }
        $slug = $this->slugify($name);
        $base = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'plugins' . DIRECTORY_SEPARATOR . $slug;
        if (is_dir($base)) { $this->logger->error("Plugin already exists: $slug\n"); return; }
        $this->fs->mkdir($base);
        $vars = ['NAME' => $name, 'SLUG' => $slug, 'DATE' => date('c')];
        $this->fs->put($base . DIRECTORY_SEPARATOR . 'plugin.json', $this->templates->render('plugin/plugin.json.tpl', $vars));
        $this->fs->put($base . DIRECTORY_SEPARATOR . 'README.md', $this->templates->render('plugin/README.md.tpl', $vars));
        $this->logger->info("Plugin created: $slug\n");
    }

    public function createService(?string $name): void
    {
        if (!$name) { $this->logger->error("Service name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $path = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'services' . DIRECTORY_SEPARATOR . $class . 'Service.php';
        if (is_file($path)) { $this->logger->error("Service already exists: $class\n"); return; }
        $content = $this->templates->render('service/Service.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("Service created: $class\n");
    }

    public function createController(?string $name): void
    {
        if (!$name) { $this->logger->error("Controller name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $path = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . $class . 'Controller.php';
        if (is_file($path)) { $this->logger->error("Controller already exists: $class\n"); return; }
        $content = $this->templates->render('controller/Controller.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("Controller created: $class\n");
    }

    public function createView(?string $name): void
    {
        if (!$name) { $this->logger->error("View name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $path = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . $slug . '.php';
        if (is_file($path)) { $this->logger->error("View already exists: $slug\n"); return; }
        $content = $this->templates->render('view/View.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("View created: $slug\n");
    }

    public function createTest(?string $name): void
    {
        if (!$name) { $this->logger->error("Test name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $path = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . $class . 'Test.php';
        if (is_file($path)) { $this->logger->error("Test already exists: $class\n"); return; }
        $content = $this->templates->render('test/Test.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("Test created: $class\n");
    }

    public function createApi(?string $name): void
    {
        if (!$name) { $this->logger->error("API name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $apiDir = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'api';
        $path = $apiDir . DIRECTORY_SEPARATOR . $slug . '.php';
        if (is_file($path)) { $this->logger->error("API endpoint already exists: $slug\n"); return; }
        $this->fs->mkdir($apiDir);
        $content = $this->templates->render('api/Api.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("API endpoint created: $slug\n");
    }

    public function createRoute(?string $name): void
    {
        if (!$name) { $this->logger->error("Route name required\n"); return; }
        [$slug, $class] = $this->resolveName($name);
        $routesDir = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'routes';
        $path = $routesDir . DIRECTORY_SEPARATOR . $slug . '.php';
        if (is_file($path)) { $this->logger->error("Route already exists: $slug\n"); return; }
        $this->fs->mkdir($routesDir);
        $content = $this->templates->render('route/Route.php.tpl', ['NAME' => $name, 'CLASS_NAME' => $class, 'SLUG' => $slug, 'DATE' => date('c')]);
        $this->fs->put($path, $content);
        $this->logger->info("Route created: $slug\n");
    }

    private function slugify(string $name): string
    {
        return strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
    }

    private function resolveName(string $name): array
    {
        $slug = $this->slugify($name);
        $class = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(str_replace(['-', '_'], ' ', $name)));
        return [$slug, $class];
    }
}
