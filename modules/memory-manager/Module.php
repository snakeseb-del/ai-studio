<?php
namespace AIStudio\Modules\MemoryManager;

use AIStudio\Services\ServiceContainer;

class Module
{
    public static function register(ServiceContainer $container): void
    {
        try {
            $container->register('memory-manager.repository', fn() => new Repository());
            $container->register('memory-manager.service', fn() => 
                new Services\MemoryService(
                    $container->get('memory-manager.repository'),
                    $container->get('logger') ?? null
                )
            );
        } catch (\Throwable $e) {
        }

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
                $container->get('asset_manager')->register('memory-manager', $assets);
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
