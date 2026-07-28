<?php
namespace AIStudio\Services;

class Logger
{
    private string $logFile;

    public function __construct(string $logFile)
    {
        $this->logFile = $logFile;
    }

    private function write(string $level, string $message): void
    {
        $line = sprintf("%s [%s] %s\n", date('c'), strtoupper($level), $message);
        @file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX);
    }

    public function info(string $msg): void { $this->write('info', $msg); }
    public function debug(string $msg): void { $this->write('debug', $msg); }
    public function warning(string $msg): void { $this->write('warning', $msg); }
    public function error(string $msg): void { $this->write('error', $msg); }
    public function critical(string $msg): void { $this->write('critical', $msg); }
}
