<?php
namespace AIStudio\Modules\Terminal;

class TerminalRepository
{
    private string $basePath;

    public function __construct()
    {
        $this->basePath = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'terminal';
        $this->ensureStorage();
    }

    private function ensureStorage(): void
    {
        if (!is_dir($this->basePath)) {
            @mkdir($this->basePath, 0755, true);
        }
        if (!is_dir($this->basePath . DIRECTORY_SEPARATOR . 'processes')) {
            @mkdir($this->basePath . DIRECTORY_SEPARATOR . 'processes', 0755, true);
        }
    }

    public function getSessions(): array
    {
        $data = $this->readJson('sessions.json');
        return $data['sessions'] ?? [];
    }

    public function saveSessions(array $sessions): void
    {
        $this->writeJson('sessions.json', ['sessions' => $sessions]);
    }

    public function getHistory(): array
    {
        $data = $this->readJson('history.json');
        return $data['history'] ?? [];
    }

    public function saveHistory(array $history): void
    {
        $this->writeJson('history.json', ['history' => $history]);
    }

    public function getConfig(): array
    {
        return $this->readJson('config.json');
    }

    public function saveConfig(array $config): void
    {
        $this->writeJson('config.json', $config);
    }

    public function getProcessMeta(string $processId): array
    {
        $data = $this->readJson('processes.json');
        return $data['processes'][$processId] ?? [];
    }

    public function saveProcessMeta(string $processId, array $meta): void
    {
        $data = $this->readJson('processes.json');
        $data['processes'][$processId] = $meta;
        $this->writeJson('processes.json', $data);
    }

    public function getProcessOutputPath(string $processId): string
    {
        return $this->basePath . DIRECTORY_SEPARATOR . 'processes' . DIRECTORY_SEPARATOR . $processId . '.out';
    }

    public function getProcessErrorPath(string $processId): string
    {
        return $this->basePath . DIRECTORY_SEPARATOR . 'processes' . DIRECTORY_SEPARATOR . $processId . '.err';
    }

    public function getProcessMetaPath(string $processId): string
    {
        return $this->basePath . DIRECTORY_SEPARATOR . 'processes' . DIRECTORY_SEPARATOR . $processId . '.json';
    }

    private function readJson(string $fileName): array
    {
        $path = $this->basePath . DIRECTORY_SEPARATOR . $fileName;
        if (!is_file($path)) {
            return [];
        }
        $json = file_get_contents($path);
        if ($json === false) {
            return [];
        }
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function writeJson(string $fileName, array $data): void
    {
        $path = $this->basePath . DIRECTORY_SEPARATOR . $fileName;
        @file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}
