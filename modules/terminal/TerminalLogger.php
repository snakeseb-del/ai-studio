<?php
namespace AIStudio\Modules\Terminal;

use AIStudio\Services\Logger;

class TerminalLogger
{
    private Logger $logger;
    private string $moduleName = 'Terminal';

    public function __construct(?Logger $logger = null)
    {
        if ($logger === null) {
            $logPath = __DIR__ . '/../../storage/logs/terminal.log';
            @mkdir(dirname($logPath), 0755, true);
            $logger = new Logger($logPath);
        }
        $this->logger = $logger;
    }

    public function logCommandExecution(string $sessionId, string $command, string $processId, string $cwd): void
    {
        $this->logger->info(sprintf(
            '[%s] Session: %s | Command: %s | Process: %s | CWD: %s',
            $this->moduleName,
            substr($sessionId, 0, 8),
            $command,
            substr($processId, 0, 8),
            $cwd
        ));
    }

    public function logCommandOutput(string $processId, string $type, int $length): void
    {
        $this->logger->debug(sprintf(
            '[%s] Process: %s | %s output: %d bytes',
            $this->moduleName,
            substr($processId, 0, 8),
            strtoupper($type),
            $length
        ));
    }

    public function logProcessCompletion(string $processId, int $exitCode = 0): void
    {
        $this->logger->info(sprintf(
            '[%s] Process: %s completed with exit code: %d',
            $this->moduleName,
            substr($processId, 0, 8),
            $exitCode
        ));
    }

    public function logProcessTermination(string $processId): void
    {
        $this->logger->warning(sprintf(
            '[%s] Process: %s terminated',
            $this->moduleName,
            substr($processId, 0, 8)
        ));
    }

    public function logSessionCreation(string $sessionId, string $label, string $cwd): void
    {
        $this->logger->info(sprintf(
            '[%s] Session created: %s | Label: %s | CWD: %s',
            $this->moduleName,
            substr($sessionId, 0, 8),
            $label,
            $cwd
        ));
    }

    public function logSessionClosure(string $sessionId, string $label): void
    {
        $this->logger->info(sprintf(
            '[%s] Session closed: %s | Label: %s',
            $this->moduleName,
            substr($sessionId, 0, 8),
            $label
        ));
    }

    public function logSecurityViolation(string $sessionId, string $command, array $errors): void
    {
        $this->logger->critical(sprintf(
            '[%s] Security violation - Session: %s | Command: %s | Errors: %s',
            $this->moduleName,
            substr($sessionId, 0, 8),
            $command,
            implode(', ', $errors)
        ));
    }

    public function logError(string $message, ?\Throwable $exception = null): void
    {
        $msg = sprintf('[%s] %s', $this->moduleName, $message);
        if ($exception) {
            $msg .= ' | Exception: ' . $exception->getMessage();
        }
        $this->logger->error($msg);
    }

    public function logDebug(string $message): void
    {
        $this->logger->debug(sprintf('[%s] %s', $this->moduleName, $message));
    }
}
