<?php
namespace AIStudio\Services;

class ConsoleLogger
{
    public function info(string $msg): void { echo "[info] " . $msg; }
    public function error(string $msg): void { echo "[error] " . $msg; }
    public function warning(string $msg): void { echo "[warning] " . $msg; }
}
