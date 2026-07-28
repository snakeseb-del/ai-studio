<?php
namespace AIStudio\Modules\Scheduler;

class Repository
{
    private array $jobs = [];

    public function __construct()
    {
        $this->jobs = [
            ['id' => 'job-1', 'name' => 'Daily sync', 'status' => 'scheduled'],
            ['id' => 'job-2', 'name' => 'Cleanup', 'status' => 'running']
        ];
    }

    public function findAll(): array { return $this->jobs; }
    public function create(array $payload): array
    {
        $job = ['id' => $payload['id'] ?? 'job-' . substr(md5((string) microtime(true)), 0, 8), 'name' => $payload['name'] ?? 'New job', 'status' => $payload['status'] ?? 'scheduled'];
        $this->jobs[] = $job;
        return $job;
    }
}