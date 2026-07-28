<?php
require_once __DIR__ . '/../../bootstrap.php';
$mm = ai_studio();
$mm->discoverModules(AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'modules');
$d = $mm->getDiscovered();
echo json_encode(array_keys($d), JSON_PRETTY_PRINT);
