<?php
require_once __DIR__ . '/../../bootstrap.php';
$c = ai_studio_container();
$routes = $c->get('router_manager')->getRoutes();
$modules = ['Blog','Shop','Forum','CRM','Calendar'];
$report = [];
foreach ($modules as $m) {
    // ensure module register was invoked to register assets/hooks
    $modClass = '\\AIStudio\\Modules\\' . ucfirst($m) . '\\Module';
    if (class_exists($modClass)) {
        try { $modClass::register($c); } catch (Throwable $e) { }
    }
    $found = [];
    foreach ($routes as $path => $handler) {
        if (stripos($path, '/' . strtolower($m)) === 0) $found[] = $path;
    }
    $assets = $c->get('asset_manager')->getAssets($m);
    $report[$m] = ['routes'=> $found, 'assets'=> $assets];
}
echo json_encode($report, JSON_PRETTY_PRINT);
