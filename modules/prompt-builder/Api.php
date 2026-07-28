<?php
namespace AIStudio\Modules\PromptBuilder;

use AIStudio\Modules\PromptBuilder\Services\PromptService;
use AIStudio\Modules\PromptBuilder\Services\TemplateService;

class Api
{
    public function __construct(
        private PromptService $promptService,
        private TemplateService $templates
    ) {}

    public function handleAction(string $action, array $params): array
    {
        return match($action) {
            'create' => $this->handleCreate($params),
            'get' => $this->handleGet($params),
            'list' => $this->handleList($params),
            'update' => $this->handleUpdate($params),
            'delete' => $this->handleDelete($params),
            'clone' => $this->handleClone($params),
            'search' => $this->handleSearch($params),
            'record-usage' => $this->handleRecordUsage($params),
            'get-templates' => $this->handleGetTemplates($params),
            'apply-template' => $this->handleApplyTemplate($params),
            default => ['ok' => false, 'error' => "Unknown action: {$action}"]
        };
    }

    private function handleCreate(array $params): array
    {
        $title = $params['title'] ?? null;
        $content = $params['content'] ?? null;
        $metadata = $params['metadata'] ?? null;

        if (!$title || !$content) {
            return ['ok' => false, 'error' => 'title and content required'];
        }

        return $this->promptService->createPrompt($title, $content, $metadata);
    }

    private function handleGet(array $params): array
    {
        $id = $params['id'] ?? $params['prompt_id'] ?? null;
        if (!$id) {
            return ['ok' => false, 'error' => 'id required'];
        }

        return $this->promptService->getPrompt($id);
    }

    private function handleList(array $params): array
    {
        $category = $params['category'] ?? null;
        $filters = ['starred' => $params['starred'] ?? false];

        return $this->promptService->listPrompts($category, $filters);
    }

    private function handleUpdate(array $params): array
    {
        $id = $params['id'] ?? null;
        $content = $params['content'] ?? null;

        if (!$id || !$content) {
            return ['ok' => false, 'error' => 'id and content required'];
        }

        return $this->promptService->updatePrompt($id, $content);
    }

    private function handleDelete(array $params): array
    {
        $id = $params['id'] ?? null;
        if (!$id) {
            return ['ok' => false, 'error' => 'id required'];
        }

        return $this->promptService->deletePrompt($id);
    }

    private function handleClone(array $params): array
    {
        $id = $params['id'] ?? null;
        $title = $params['title'] ?? null;

        if (!$id || !$title) {
            return ['ok' => false, 'error' => 'id and title required'];
        }

        return $this->promptService->clonePrompt($id, $title);
    }

    private function handleSearch(array $params): array
    {
        $query = $params['query'] ?? null;
        if (!$query) {
            return ['ok' => false, 'error' => 'query required'];
        }

        return $this->promptService->searchPrompts($query);
    }

    private function handleRecordUsage(array $params): array
    {
        $id = $params['id'] ?? null;
        if (!$id) {
            return ['ok' => false, 'error' => 'id required'];
        }

        return $this->promptService->recordUsage($id);
    }

    private function handleGetTemplates(array $params): array
    {
        $templates = $this->templates->getTemplates();
        return ['ok' => true, 'data' => $templates];
    }

    private function handleApplyTemplate(array $params): array
    {
        $template = $params['template'] ?? null;
        $variables = $params['variables'] ?? [];

        if (!$template) {
            return ['ok' => false, 'error' => 'template required'];
        }

        $tmpl = $this->templates->getTemplate($template);
        if (!$tmpl) {
            return ['ok' => false, 'error' => 'Template not found'];
        }

        $result = $this->templates->replaceVariables($tmpl['template'], $variables);
        return ['ok' => true, 'data' => $result];
    }
}
