<?php
require_once __DIR__ . '/../../../bootstrap.php';

use AIStudio\Modules\Terminal\Service;
use AIStudio\Services\ServiceContainer;

$service = new Service(new ServiceContainer());
$viewData = $service->getViewData();

if (!is_array($viewData) || empty($viewData['sessions'])) {
    throw new RuntimeException('Terminal view data should include sessions');
}

if (!is_array($viewData['shells']) || count($viewData['shells']) === 0) {
    throw new RuntimeException('Terminal view data should include available shells');
}

echo "=== TERMINAL MODULE INTEGRATION TEST ===\n";
echo "✓ Terminal workflow completed\n";
echo "✅ ALL TESTS PASSED!\n";
