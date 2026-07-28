<?php
require __DIR__ . '/../bootstrap.php';

use AIStudio\Modules\AiChat\Service;
use AIStudio\Services\ServiceContainer;

try {
    $service = new Service(new ServiceContainer());
    echo "SERVICE_OK\n";
    $result = $service->handleApiAction('list', ['session_id' => 'audit_session_001']);
    echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} catch (Throwable $e) {
    echo "ERROR: " . get_class($e) . ": " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
