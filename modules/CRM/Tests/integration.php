<?php
namespace AIStudio\Modules\CRM\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\CRM\Service;
use AIStudio\Services\ServiceContainer;

echo "=== CRM MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $contacts = $service->listContacts();
    if (count($contacts) < 2) {
        echo "✗ CRM list invalid\n";
        exit(1);
    }
    $created = $service->createContact(['name' => 'Dana']);
    if (!$created) {
        echo "✗ Create contact failed\n";
        exit(1);
    }
    echo "✓ CRM workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

