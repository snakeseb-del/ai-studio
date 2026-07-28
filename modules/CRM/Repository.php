<?php
namespace AIStudio\Modules\CRM;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private array $contacts = [];

    public function __construct(?ServiceContainer $c = null)
    {
        $this->contacts = [
            ['id' => 1, 'name' => 'Alicia', 'company' => 'Northwind'],
            ['id' => 2, 'name' => 'Bruno', 'company' => 'Contoso']
        ];
    }

    public function findAll(): array { return $this->contacts; }
    public function create(array $payload): array
    {
        $contact = ['id' => $payload['id'] ?? (count($this->contacts) + 1), 'name' => $payload['name'] ?? 'New contact', 'company' => $payload['company'] ?? 'Unknown'];
        $this->contacts[] = $contact;
        return $contact;
    }
}
