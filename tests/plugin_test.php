<?php
require_once __DIR__ . '/../bootstrap.php';
$c = ai_studio_container();
$pm = $c->get('plugin_manager');
$plugins = $pm->getPlugins();
echo "Plugins: " . implode(', ', array_keys($plugins)) . "\n";
if (isset($plugins['TestPlugin'])) {
    echo "TestPlugin discovered. Enabling...\n";
    $pm->enable('TestPlugin');
    echo "Enabled: " . ($pm->getPlugins()['TestPlugin']['enabled'] ? 'yes' : 'no') . "\n";
    echo "Disabling...\n";
    $pm->disable('TestPlugin');
    echo "Enabled after disable: " . ($pm->getPlugins()['TestPlugin']['enabled'] ? 'yes' : 'no') . "\n";
} else {
    echo "TestPlugin not discovered.\n";
}
