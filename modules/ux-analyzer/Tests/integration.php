<?php
namespace AIStudio\Modules\UxAnalyzer\Tests;

require dirname(__DIR__, 3) . '/bootstrap.php';

use AIStudio\Modules\UxAnalyzer\Service;

echo "=== UX ANALYZER MODULE INTEGRATION TEST ===\n";

$service = new Service();
$list = $service->listInsights();
if (!$list['ok'] || count($list['data']) < 2) {
    echo "✗ UX analyzer list invalid\n";
    exit(1);
}
$created = $service->createInsight(['title' => 'Accessibility improvements', 'score' => 91]);
if (!$created['ok']) {
    echo "✗ UX analyzer create failed\n";
    exit(1);
}

echo "✓ UX analyzer workflow completed\n";
echo "\n✅ ALL TESTS PASSED!\n";

