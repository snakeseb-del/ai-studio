<?php
namespace AIStudio\Modules\Terminal;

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

        // Register terminal services for modular access
        try {
            if (!$container->has('terminal.repository')) {
                $container->setFactory('terminal.repository', function () {
                    return new TerminalRepository();
                });
            }
            if (!$container->has('terminal.security')) {
                $container->setFactory('terminal.security', function () {
                    return new TerminalSecurityService();
                });
            }
            if (!$container->has('terminal.environment')) {
                $container->setFactory('terminal.environment', function () {
                    return new TerminalEnvironmentService();
                });
            }
            if (!$container->has('terminal.stream')) {
                $container->setFactory('terminal.stream', function ($c) {
                    return new TerminalStreamService($c->get('terminal.repository'));
                });
            }
            if (!$container->has('terminal.history')) {
                $container->setFactory('terminal.history', function ($c) {
                    return new TerminalHistoryManager($c->get('terminal.repository'));
                });
            }
            if (!$container->has('terminal.session')) {
                $container->setFactory('terminal.session', function ($c) {
                    return new TerminalSessionManager($c->get('terminal.repository'), $c->get('terminal.environment'));
                });
            }
            if (!$container->has('terminal.completion')) {
                $container->setFactory('terminal.completion', function ($c) {
                    return new TerminalCompletionService($c->get('terminal.environment'));
                });
            }
            if (!$container->has('terminal.config')) {
                $container->setFactory('terminal.config', function ($c) {
                    return new TerminalConfigRepository($c->get('terminal.repository'));
                });
            }
            if (!$container->has('terminal.logger')) {
                $container->setFactory('terminal.logger', function () {
                    return new TerminalLogger();
                });
            }
            if (!$container->has('terminal.process')) {
                $container->setFactory('terminal.process', function ($c) {
                    return new TerminalProcessManager($c->get('terminal.repository'), $c->get('terminal.security'), $c->get('terminal.stream'));
                });
            }
            if (!$container->has('terminal.service')) {
                $container->setFactory('terminal.service', function ($c) {
                    return new TerminalService(
                        $c->get('terminal.repository'),
                        $c->get('terminal.security'),
                        $c->get('terminal.session'),
                        $c->get('terminal.history'),
                        $c->get('terminal.process'),
                        $c->get('terminal.stream'),
                        $c->get('terminal.environment'),
                        $c->get('terminal.completion'),
                        $c->get('terminal.logger')
                    );
                });
            }
        } catch (\Throwable $e) {
            // Registration failure should not break module discovery
        }

        // Register assets from assets.json
        $assetsFile = __DIR__ . DIRECTORY_SEPARATOR . 'assets.json';
        if (is_file($assetsFile)) {
            try {
                $assets = json_decode(file_get_contents($assetsFile), true) ?: [];
                $container->get('asset_manager')->register('terminal', $assets);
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
