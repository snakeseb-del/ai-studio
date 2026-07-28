<?php
namespace AIStudio\Modules\Settings;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $settings = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->settings = [
            ['id' => 1, 'name' => 'theme', 'value' => 'dark'],
            ['id' => 2, 'name' => 'notifications', 'value' => 'on']
        ];
    }

    public function findAll(): array { return $this->settings; }
    public function create(array $payload): array
    {
        $setting = ['id' => $payload['id'] ?? (count($this->settings) + 1), 'name' => $payload['name'] ?? 'new_setting', 'value' => $payload['value'] ?? ''];
        $this->settings[] = $setting;
        return $setting;
    }
}
