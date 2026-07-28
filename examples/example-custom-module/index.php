<?php
require_once __DIR__ . '/../../bootstrap.php';

$generator = new AIStudio\Services\GeneratorManager(ai_studio_container(), new AIStudio\Services\ConsoleLogger());
$generator->createModule('ExampleCustom');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AI Studio Custom Module Example</title>
</head>
<body>
    <h1>AI Studio Custom Module Example</h1>
    <p>Created module `ExampleCustom` in AI-Development-Studio/modules/.</p>
</body>
</html>
