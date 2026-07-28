<?php
require_once __DIR__ . '/../../bootstrap.php';
$module = $argv[1] ?? 'Blog';
try {
    $c = ai_studio_container();
    $normalizedModule = preg_replace('/[^a-zA-Z0-9]/', '', ucwords(str_replace(['-', '_'], ' ', $module)));
    $class = '\\AIStudio\\Modules\\' . $normalizedModule . '\\Module';
    $registered = false;
    if (class_exists($class)) {
        try {
            $class::register($c);
            $registered = true;
        } catch (Throwable $e) {
            // ignore
        }
    }
    $assets = [];
    try { $assets = $c->get('asset_manager')->getAssets($module); } catch (Throwable $e) { }
    $routes = [];
    try { $routes = $c->get('router_manager')->getRoutes(); } catch (Throwable $e) { }
    $hooks = [];
    try { $hooks = $c->get('hook_manager')->getRegisteredHooks(); } catch (Throwable $e) { }
    $eventsFile = __DIR__ . '/../../modules/' . $module . '/Events.php';
    $hasEvents = is_file($eventsFile);

    echo json_encode([
        'module' => $module,
        'class_exists' => class_exists($class),
        'registered_called' => $registered,
        'assets' => $assets,
        'routes_count' => count($routes),
        'hooks' => $hooks,
        'has_events_file' => $hasEvents,
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
