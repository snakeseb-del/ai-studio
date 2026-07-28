<?php
require_once dirname(__DIR__, 3) . '/bootstrap.php';

function assertCondition(bool $condition, string $message, array &$errors): void
{
    if (!$condition) {
        $errors[] = $message;
    }
}

$errors = [];

// Module metadata
$moduleMeta = json_decode(file_get_contents(__DIR__ . '/../module.json'), true);
assertCondition(is_array($moduleMeta), 'module.json is invalid JSON', $errors);
assertCondition(($moduleMeta['name'] ?? '') === 'dashboard', 'module.json missing name dashboard', $errors);
assertCondition(isset($moduleMeta['version']), 'module.json missing version', $errors);

// Container and repository
try {
    $container = ai_studio_container();
    assertCondition($container !== null, 'Container initialization failed', $errors);
    $repository = new AIStudio\Modules\Dashboard\Repository($container);
    assertCondition(is_array($repository->getInstalledModules()), 'Repository getInstalledModules failed', $errors);
    assertCondition(is_array($repository->getPlugins()), 'Repository getPlugins failed', $errors);
    assertCondition(is_array($repository->getSystemStatus()), 'Repository getSystemStatus failed', $errors);
    assertCondition(is_array($repository->getServiceStates()), 'Repository getServiceStates failed', $errors);
    assertCondition(is_array($repository->getRoutes()), 'Repository getRoutes failed', $errors);
    assertCondition(is_array($repository->getAssets()), 'Repository getAssets failed', $errors);
    assertCondition(is_array($repository->getHooks()), 'Repository getHooks failed', $errors);
    assertCondition(is_array($repository->getRecentActivities()), 'Repository getRecentActivities failed', $errors);
    assertCondition(is_array($repository->getNotifications()), 'Repository getNotifications failed', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Repository failed: ' . $e->getMessage();
}

// Service
try {
    $service = new AIStudio\Modules\Dashboard\Service($container);
    $data = $service->getDashboardData();
    assertCondition(is_array($data), 'Service did not return array', $errors);
    assertCondition(isset($data['overview'], $data['system'], $data['modules'], $data['widgets'], $data['statistics']), 'Service data missing required keys', $errors);
    assertCondition(count($data['widgets']) >= 10, 'Service widget list is too small', $errors);
    assertCondition(isset($data['statistics']['modules']), 'Service statistics missing modules count', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Service failed: ' . $e->getMessage();
}

// Controller and view
try {
    $controller = new AIStudio\Modules\Dashboard\Controller();
    $output = $controller->index();
    assertCondition(strpos($output, 'AI Studio Dashboard') !== false, 'Controller output missing dashboard title', $errors);
    assertCondition(strpos($output, 'dashboard-tabs') !== false, 'View missing tabs navigation', $errors);
    assertCondition(strpos($output, 'data-page="overview"') !== false, 'View missing overview page', $errors);
    assertCondition(strpos($output, 'widget-toggle') !== false, 'View missing widget toggles', $errors);
    assertCondition(strpos($output, 'data-page="system-health"') !== false, 'View missing system health page', $errors);
    assertCondition(strpos($output, '<section class="dashboard-page" data-page="recent-projects"') !== false, 'View missing recent projects page section', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Controller failed: ' . $e->getMessage();
}

// Assets
try {
    $css = file_get_contents(__DIR__ . '/../Assets/css/dashboard.css');
    $js = file_get_contents(__DIR__ . '/../Assets/js/dashboard.js');
    assertCondition(strpos($css, '.dashboard-shell') !== false, 'CSS does not contain dashboard shell styles', $errors);
    assertCondition(strpos($js, 'localStorage') !== false, 'JS does not persist preferences', $errors);
    assertCondition(strpos($js, 'dragstart') !== false || strpos($js, 'draggable') !== false, 'JS does not handle drag and drop', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Assets test failed: ' . $e->getMessage();
}

// Module route
try {
    $routes = include __DIR__ . '/../Routes.php';
    assertCondition(is_array($routes), 'Routes.php did not return an array', $errors);
    assertCondition(isset($routes['/ai-studio/dashboard']), 'Dashboard route missing', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Routes failed: ' . $e->getMessage();
}

if (!empty($errors)) {
    echo "Dashboard tests failed:\n";
    foreach ($errors as $error) {
        echo " - " . $error . "\n";
    }
    exit(1);
}

echo "Dashboard module tests passed.\n";
