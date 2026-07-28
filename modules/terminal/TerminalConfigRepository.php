<?php
namespace AIStudio\Modules\Terminal;

class TerminalConfigRepository
{
    private TerminalRepository $repository;

    public function __construct(TerminalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getPreferences(): array
    {
        $config = $this->repository->getConfig();
        return $config['preferences'] ?? [
            'theme' => 'dark',
            'fontSize' => 14,
            'tabSize' => 4,
        ];
    }

    public function setPreferences(array $preferences): void
    {
        $config = $this->repository->getConfig();
        $config['preferences'] = array_merge($config['preferences'] ?? [], $preferences);
        $this->repository->saveConfig($config);
    }

    public function getTheme(): string
    {
        return $this->getPreferences()['theme'] ?? 'dark';
    }

    public function setTheme(string $theme): void
    {
        $preferences = $this->getPreferences();
        $preferences['theme'] = $theme;
        $this->setPreferences($preferences);
    }
}
