<?php
namespace AIStudio\Modules\UxAnalyzer;

class Repository
{
    private array $insights = [];

    public function __construct()
    {
        $this->insights = [
            ['id' => 'ux-1', 'title' => 'Faster onboarding', 'score' => 87],
            ['id' => 'ux-2', 'title' => 'Drop-off warning', 'score' => 64]
        ];
    }

    public function findAll(): array { return $this->insights; }
    public function create(array $payload): array
    {
        $insight = ['id' => $payload['id'] ?? 'ux-' . substr(md5((string) microtime(true)), 0, 8), 'title' => $payload['title'] ?? 'New insight', 'score' => $payload['score'] ?? 0];
        $this->insights[] = $insight;
        return $insight;
    }
}