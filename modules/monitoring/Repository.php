<?php
namespace AIStudio\Modules\Monitoring;

class Repository
{
    private array $metrics = [];

    public function __construct()
    {
        $this->metrics = [
            ['id' => 'metric-cpu', 'name' => 'CPU', 'value' => '32%'],
            ['id' => 'metric-memory', 'name' => 'Memory', 'value' => '68%']
        ];
    }

    public function findAll(): array { return $this->metrics; }
    public function findById(string $id): ?array
    {
        foreach ($this->metrics as $metric) {
            if (($metric['id'] ?? null) === $id) {
                return $metric;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $metric = [
            'id' => $payload['id'] ?? 'metric-' . substr(md5((string) microtime(true)), 0, 8),
            'name' => $payload['name'] ?? 'New Metric',
            'value' => $payload['value'] ?? '0%'
        ];
        $this->metrics[] = $metric;
        return $metric;
    }
}