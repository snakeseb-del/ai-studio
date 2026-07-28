<?php
namespace AIStudio\Modules\Settings\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Settings\Service;
use AIStudio\Services\ServiceContainer;

echo "=== SETTINGS MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $settings = $service->listSettings();
    if (count($settings) < 2) {
        echo "✗ Settings list invalid\n";
        exit(1);
    }
    $created = $service->createSetting(['name' => 'language', 'value' => 'en']);
    if (!$created) {
        echo "✗ Create setting failed\n";
        exit(1);
    }
    echo "✓ Settings workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

