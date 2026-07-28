<?php
namespace AIStudio\Services;

class CommandManager
{
    private ServiceContainer $c;
    private ConsoleLogger $logger;
    private array $commands = [];

    public function __construct(ServiceContainer $container, ConsoleLogger $logger)
    {
        $this->c = $container;
        $this->logger = $logger;
    }

    public function register(string $name, callable $handler): void
    {
        $this->commands[$name] = $handler;
    }

    public function run(string $name, array $args = []): void
    {
        if (!isset($this->commands[$name])) {
            $this->logger->error("Unknown command: $name\n");
            echo $this->help();
            return;
        }
        call_user_func($this->commands[$name], $args);
    }

    public function listCommands(): string
    {
        $out = "Available commands:\n";
        foreach ($this->commands as $n => $_) {
            $out .= " - $n\n";
        }
        return $out;
    }

    public function listModules(): string
    {
        $manager = $this->c->get('module_manager');
        $modules = $manager->getModules();
        $out = "Discovered modules:\n";
        foreach ($modules as $name => $meta) {
            $out .= sprintf(" - %s (enabled=%s)\n", $name, !empty($meta['enabled']) ? 'yes' : 'no');
        }
        return $out;
    }

    public function listPlugins(): string
    {
        $manager = $this->c->get('plugin_manager');
        $plugins = $manager->getPlugins();
        $out = "Discovered plugins:\n";
        foreach ($plugins as $name => $meta) {
            $out .= sprintf(" - %s (enabled=%s)\n", $name, !empty($meta['enabled']) ? 'yes' : 'no');
        }
        return $out;
    }

    public function help(): string
    {
        return "Usage: php AI-Development-Studio/cli.php <command> [args]\nRun 'list' to show commands.\n";
    }
}
