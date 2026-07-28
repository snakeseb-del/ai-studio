<?php
namespace AIStudio\Modules\Terminal;

class TerminalHistoryManager
{
    private TerminalRepository $repository;
    private const HISTORY_LIMIT = 200;

    public function __construct(TerminalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function recordCommand(string $sessionId, string $command): void
    {
        $history = $this->repository->getHistory();
        $history[$sessionId]['commands'] = $history[$sessionId]['commands'] ?? [];
        $history[$sessionId]['commands'][] = [
            'command' => $command,
            'executed_at' => date('c'),
        ];
        $history[$sessionId]['commands'] = array_slice($history[$sessionId]['commands'], -self::HISTORY_LIMIT);
        $this->repository->saveHistory($history);
    }

    public function getHistory(string $sessionId, int $limit = 50): array
    {
        $history = $this->repository->getHistory();
        $entries = $history[$sessionId]['commands'] ?? [];
        return array_slice(array_reverse($entries), 0, $limit);
    }

    public function addFavorite(string $sessionId, string $command): void
    {
        $history = $this->repository->getHistory();
        $history[$sessionId]['favorites'] = $history[$sessionId]['favorites'] ?? [];
        if (!in_array($command, $history[$sessionId]['favorites'], true)) {
            array_unshift($history[$sessionId]['favorites'], $command);
            $history[$sessionId]['favorites'] = array_slice($history[$sessionId]['favorites'], 0, 50);
            $this->repository->saveHistory($history);
        }
    }

    public function getFavorites(string $sessionId): array
    {
        $history = $this->repository->getHistory();
        return $history[$sessionId]['favorites'] ?? [];
    }

    public function search(string $sessionId, string $query, int $limit = 20): array
    {
        $entries = array_merge($this->getHistory($sessionId, $limit), $this->getFavorites($sessionId));
        $query = trim($query);
        if ($query === '') {
            return array_slice($entries, 0, $limit);
        }
        $matches = [];
        foreach ($entries as $entry) {
            $command = $entry['command'] ?? $entry;
            if (stripos($command, $query) !== false) {
                $matches[] = $entry;
            }
        }
        return array_slice($matches, 0, $limit);
    }
}
