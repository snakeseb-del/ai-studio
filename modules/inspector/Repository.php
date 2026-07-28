<?php
namespace AIStudio\Modules\Inspector;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private ServiceContainer $container;
    private string $prefsFile;

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->prefsFile = AI_STUDIO_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'inspector-prefs.json';
    }

    public function loadPreferences(): array
    {
        if (!is_file($this->prefsFile)) {
            return [];
        }
        $raw = @file_get_contents($this->prefsFile);
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    public function savePreferences(array $prefs): bool
    {
        @file_put_contents($this->prefsFile, json_encode($prefs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return true;
    }
}
