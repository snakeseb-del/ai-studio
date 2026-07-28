<?php
namespace AIStudio\Services;

class RouterManager
{
    private array $routes = [];

    public function add(string $path, $handler): void
    {
        $this->routes[$path] = $handler;
    }

    public function loadModuleRoutes(string $modulesPath): void
    {
        if (!is_dir($modulesPath)) return;
        $dirs = glob($modulesPath . DIRECTORY_SEPARATOR . '*', GLOB_ONLYDIR) ?: [];
        foreach ($dirs as $d) {
            $routesFile = $d . DIRECTORY_SEPARATOR . 'Routes.php';
            if (is_file($routesFile)) {
                try {
                    $map = include $routesFile;
                    if (is_array($map)) {
                        foreach ($map as $p => $h) {
                            $this->routes[$p] = $h;
                        }
                    }
                } catch (\Throwable $e) {
                    // ignore route load errors
                }
            }
        }
    }

    public function match(string $path)
    {
        return $this->routes[$path] ?? null;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
