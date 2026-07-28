<?php
namespace AIStudio\Modules\Terminal;

class TerminalProcessManager
{
    private TerminalRepository $repository;
    private TerminalSecurityService $security;
    private TerminalStreamService $stream;
    private int $defaultTimeout;

    public function __construct(
        TerminalRepository $repository,
        TerminalSecurityService $security,
        TerminalStreamService $stream,
        int $defaultTimeout = 30
    ) {
        $this->repository = $repository;
        $this->security = $security;
        $this->stream = $stream;
        $this->defaultTimeout = $defaultTimeout;
    }

    public function execute(string $processId, string $command, string $cwd, ?int $timeout = null): array
    {
        $timeout = $timeout ?? $this->defaultTimeout;
        $parts = $this->buildCommandParts($command);
        $payload = $this->createProcessMeta($processId, $command, $cwd, $timeout);
        $this->repository->saveProcessMeta($processId, $payload);

        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $pipes = [];
        $process = @proc_open($parts, $descriptorSpec, $pipes, $cwd);
        if (!is_resource($process)) {
            return ['ok' => false, 'error' => 'Impossible de démarrer le processus.'];
        }

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $outputPath = $this->repository->getProcessOutputPath($processId);
        $errorPath = $this->repository->getProcessErrorPath($processId);
        @file_put_contents($outputPath, '');
        @file_put_contents($errorPath, '');

        $status = proc_get_status($process);
        $payload['pid'] = $status['pid'] ?? null;
        $payload['status'] = 'running';
        $payload['started_at'] = date('c');
        $this->repository->saveProcessMeta($processId, $payload);

        $start = time();
        $exitCode = null;

        while (true) {
            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            if ($stdout !== false && $stdout !== '') {
                $this->stream->appendOutput($processId, $stdout, 'stdout');
            }
            if ($stderr !== false && $stderr !== '') {
                $this->stream->appendOutput($processId, $stderr, 'stderr');
            }

            $status = proc_get_status($process);
            if (!$status['running']) {
                $exitCode = $status['exitcode'];
                $payload['pid'] = $status['pid'] ?? $payload['pid'];
                break;
            }

            if ((time() - $start) >= $timeout) {
                proc_terminate($process);
                $payload['status'] = 'timeout';
                $this->repository->saveProcessMeta($processId, $payload);
                return ['ok' => false, 'error' => 'Timeout dépassé.'];
            }

            usleep(100000);
        }

        foreach ($pipes as $pipe) {
            @fclose($pipe);
        }
        @proc_close($process);

        $payload['status'] = 'finished';
        $payload['exit_code'] = $exitCode;
        $payload['ended_at'] = date('c');
        $this->repository->saveProcessMeta($processId, $payload);

        return ['ok' => true, 'exit_code' => $exitCode];
    }

    public function stop(string $processId): bool
    {
        $meta = $this->repository->getProcessMeta($processId);
        $pid = $meta['pid'] ?? null;
        if ($pid === null) {
            return false;
        }

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            exec("taskkill /F /PID {intval($pid)} 2>NUL", $output, $result);
            $ok = $result === 0;
        } else {
            $ok = posix_kill((int) $pid, SIGTERM);
        }

        if ($ok) {
            $meta['status'] = 'stopped';
            $this->repository->saveProcessMeta($processId, $meta);
        }

        return $ok;
    }

    private function buildCommandParts(string $command): string
    {
        if ($this->isWindows()) {
            return 'cmd /C ' . $command;
        }
        return $command;
    }

    private function createProcessMeta(string $processId, string $command, string $cwd, int $timeout): array
    {
        return [
            'id' => $processId,
            'command' => $command,
            'cwd' => $cwd,
            'timeout' => $timeout,
            'status' => 'initialized',
            'pid' => null,
            'created_at' => date('c'),
        ];
    }

    private function isWindows(): bool
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }
}
