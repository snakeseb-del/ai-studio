<?php
namespace AIStudio\Modules\FileExplorer;

use AIStudio\Services\ServiceContainer;

class Service
{
    private ServiceContainer $container;
    private Repository $repository;

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->repository = new Repository($container);
    }

    public function getViewData(): array
    {
        return [
            'basePath' => realpath(AI_STUDIO_PATH) ?: AI_STUDIO_PATH,
            'root' => $this->repository->getRootDirectory(),
            'items' => $this->repository->listDirectory($this->repository->getRootDirectory()),
            'breadcrumbs' => $this->repository->getBreadcrumbs($this->repository->getRootDirectory()),
        ];
    }

    public function handleApiAction(string $action, array $params): array
    {
        try {
            switch ($action) {
                case 'list':
                    $path = $params['path'] ?? $this->repository->getRootDirectory();
                    return ['ok' => true, 'items' => $this->repository->listDirectory($path), 'breadcrumbs' => $this->repository->getBreadcrumbs($path)];
                case 'preview':
                    return ['ok' => true, 'preview' => $this->repository->previewFile($params['path'] ?? '')];
                case 'upload':
                    return ['ok' => true, 'message' => $this->repository->uploadFile($params['path'] ?? '', $params['name'] ?? '', $params['content'] ?? '')];
                case 'rename':
                    return ['ok' => true, 'message' => $this->repository->renameItem($params['path'] ?? '', $params['name'] ?? '')];
                case 'delete':
                    return ['ok' => true, 'message' => $this->repository->deleteItem($params['path'] ?? '')];
                case 'mkdir':
                    return ['ok' => true, 'message' => $this->repository->createDirectory($params['path'] ?? '', $params['name'] ?? '')];
                case 'copy':
                    return ['ok' => true, 'message' => $this->repository->copyItem($params['path'] ?? '', $params['destination'] ?? '')];
                case 'move':
                    return ['ok' => true, 'message' => $this->repository->moveItem($params['path'] ?? '', $params['destination'] ?? '')];
                default:
                    return ['ok' => false, 'error' => 'Unknown action'];
            }
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }
}
