<?php
namespace AIStudio\Modules\Calendar\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Calendar\Service;
use AIStudio\Services\ServiceContainer;

echo "=== CALENDAR MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $events = $service->listEvents();
    if (count($events) < 2) {
        echo "✗ Calendar list invalid\n";
        exit(1);
    }
    $created = $service->createEvent(['title' => 'Design review']);
    if (!$created) {
        echo "✗ Create event failed\n";
        exit(1);
    }
    echo "✓ Calendar workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

