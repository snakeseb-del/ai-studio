<?php
namespace AIStudio\Modules\Terminal;

class TerminalStreamService
{
    private TerminalRepository $repository;

    public function __construct(TerminalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function appendOutput(string $processId, string $output, string $stream = 'stdout'): void
    {
        $path = $stream === 'stderr' ? $this->repository->getProcessErrorPath($processId) : $this->repository->getProcessOutputPath($processId);
        @file_put_contents($path, $output, FILE_APPEND | LOCK_EX);
    }

    public function readOutput(string $processId, string $stream = 'stdout'): string
    {
        $path = $stream === 'stderr' ? $this->repository->getProcessErrorPath($processId) : $this->repository->getProcessOutputPath($processId);
        if (!is_file($path)) {
            return '';
        }
        return (string) file_get_contents($path);
    }
}
