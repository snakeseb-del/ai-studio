<?php
if (!defined('AI_STUDIO_PATH')) define('AI_STUDIO_PATH', realpath(__DIR__ . '/..'));
require __DIR__ . '/../services/ServiceContainer.php';
require __DIR__ . '/../modules/inspector/Repository.php';
require __DIR__ . '/../modules/inspector/Service.php';
require __DIR__ . '/../modules/inspector/Controller.php';

$controller = new \AIStudio\Modules\Inspector\Controller();
$html = $controller->index();
$target = __DIR__ . '/../modules/inspector/inspector_preview.html';
file_put_contents($target, $html);
echo "WROTE:" . $target . PHP_EOL;
