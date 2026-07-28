<?php
namespace AIStudio\Services;

class ConsoleColor
{
    public static function color(string $text, string $color): string
    {
        $codes = ['red' => '0;31', 'green' => '0;32', 'yellow' => '1;33'];
        $c = $codes[$color] ?? '';
        if ($c === '') return $text;
        return "\033[{$c}m{$text}\033[0m";
    }
}
