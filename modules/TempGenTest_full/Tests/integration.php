<?php
require_once __DIR__ . '/../../../bootstrap.php';

use AIStudio\Modules\TempGenTestFull\Service;
use AIStudio\Services\ServiceContainer;

$service = new Service(new ServiceContainer());
$data = $service->getSampleData();

if (!isset($data['items']) || !is_array($data['items']) || count($data['items']) === 0) {
    throw new RuntimeException('TempGenTest_full service should return sample items');
}

echo "=== TEMPGENTEST_FULL MODULE INTEGRATION TEST ===\n";
echo "✓ TempGenTest_full workflow completed\n";
echo "✅ ALL TESTS PASSED!\n";
