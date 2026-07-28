<?php
namespace AIStudio\Modules\Terminal;

class TerminalEnvironmentService
{
    public function getDefaultWorkingDirectory(): string
    {
        return realpath(AI_STUDIO_PATH) ?: AI_STUDIO_PATH;
    }

    public function getAvailableShells(): array
    {
        $shells = ['php', 'composer', 'git', 'npm', 'node'];
        if ($this->isWindows()) {
            $shells[] = 'pwsh';
            $shells[] = 'cmd';
        } else {
            $shells[] = 'bash';
            $shells[] = 'zsh';
        }
        return array_values(array_unique($shells));
    }

    public function isWindows(): bool
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }

    public function normalizeCommand(string $command): string
    {
        return trim($command);
    }
}
