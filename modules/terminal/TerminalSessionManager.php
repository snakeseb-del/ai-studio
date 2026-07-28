<?php
namespace AIStudio\Modules\Terminal;

class TerminalSessionManager
{
    private TerminalRepository $repository;
    private TerminalEnvironmentService $environment;

    public function __construct(TerminalRepository $repository, TerminalEnvironmentService $environment)
    {
        $this->repository = $repository;
        $this->environment = $environment;
    }

    public function createSession(string $label = 'Terminal'): array
    {
        $sessions = $this->repository->getSessions();
        $sessionId = bin2hex(random_bytes(8));
        $session = [
            'id' => $sessionId,
            'label' => trim($label) ?: 'Terminal',
            'created_at' => date('c'),
            'cwd' => $this->environment->getDefaultWorkingDirectory(),
            'active' => true,
            'history' => [],
            'status' => 'idle',
        ];
        foreach ($sessions as &$existing) {
            $existing['active'] = false;
        }
        $sessions[$sessionId] = $session;
        $this->repository->saveSessions($sessions);
        return $session;
    }

    public function closeSession(string $sessionId): bool
    {
        $sessions = $this->repository->getSessions();
        if (!isset($sessions[$sessionId])) {
            return false;
        }
        unset($sessions[$sessionId]);
        $this->repository->saveSessions($sessions);
        return true;
    }

    public function listSessions(): array
    {
        $sessions = $this->repository->getSessions();
        return array_values($sessions);
    }

    public function getSession(string $sessionId): ?array
    {
        $sessions = $this->repository->getSessions();
        return $sessions[$sessionId] ?? null;
    }

    public function activateSession(string $sessionId): ?array
    {
        $sessions = $this->repository->getSessions();
        if (!isset($sessions[$sessionId])) {
            return null;
        }
        foreach ($sessions as &$session) {
            $session['active'] = $session['id'] === $sessionId;
        }
        $this->repository->saveSessions($sessions);
        return $sessions[$sessionId];
    }
}
