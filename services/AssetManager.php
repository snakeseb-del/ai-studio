<?php
namespace AIStudio\Services;

class AssetManager
{
    private array $assets = [];

    public function register(string $module, array $assetList): void
    {
        $this->assets[$module] = array_merge($this->assets[$module] ?? [], $assetList);
    }

    public function getAssets(string $module): array
    {
        return $this->assets[$module] ?? [];
    }

    public function renderCss(string $module): string
    {
        $out = '';
        foreach ($this->getAssets($module)['css'] ?? [] as $css) {
            $out .= '<link rel="stylesheet" href="' . htmlspecialchars($css) . '">' . "\n";
        }
        return $out;
    }

    public function renderJs(string $module): string
    {
        $out = '';
        foreach ($this->getAssets($module)['js'] ?? [] as $js) {
            $out .= '<script src="' . htmlspecialchars($js) . '"></script>' . "\n";
        }
        return $out;
    }
}
