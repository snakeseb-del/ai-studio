<?php
namespace AIStudio\Modules\Dashboard;

final class Module
{
    public static function meta(): array
    {
        return [
            'name' => 'dashboard',
            'version' => '0.1.0',
            'description' => 'AI Studio Dashboard module',
            'tags' => ['dashboard', 'system', 'overview', 'analytics'],
        ];
    }
}
