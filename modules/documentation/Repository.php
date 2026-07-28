<?php
namespace AIStudio\Modules\Documentation;

class Repository
{
    private array $docs = [];

    public function __construct()
    {
        $this->docs = [
            ['id' => 'doc-overview', 'title' => 'Overview', 'category' => 'getting-started'],
            ['id' => 'doc-architecture', 'title' => 'Architecture', 'category' => 'reference']
        ];
    }

    public function findAll(): array
    {
        return $this->docs;
    }

    public function findById(string $id): ?array
    {
        foreach ($this->docs as $doc) {
            if (($doc['id'] ?? null) === $id) {
                return $doc;
            }
        }
        return null;
    }

    public function create(array $payload): array
    {
        $doc = [
            'id' => $payload['id'] ?? 'doc-' . substr(md5((string) microtime(true)), 0, 8),
            'title' => $payload['title'] ?? 'Untitled',
            'category' => $payload['category'] ?? 'general'
        ];
        $this->docs[] = $doc;
        return $doc;
    }
}