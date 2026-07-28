<?php
namespace AIStudio\Modules\FileExplorer;

use AIStudio\Services\ServiceContainer;

class Repository
{
    private ServiceContainer $container;
    private string $rootDirectory;
    private array $allowedExtensions = ['txt', 'md', 'json', 'php', 'html', 'css', 'js', 'xml', 'log'];

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->rootDirectory = AI_STUDIO_PATH;
    }

    public function getRootDirectory(): string
    {
        return $this->rootDirectory;
    }

    public function listDirectory(string $path): array
    {
        $path = $this->normalizePath($path);
        if (!is_dir($path)) {
            throw new \RuntimeException('Directory not found: ' . $path);
        }

        $items = [];
        $entries = scandir($path);
        if (!is_array($entries)) {
            return [];
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $fullPath = $path . DIRECTORY_SEPARATOR . $entry;
            $items[] = [
                'name' => $entry,
                'path' => $this->toRelativePath($fullPath),
                'is_dir' => is_dir($fullPath),
                'size' => is_file($fullPath) ? filesize($fullPath) : 0,
                'modified' => filemtime($fullPath) ?: 0,
            ];
        }

        usort($items, function ($a, $b) {
            if ($a['is_dir'] !== $b['is_dir']) {
                return $a['is_dir'] ? -1 : 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });

        return $items;
    }

    public function getBreadcrumbs(string $path): array
    {
        $path = $this->normalizePath($path);
        $segments = explode(DIRECTORY_SEPARATOR, trim(str_replace($this->rootDirectory, '', $path), DIRECTORY_SEPARATOR));
        $crumbs = [];
        $acc = $this->rootDirectory;
        $crumbs[] = ['label' => basename($this->rootDirectory) ?: 'root', 'path' => $this->toRelativePath($acc)];
        foreach ($segments as $segment) {
            if ($segment === '') {
                continue;
            }
            $acc .= DIRECTORY_SEPARATOR . $segment;
            $crumbs[] = ['label' => $segment, 'path' => $this->toRelativePath($acc)];
        }
        return $crumbs;
    }

    public function previewFile(string $path): array
    {
        $path = $this->normalizePath($path);
        if (!is_file($path)) {
            throw new \RuntimeException('File not found: ' . $path);
        }
        $content = file_get_contents($path);
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $preview = [
            'name' => basename($path),
            'path' => $this->toRelativePath($path),
            'is_text' => in_array($extension, $this->allowedExtensions, true),
            'content' => null,
            'html' => null,
        ];
        if ($preview['is_text'] && $content !== false) {
            $preview['content'] = substr($content, 0, 20000);
            $preview['html'] = htmlspecialchars($preview['content']);
        }
        return $preview;
    }

    public function uploadFile(string $path, string $name, string $content): string
    {
        $dir = $this->normalizePath($path);
        if (!is_dir($dir)) {
            throw new \RuntimeException('Upload path invalid: ' . $dir);
        }
        $filename = basename($name ?: 'uploaded.txt');
        $target = $dir . DIRECTORY_SEPARATOR . $filename;
        if (file_put_contents($target, $content) === false) {
            throw new \RuntimeException('Unable to write file: ' . $target);
        }
        return 'Uploaded ' . $filename;
    }

    public function renameItem(string $path, string $name): string
    {
        $source = $this->normalizePath($path);
        if (!file_exists($source)) {
            throw new \RuntimeException('Item not found: ' . $source);
        }
        $target = dirname($source) . DIRECTORY_SEPARATOR . basename($name);
        if (!rename($source, $target)) {
            throw new \RuntimeException('Unable to rename item');
        }
        return 'Renamed to ' . basename($target);
    }

    public function deleteItem(string $path): string
    {
        $target = $this->normalizePath($path);
        if (!file_exists($target)) {
            throw new \RuntimeException('Item not found: ' . $target);
        }
        if (is_dir($target)) {
            $this->deleteDirectory($target);
            return 'Deleted directory ' . basename($target);
        }
        if (!unlink($target)) {
            throw new \RuntimeException('Unable to delete file');
        }
        return 'Deleted file ' . basename($target);
    }

    public function createDirectory(string $path, string $name): string
    {
        $parent = $this->normalizePath($path);
        if (!is_dir($parent)) {
            throw new \RuntimeException('Invalid parent directory: ' . $parent);
        }
        $newDir = $parent . DIRECTORY_SEPARATOR . basename($name);
        if (!mkdir($newDir, 0755, true) && !is_dir($newDir)) {
            throw new \RuntimeException('Unable to create directory: ' . $newDir);
        }
        return 'Directory created: ' . basename($newDir);
    }

    public function copyItem(string $path, string $destination): string
    {
        $source = $this->normalizePath($path);
        $dest = $this->normalizePath($destination);
        if (!file_exists($source)) {
            throw new \RuntimeException('Item not found: ' . $source);
        }
        if (is_dir($source)) {
            $this->copyDirectory($source, $dest . DIRECTORY_SEPARATOR . basename($source));
            return 'Directory copied.';
        }
        if (!copy($source, $dest . DIRECTORY_SEPARATOR . basename($source))) {
            throw new \RuntimeException('Unable to copy file');
        }
        return 'File copied.';
    }

    public function moveItem(string $path, string $destination): string
    {
        $source = $this->normalizePath($path);
        $dest = $this->normalizePath($destination) . DIRECTORY_SEPARATOR . basename($source);
        if (!file_exists($source)) {
            throw new \RuntimeException('Item not found: ' . $source);
        }
        if (!rename($source, $dest)) {
            throw new \RuntimeException('Unable to move item');
        }
        return 'Moved to ' . $this->toRelativePath($dest);
    }

    private function copyDirectory(string $source, string $destination): void
    {
        if (!is_dir($destination) && !mkdir($destination, 0755, true) && !is_dir($destination)) {
            throw new \RuntimeException('Unable to create destination directory: ' . $destination);
        }
        $items = scandir($source);
        if (!is_array($items)) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $src = $source . DIRECTORY_SEPARATOR . $item;
            $dst = $destination . DIRECTORY_SEPARATOR . $item;
            if (is_dir($src)) {
                $this->copyDirectory($src, $dst);
                continue;
            }
            copy($src, $dst);
        }
    }

    private function deleteDirectory(string $directory): void
    {
        $items = scandir($directory);
        if (!is_array($items)) {
            return;
        }
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path)) {
                $this->deleteDirectory($path);
                continue;
            }
            @unlink($path);
        }
        @rmdir($directory);
    }

    private function normalizePath(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return $this->rootDirectory;
        }
        if (strpos($path, $this->rootDirectory) !== 0) {
            $path = $this->rootDirectory . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
        }
        return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }

    private function toRelativePath(string $path): string
    {
        $path = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        return ltrim(str_replace($this->rootDirectory, '', $path), DIRECTORY_SEPARATOR);
    }
}
