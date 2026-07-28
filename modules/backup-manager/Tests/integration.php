<?php
namespace AIStudio\Modules\BackupManager\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\BackupManager\Service;
use AIStudio\Services\ServiceContainer;

echo "=== BACKUP MANAGER MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $list = $service->listBackups();
    if (!$list['ok'] || count($list['data']) < 2) {
        echo "✗ Backup list invalid\n";
        exit(1);
    }

    $created = $service->createBackup(['name' => 'Manual Backup']);
    if (!$created['ok']) {
        echo "✗ Create backup failed\n";
        exit(1);
    }

    echo "✓ Backup manager workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

