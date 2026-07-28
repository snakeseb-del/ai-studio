<?php
require_once dirname(__DIR__, 3) . '/bootstrap.php';

function assertCondition(bool $condition, string $message, array &$errors): void
{
    if (!$condition) {
        $errors[] = $message;
    }
}

$errors = [];

$moduleMeta = json_decode(file_get_contents(__DIR__ . '/../module.json'), true);
assertCondition(is_array($moduleMeta), 'module.json is invalid JSON', $errors);
assertCondition(($moduleMeta['name'] ?? '') === 'file-explorer', 'module.json missing name file-explorer', $errors);
assertCondition(isset($moduleMeta['version']), 'module.json missing version', $errors);

try {
    $container = ai_studio_container();
    assertCondition($container !== null, 'Container initialization failed', $errors);
    $class = '\AIStudio\Modules\FileExplorer\Module';
    assertCondition(class_exists($class), 'Module class not found', $errors);
    $class::register($container);
    assertCondition($container->has('router_manager'), 'Router manager missing', $errors);
    assertCondition($container->has('asset_manager'), 'Asset manager missing', $errors);
    $repository = new AIStudio\Modules\FileExplorer\Repository($container);
    assertCondition(is_string($repository->getRootDirectory()), 'Repository getRootDirectory failed', $errors);
    assertCondition(is_array($repository->listDirectory($repository->getRootDirectory())), 'Repository listDirectory failed', $errors);
    assertCondition(is_array($repository->getBreadcrumbs($repository->getRootDirectory())), 'Repository getBreadcrumbs failed', $errors);
    $controller = new AIStudio\Modules\FileExplorer\Controller();
    $output = $controller->index();
    assertCondition(strpos($output, 'AI Studio File Explorer') !== false, 'Controller output missing title', $errors);
    assertCondition(strpos($output, 'file-explorer-shell') !== false, 'View missing shell', $errors);
    assertCondition(strpos($output, '/ai-studio/file-explorer/api') !== false, 'View missing API URL', $errors);
    $service = new AIStudio\Modules\FileExplorer\Service($container);
    $result = $service->handleApiAction('list', ['path' => $repository->getRootDirectory()]);
    assertCondition(is_array($result) && !empty($result['ok']), 'Service API list failed', $errors);
} catch (\Throwable $e) {
    $errors[] = 'Exception: ' . $e->getMessage();
}

if (!empty($errors)) {
    echo "File Explorer tests failed:\n";
    foreach ($errors as $error) {
        echo " - " . $error . "\n";
    }
    exit(1);
}

echo "File Explorer module tests passed." . PHP_EOL;
