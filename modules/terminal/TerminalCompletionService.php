<?php
namespace AIStudio\Modules\Terminal;

class TerminalCompletionService
{
    private TerminalEnvironmentService $environment;

    public function __construct(TerminalEnvironmentService $environment)
    {
        $this->environment = $environment;
    }

    public function complete(string $input): array
    {
        $normalized = trim($input);
        $parts = preg_split('/\s+/', $normalized);
        $suggestions = [];

        $commands = [
            'php', 'composer', 'git', 'npm', 'node', 'python', 'pwsh', 'cmd', 'bash', 'ls', 'cd', 'clear', 'exit', 'pwd', 'cat', 'echo', 'mkdir', 'rm', 'cp', 'mv', 'npm install', 'composer install', 'git status', 'git pull', 'git checkout'
        ];

        foreach ($commands as $command) {
            if ($command !== '' && str_starts_with($command, $normalized)) {
                $suggestions[] = $command;
            }
        }

        if (count($suggestions) === 0 && count($parts) === 1) {
            foreach ($this->environment->getAvailableShells() as $shell) {
                if (str_starts_with($shell, $normalized)) {
                    $suggestions[] = $shell;
                }
            }
        }

        return array_slice(array_unique($suggestions), 0, 20);
    }
}
