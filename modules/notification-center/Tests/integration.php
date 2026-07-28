<?php
namespace AIStudio\Modules\NotificationCenter\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\NotificationCenter\Service;
use AIStudio\Services\ServiceContainer;

echo "=== NOTIFICATION CENTER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listNotifications();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Notification list invalid\n";
        exit(1);
    }

    $created = $service->createNotification(['title' => 'Reminder']);
    if (!$created['ok']) {
        echo "✗ Create notification failed\n";
        exit(1);
    }

    echo "✓ Notification center workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

