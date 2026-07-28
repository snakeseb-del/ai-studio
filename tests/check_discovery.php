<?php
require_once __DIR__ . '/../bootstrap.php';
$mm = ai_studio();
$mm->discoverModules(__DIR__ . '/../modules');
$d = $mm->getDiscovered();
echo "Discovered modules: " . implode(', ', array_keys($d)) . "\n";
echo "Inspector present: " . (array_key_exists('inspector', $d) ? 'yes' : 'no') . "\n";
