<?php
namespace AIStudio\Modules\AgentManager;

use AIStudio\Services\ServiceContainer;

class Controller
{
    private Service $service;

    public function __construct(?ServiceContainer $c = null)
    {
        $this->service = new Service($c ?? new ServiceContainer());
    }

    public function index(): string
    {
        $data = ['agents' => $this->service->listAgents()['data'] ?? []];
        ob_start();
        extract($data);
        include __DIR__ . '/Views/agent-manager.php';
        return ob_get_clean();
    }

    public function adminList(): string
    {
        return '<h1>Agent Manager Admin</h1>';
    }

    public function apiGet(array $params = []): array
    {
        if (!empty($_GET)) {
            $params = array_merge($params, $_GET);
        }

        $body = file_get_contents('php://input');
        if ($body) {
            $bodyParams = json_decode($body, true);
            if (is_array($bodyParams)) {
                $params = array_merge($params, $bodyParams);
            }
        }

        $action = $params['action'] ?? 'list';
        return $this->service->handleApiAction($action, $params);
    }
}