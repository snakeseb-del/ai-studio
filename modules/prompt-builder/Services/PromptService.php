<?php
namespace AIStudio\Modules\PromptBuilder\Services;

use AIStudio\Services\Logger;
use AIStudio\Modules\PromptBuilder\Repository;

class PromptService
{
    private ?Logger $logger;

    public function __construct(
        private Repository $repository,
        private TemplateService $templates,
        private ValidationService $validator,
        ?Logger $logger = null
    ) {
        $this->logger = $logger;
    }

    public function createPrompt(string $title, string $content, ?array $metadata = null): array
    {
        try {
            $validation = $this->validator->validatePrompt($title, $content);
            if (!$validation['ok']) {
                return $validation;
            }

            $prompt = [
                'id' => $this->generateId(),
                'title' => $title,
                'content' => $content,
                'category' => $metadata['category'] ?? 'general',
                'tags' => $metadata['tags'] ?? [],
                'version' => 1,
                'created_at' => date('c'),
                'updated_at' => date('c'),
                'is_starred' => false,
                'usage_count' => 0,
                'tokens_estimate' => strlen($content) / 4,
                'metadata' => $metadata ?? [],
                'history' => []
            ];

            $this->repository->savePrompt($prompt);
            $this->logger?->info("Prompt created: {$prompt['id']}");

            return ['ok' => true, 'data' => $prompt];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to create prompt: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function getPrompt(string $id): array
    {
        try {
            $prompt = $this->repository->getPrompt($id);
            if (!$prompt) {
                return ['ok' => false, 'error' => 'Prompt not found'];
            }
            return ['ok' => true, 'data' => $prompt];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to get prompt: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function listPrompts(?string $category = null, ?array $filters = null): array
    {
        try {
            $prompts = $this->repository->listPrompts();

            if ($category) {
                $prompts = array_filter($prompts, 
                    fn($p) => ($p['category'] ?? 'general') === $category
                );
            }

            if ($filters) {
                if ($filters['starred'] ?? false) {
                    $prompts = array_filter($prompts, 
                        fn($p) => $p['is_starred'] ?? false
                    );
                }
                if ($filters['tags'] ?? null) {
                    $prompts = array_filter($prompts,
                        fn($p) => array_intersect($filters['tags'], $p['tags'] ?? [])
                    );
                }
            }

            usort($prompts, fn($a, $b) => 
                strtotime($b['updated_at']) - strtotime($a['updated_at'])
            );

            return ['ok' => true, 'data' => $prompts];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to list prompts: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function updatePrompt(string $id, string $content): array
    {
        try {
            $prompt = $this->repository->getPrompt($id);
            if (!$prompt) {
                return ['ok' => false, 'error' => 'Prompt not found'];
            }

            $validation = $this->validator->validatePrompt($prompt['title'], $content);
            if (!$validation['ok']) {
                return $validation;
            }

            $prompt['history'][] = [
                'version' => $prompt['version'],
                'content' => $prompt['content'],
                'updated_at' => $prompt['updated_at']
            ];

            $prompt['content'] = $content;
            $prompt['version']++;
            $prompt['updated_at'] = date('c');

            $this->repository->savePrompt($prompt);
            $this->logger?->info("Prompt updated: {$id}");

            return ['ok' => true, 'data' => $prompt];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to update prompt: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function deletePrompt(string $id): array
    {
        try {
            $this->repository->deletePrompt($id);
            $this->logger?->info("Prompt deleted: {$id}");
            return ['ok' => true];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to delete prompt: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function clonePrompt(string $id, string $newTitle): array
    {
        try {
            $original = $this->repository->getPrompt($id);
            if (!$original) {
                return ['ok' => false, 'error' => 'Prompt not found'];
            }

            $clone = $original;
            $clone['id'] = $this->generateId();
            $clone['title'] = $newTitle;
            $clone['version'] = 1;
            $clone['created_at'] = date('c');
            $clone['updated_at'] = date('c');
            $clone['history'] = [];

            $this->repository->savePrompt($clone);
            return ['ok' => true, 'data' => $clone];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to clone prompt: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function recordUsage(string $id): array
    {
        try {
            $prompt = $this->repository->getPrompt($id);
            if (!$prompt) {
                return ['ok' => false, 'error' => 'Prompt not found'];
            }

            $prompt['usage_count']++;
            $this->repository->savePrompt($prompt);

            return ['ok' => true, 'data' => $prompt];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to record usage: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function searchPrompts(string $query): array
    {
        try {
            $prompts = $this->repository->listPrompts();
            $results = [];

            foreach ($prompts as $prompt) {
                $score = 0;
                if (stripos($prompt['title'], $query) !== false) $score += 3;
                if (stripos($prompt['content'], $query) !== false) $score += 1;
                if (in_array($query, $prompt['tags'] ?? [])) $score += 2;

                if ($score > 0) {
                    $results[] = ['prompt' => $prompt, 'score' => $score];
                }
            }

            usort($results, fn($a, $b) => $b['score'] - $a['score']);
            return ['ok' => true, 'data' => $results];
        } catch (\Throwable $e) {
            $this->logger?->error("Failed to search prompts: {$e->getMessage()}");
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    private function generateId(): string
    {
        return 'pmt_' . substr(md5(uniqid(mt_rand(), true)), 0, 12);
    }
}
