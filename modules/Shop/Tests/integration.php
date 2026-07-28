<?php
namespace AIStudio\Modules\Shop\Tests;

$root = dirname(__DIR__, 3);
require $root . '/bootstrap.php';

use AIStudio\Modules\Shop\Service;
use AIStudio\Services\ServiceContainer;

echo "=== SHOP MODULE INTEGRATION TEST ===\n";

try {
    $service = new Service(new ServiceContainer());
    $products = $service->listProducts();
    if (count($products) < 2) {
        echo "✗ Shop list invalid\n";
        exit(1);
    }
    $created = $service->createProduct(['name' => 'Lite kit', 'price' => 9.99]);
    if (!$created) {
        echo "✗ Create product failed\n";
        exit(1);
    }
    echo "✓ Shop workflow completed\n";
    echo "\n✅ ALL TESTS PASSED!\n";
} catch (\Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    exit(1);
}

