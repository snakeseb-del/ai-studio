<?php
namespace AIStudio\Modules\PromptBuilder;

use AIStudio\Services\ServiceContainer;

class Controller
{
    private Service $service;

    public function __construct(?ServiceContainer $c = null)
    {
        if ($c) {
            $this->service = new Service($c);
        } else {
            $this->service = new Service(new ServiceContainer());
        }
    }

    public function index(): string
    {
        $data = $this->service->getViewData();
        return $this->renderView('index', $data);
    }

    public function adminList(): string
    {
        return $this->renderView('admin', []);
    }

    public function apiGet(array $params = []): array
    {
        $action = $params['action'] ?? 'list';
        return $this->service->handleApiAction($action, $params);
    }

    private function renderView(string $view, array $data): string
    {
        $file = __DIR__ . "/Views/{$view}.php";
        if (!file_exists($file)) {
            return "View not found: {$view}";
        }

        ob_start();
        try {
            extract($data);
            include $file;
            return ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            return "Error rendering view: {$e->getMessage()}";
        }
    }
}
