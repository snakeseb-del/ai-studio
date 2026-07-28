<?php
namespace AIStudio\Modules\Terminal;

class TerminalSecurityService
{
    private string $workspaceRoot;
    private array $blacklist = [
        '/rm\s+-rf/i',
        '/rm\s+-r/i',
        '/rm\s+-f/i',
        '/format\s+c:/i',
        '/shutdown/i',
        '/reboot/i',
        '/del\s+\/f/i',
        '/mkfs/i',
        '/diskpart/i',
        '/shutdown\b/i',
        '/reboot\b/i',
        '/:(){.*};/i',
        '/\btruncate\b/i',
        '/\bps\b.*-f/i',
        '/>\s*\/dev\//i',
    ];

    public function __construct()
    {
        $this->workspaceRoot = realpath(AI_STUDIO_PATH) ?: AI_STUDIO_PATH;
    }

    public function validateCommand(string $command, string $cwd): array
    {
        $errors = [];
        $trimmed = trim($command);
        if ($trimmed === '') {
            $errors[] = 'La commande est vide.';
            return $errors;
        }

        foreach ($this->blacklist as $pattern) {
            if (preg_match($pattern, $trimmed)) {
                $errors[] = 'Commande interdite détectée.';
                break;
            }
        }

        $resolved = $this->resolvePath($cwd, $cwd);
        if ($resolved === null || !$this->isPathInsideWorkspace($resolved)) {
            $errors[] = 'Répertoire de travail invalide.';
        }

        $this->validateCdUsage($trimmed, $cwd, $errors);

        return $errors;
    }

    private function validateCdUsage(string $command, string $cwd, array &$errors): void
    {
        if (preg_match_all('/\bcd\b\s+(?:["\']?)([^"\'\s]+)(?:["\']?)/i', $command, $matches)) {
            foreach ($matches[1] as $path) {
                $path = trim($path, '"\'');
                $resolved = $this->resolvePath($path, $cwd);
                if ($resolved === null || !$this->isPathInsideWorkspace($resolved)) {
                    $errors[] = 'Navigation hors de l’espace de travail interdite.';
                    return;
                }
            }
        }
    }

    public function isPathInsideWorkspace(string $path): bool
    {
        $normalizedRoot = rtrim(str_replace('\\', '/', $this->workspaceRoot), '/') . '/';
        $normalizedPath = rtrim(str_replace('\\', '/', $path), '/') . '/';
        return str_starts_with($normalizedPath, $normalizedRoot);
    }

    public function resolvePath(string $path, string $cwd = ''): ?string
    {
        if ($path === '') {
            return $cwd !== '' ? realpath($cwd) ?: null : $this->workspaceRoot;
        }
        if (!preg_match('/^(?:[A-Za-z]:|\\\\|\/)/', $path)) {
            $base = $cwd !== '' ? $cwd : $this->workspaceRoot;
            $path = rtrim($base, "\\/") . DIRECTORY_SEPARATOR . $path;
        }
        $real = realpath($path);
        return $real !== false ? $real : null;
    }
}
