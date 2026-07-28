<?php
namespace AIStudio\Modules\Scheduler\Tests;

require dirname(__DIR__, 3) . '/bootstrap.php';

use AIStudio\Modules\Scheduler\Service;

echo "=== SCHEDULER MODULE INTEGRATION TEST ===\n";

$service = new Service();
$list = $service->listJobs();
if (!$list['ok'] || count($list['data']) < 2) {
    echo "✗ Scheduler list invalid\n";
    exit(1);
}
$created = $service->createJob(['name' => 'Backup']);
if (!$created['ok']) {
    echo "✗ Scheduler create failed\n";
    exit(1);
}

echo "✓ Scheduler workflow completed\n";
echo "\n✅ ALL TESTS PASSED!\n";

