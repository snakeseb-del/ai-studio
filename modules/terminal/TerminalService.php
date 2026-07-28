<?php
namespace AIStudio\Modules\Terminal;

class TerminalService
{
    private TerminalRepository $repository;
    private TerminalSecurityService $security;
    private TerminalSessionManager $sessionManager;
    private TerminalHistoryManager $historyManager;
    private TerminalProcessManager $processManager;
    private TerminalStreamService $stream;
    private TerminalEnvironmentService $environment;
    private TerminalCompletionService $completion;
    private TerminalLogger $logger;

    public function __construct(
        TerminalRepository $repository,
        TerminalSecurityService $security,
        TerminalSessionManager $sessionManager,
        TerminalHistoryManager $historyManager,
        TerminalProcessManager $processManager,
        TerminalStreamService $stream,
        TerminalEnvironmentService $environment,
        TerminalCompletionService $completion,
        ?TerminalLogger $logger = null
    ) {
        $this->repository = $repository;
        $this->security = $security;
        $this->sessionManager = $sessionManager;
        $this->historyManager = $historyManager;
        $this->processManager = $processManager;
        $this->stream = $stream;
        $this->environment = $environment;
        $this->completion = $completion;
        $this->logger = $logger ?? new TerminalLogger();
    }

    public function createSession(string $label = 'Terminal'): array
    {
        $session = $this->sessionManager->createSession($label);
        $this->logger->logSessionCreation($session['id'], $session['label'], $session['cwd']);
        return $session;
    }

    public function closeSession(string $sessionId): bool
    {
        $session = $this->getSession($sessionId);
        if ($session) {
            $this->logger->logSessionClosure($sessionId, $session['label']);
        }
        return $this->sessionManager->closeSession($sessionId);
    }

    public function listSessions(): array
    {
        return $this->sessionManager->listSessions();
    }

    public function getSession(string $sessionId): ?array
    {
        return $this->sessionManager->getSession($sessionId);
    }

    public function activateSession(string $sessionId): ?array
    {
        return $this->sessionManager->activateSession($sessionId);
    }

    public function runCommand(string $sessionId, string $command, ?int $timeout = null): array
    {
        $session = $this->getSession($sessionId);
        if ($session === null) {
            $this->logger->logError(sprintf('Session not found: %s', $sessionId));
            return ['ok' => false, 'error' => 'Session non trouvée.'];
        }

        $cwd = $session['cwd'] ?? $this->environment->getDefaultWorkingDirectory();
        $errors = $this->security->validateCommand($command, $cwd);
        if (!empty($errors)) {
            $this->logger->logSecurityViolation($sessionId, $command, $errors);
            return ['ok' => false, 'errors' => $errors];
        }

        $processId = bin2hex(random_bytes(8));
        $this->logger->logCommandExecution($sessionId, $command, $processId, $cwd);

        $result = $this->processManager->execute($processId, $this->environment->normalizeCommand($command), $cwd, $timeout);
        if ($result['ok']) {
            $this->historyManager->recordCommand($sessionId, $command);
            return array_merge($result, ['process_id' => $processId]);
        }

        $this->logger->logError(sprintf('Failed to execute command: %s', $command));
        return $result;
    }

    public function getOutput(string $processId): array
    {
        return [
            'stdout' => $this->stream->readOutput($processId, 'stdout'),
            'stderr' => $this->stream->readOutput($processId, 'stderr'),
            'meta' => $this->repository->getProcessMeta($processId),
        ];
    }

    public function stopProcess(string $processId): array
    {
        $ok = $this->processManager->stop($processId);
        if ($ok) {
            $this->logger->logProcessTermination($processId);
        }
        return ['ok' => $ok];
    }

    public function getConfig(): array
    {
        if (method_exists($this->repository, 'getConfig')) {
            return $this->repository->getConfig();
        }
        return [];
    }

    public function getHistory(string $sessionId): array
    {
        return $this->historyManager->getHistory($sessionId);
    }

    public function getFavorites(string $sessionId): array
    {
        return $this->historyManager->getFavorites($sessionId);
    }

    public function getAvailableShells(): array
    {
        return $this->environment->getAvailableShells();
    }

    public function getDefaultWorkingDirectory(): string
    {
        return $this->environment->getDefaultWorkingDirectory();
    }

    public function getCompletion(string $input): array
    {
        return $this->completion->complete($input);
    }

    public function changeDirectory(string $sessionId, string $path): array
    {
        $session = $this->getSession($sessionId);
        if ($session === null) {
            return ['ok' => false, 'error' => 'Session non trouvée.'];
        }

        if (!is_dir($path)) {
            return ['ok' => false, 'error' => 'Le répertoire n\'existe pas.'];
        }

        $sessions = $this->repository->getSessions();
        $sessions[$sessionId]['cwd'] = realpath($path) ?: $path;
        $this->repository->saveSessions($sessions);

        return ['ok' => true, 'cwd' => $sessions[$sessionId]['cwd']];
    }

    public function addFavorite(string $sessionId, string $command): array
    {
        try {
            $this->historyManager->addFavorite($sessionId, $command);
            return ['ok' => true];
        } catch (\Throwable $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public function removeFavorite(string $sessionId, string $command): array
    {
        $history = $this->repository->getHistory();
        $favorites = $history[$sessionId]['favorites'] ?? [];
        $key = array_search($command, $favorites, true);
        if ($key !== false) {
            unset($favorites[$key]);
            $history[$sessionId]['favorites'] = array_values($favorites);
            $this->repository->saveHistory($history);
            return ['ok' => true];
        }
        return ['ok' => false, 'error' => 'Favori non trouvé.'];
    }

    public function searchHistory(string $sessionId, string $query): array
    {
        return $this->historyManager->search($sessionId, $query);
    }

    public function clearHistory(string $sessionId): array
    {
        $history = $this->repository->getHistory();
        unset($history[$sessionId]['commands']);
        $this->repository->saveHistory($history);
        return ['ok' => true];
    }

    public function renameSession(string $sessionId, string $newLabel): array
    {
        $session = $this->getSession($sessionId);
        if ($session === null) {
            return ['ok' => false, 'error' => 'Session non trouvée.'];
        }

        $sessions = $this->repository->getSessions();
        $sessions[$sessionId]['label'] = trim($newLabel) ?: 'Terminal';
        $this->repository->saveSessions($sessions);

        return ['ok' => true, 'session' => $sessions[$sessionId]];
    }
}
