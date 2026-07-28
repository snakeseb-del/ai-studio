<?php
namespace AIStudio\Modules\Connection;

class Controller
{
    public function index(): string
    {
        return $this->renderView('index');
    }

    public function adminList(): string
    {
        return $this->renderView('admin');
    }

    private function renderView(string $name): string
    {
        $path = __DIR__ . '/Views/' . $name . '.php';
        if (file_exists($path)) {
            return include $path;
        }
        return "<h1>Connection - {$name}</h1>";
    }
}
