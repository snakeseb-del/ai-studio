<?php
namespace AIStudio\Modules\TempGenTestFull;

class Api
{
    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'ping' => ['ok' => true, 'data' => ['status' => 'ok']],
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}
