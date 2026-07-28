<?php
namespace AIStudio\Services;

class StubRenderer
{
    public static function render(string $stub, array $vars = []): string
    {
        $out = $stub;
        foreach ($vars as $k => $v) {
            $out = str_replace('{{' . $k . '}}', $v, $out);
        }
        return $out;
    }
}
