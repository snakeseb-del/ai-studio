<?php
namespace AIStudio\Modules\Forum;

use AIStudio\Services\ServiceContainer;

class Service
{
    private Repository $repository;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->repository = new Repository();
    }

    public function getSampleData(): array
    {
        return ['items' => $this->repository->findAll(), 'generated' => date('c')];
    }

    public function listThreads(): array { return $this->repository->findAll(); }
    public function createThread(array $payload): array { return $this->repository->create($payload); }
}
