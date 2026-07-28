<?php
namespace AIStudio\Modules\Terminal;

class Api
{
    private TerminalService $terminal;

    public function __construct(TerminalService $terminal)
    {
        $this->terminal = $terminal;
    }

    public function handleAction(string $action, array $params = []): array
    {
        $action = trim($action ?: ($params['action'] ?? 'status'));

        return match ($action) {
            'create-session' => $this->createSession($params),
            'close-session' => $this->closeSession($params),
            'activate-session' => $this->activateSession($params),
            'list-sessions' => $this->listSessions(),
            'get-session' => $this->getSession($params),
            'rename-session' => $this->renameSession($params),
            'execute' => $this->execute($params),
            'output' => $this->getOutput($params),
            'stop' => $this->stopProcess($params),
            'change-dir' => $this->changeDirectory($params),
            'history' => $this->getHistory($params),
            'search-history' => $this->searchHistory($params),
            'clear-history' => $this->clearHistory($params),
            'add-favorite' => $this->addFavorite($params),
            'remove-favorite' => $this->removeFavorite($params),
            'get-favorites' => $this->getFavorites($params),
            'complete' => $this->getCompletion($params),
            'config' => $this->getConfig(),
            'status' => $this->getStatus(),
            default => ['ok' => false, 'error' => 'Action inconnue: ' . $action],
        };
    }

    private function createSession(array $params): array
    {
        $label = $params['label'] ?? 'Terminal';
        $session = $this->terminal->createSession((string) $label);
        return ['ok' => true, 'session' => $session];
    }

    private function closeSession(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $ok = $this->terminal->closeSession($sessionId);
        return ['ok' => $ok];
    }

    private function activateSession(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $session = $this->terminal->activateSession($sessionId);
        return ['ok' => $session !== null, 'session' => $session];
    }

    private function listSessions(): array
    {
        return ['ok' => true, 'sessions' => $this->terminal->listSessions()];
    }

    private function getSession(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $session = $this->terminal->getSession($sessionId);
        return ['ok' => $session !== null, 'session' => $session];
    }

    private function renameSession(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $newLabel = (string) ($params['label'] ?? $params['new_label'] ?? '');
        return $this->terminal->renameSession($sessionId, $newLabel);
    }

    private function execute(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $command = (string) ($params['command'] ?? '');
        $timeout = isset($params['timeout']) ? (int) $params['timeout'] : null;
        return $this->terminal->runCommand($sessionId, $command, $timeout);
    }

    private function getOutput(array $params): array
    {
        $processId = (string) ($params['process_id'] ?? $params['processId'] ?? '');
        return $this->terminal->getOutput($processId);
    }

    private function stopProcess(array $params): array
    {
        $processId = (string) ($params['process_id'] ?? $params['processId'] ?? '');
        return $this->terminal->stopProcess($processId);
    }

    private function changeDirectory(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $path = (string) ($params['path'] ?? $params['dir'] ?? '');
        return $this->terminal->changeDirectory($sessionId, $path);
    }

    private function getHistory(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $limit = isset($params['limit']) ? (int) $params['limit'] : 50;
        $history = $this->terminal->getHistory($sessionId);
        return ['ok' => true, 'history' => array_slice($history, 0, $limit)];
    }

    private function searchHistory(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $query = (string) ($params['query'] ?? '');
        $results = $this->terminal->searchHistory($sessionId, $query);
        return ['ok' => true, 'results' => $results];
    }

    private function clearHistory(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        return $this->terminal->clearHistory($sessionId);
    }

    private function addFavorite(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $command = (string) ($params['command'] ?? '');
        return $this->terminal->addFavorite($sessionId, $command);
    }

    private function removeFavorite(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $command = (string) ($params['command'] ?? '');
        return $this->terminal->removeFavorite($sessionId, $command);
    }

    private function getFavorites(array $params): array
    {
        $sessionId = (string) ($params['session_id'] ?? $params['sessionId'] ?? '');
        $favorites = $this->terminal->getFavorites($sessionId);
        return ['ok' => true, 'favorites' => $favorites];
    }

    private function getCompletion(array $params): array
    {
        $input = (string) ($params['input'] ?? '');
        $suggestions = $this->terminal->getCompletion($input);
        return ['ok' => true, 'suggestions' => $suggestions];
    }

    private function getConfig(): array
    {
        $config = $this->terminal->getConfig();
        return ['ok' => true, 'config' => $config];
    }

    private function getStatus(): array
    {
        return [
            'ok' => true,
            'sessions' => $this->terminal->listSessions(),
            'available_shells' => $this->terminal->getAvailableShells(),
            'default_cwd' => $this->terminal->getDefaultWorkingDirectory(),
        ];
    }
}
