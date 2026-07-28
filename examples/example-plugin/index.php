<?php
require_once __DIR__ . '/../../bootstrap.php';

$generator = new AIStudio\Services\GeneratorManager(ai_studio_container(), new AIStudio\Services\ConsoleLogger());
$generator->createPlugin('ExamplePlugin');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI Studio Plugin Example</title>
</head>
<body>
    <h1>AI Studio Plugin Example</h1>
    <p>Created plugin `ExamplePlugin` in AI-Development-Studio/plugins/.</p>
</body>
</html>
