<?php
$aiConfig = [];
if (is_file(__DIR__ . '/ai.php')) {
    $aiConfig = include __DIR__ . '/ai.php';
}
return [
    'ai' => is_array($aiConfig) ? $aiConfig : [],
];
