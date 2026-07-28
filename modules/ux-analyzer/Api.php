<?php
namespace AIStudio\Modules\UxAnalyzer;

class Api
{
    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'list' => ['ok' => true, 'data' => []],
            'get' => ['ok' => true, 'data' => null],
            'create' => ['ok' => true, 'data' => []],
            'update' => ['ok' => true],
            'delete' => ['ok' => true],
            default => ['ok' => false, 'error' => "Unknown: {$action}"]
        };
    }
}