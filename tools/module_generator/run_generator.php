<?php
declare(strict_types=1);
require __DIR__ . '/ModuleGenerator.php';

use AIStudio\Tools\ModuleGenerator\ModuleGenerator;

$name = $argv[1] ?? 'Blog';
$opts = [];
for ($i=2;$i<count($argv);$i++) { if (strpos($argv[$i],'--')===0) $opts[ltrim($argv[$i],'-')]=true; }

$projectRoot = dirname(__DIR__, 2); // ai-development-studio root
$gen = new ModuleGenerator($projectRoot);
$res = $gen->generate($name, $opts);
echo json_encode($res, JSON_PRETTY_PRINT) . PHP_EOL;
