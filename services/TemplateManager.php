<?php
namespace AIStudio\Services;

class TemplateManager
{
    private string $templatesPath;

    public function __construct(string $templatesPath)
    {
        $this->templatesPath = rtrim($templatesPath, "\\/");
    }

    public function render(string $template, array $vars = []): string
    {
        $file = $this->templatesPath . DIRECTORY_SEPARATOR . $template;
        if (!is_file($file)) {
            return '';
        }
        $content = file_get_contents($file);
        foreach ($vars as $k => $v) {
            $content = str_replace('{{' . $k . '}}', $v, $content);
        }
        return $content;
    }
}
