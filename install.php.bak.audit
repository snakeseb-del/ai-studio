<?php
/**
 * Simple installer for AI Development Studio scaffold.
 * Creates required storage files and a modules index.
 * Safe to run multiple times.
 */
require_once __DIR__ . '/bootstrap.php';

$storage = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage';
if (!is_dir($storage)) {
    if (!mkdir($storage, 0755, true) && !is_dir($storage)) {
        echo "Failed to create storage folder: $storage\n";
        exit(1);
    }
}

$modulesFile = $storage . DIRECTORY_SEPARATOR . 'modules.json';
if (!is_file($modulesFile)) {
    $default = [
        'meta' => [
            'created' => date('c'),
            'version' => AI_STUDIO_VERSION,
        ],
        'modules' => new stdClass(),
    ];
    file_put_contents($modulesFile, json_encode($default, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "Created: storage/modules.json\n";
} else {
    echo "storage/modules.json already exists, skipping.\n";
}

$registry = $storage . DIRECTORY_SEPARATOR . 'ui_registry.json';
if (!is_file($registry)) {
    file_put_contents($registry, json_encode(new stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "Created: storage/ui_registry.json\n";
} else {
    echo "storage/ui_registry.json already exists, skipping.\n";
}

// create recommended subfolders
$subdirs = ['config','cache','logs','exports','imports','registry','plugins'];
foreach ($subdirs as $d) {
    $p = $storage . DIRECTORY_SEPARATOR . $d;
    if (!is_dir($p)) {
        @mkdir($p, 0755, true);
        echo "Created: storage/$d\n";
    }
}

// Create an initial config file if missing
$configFile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.php';
if (!is_file($configFile)) {
    $tpl = <<<'PHP'
<?php
return [
    'modules' => [], // module-specific configuration
    'security' => [
        'require_admin_role' => true,
    ],
];
PHP;
    @file_put_contents($configFile, $tpl);
    echo "Created: config/config.php\n";
} else {
    echo "config/config.php already exists, skipping.\n";
}

echo "AI Development Studio installed (scaffold).\n";
