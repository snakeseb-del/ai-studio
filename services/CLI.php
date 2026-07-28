<?php
namespace AIStudio;

use AIStudio\Services\CommandManager;
use AIStudio\Services\ConsoleLogger;
use AIStudio\Services\GeneratorManager;
use AIStudio\Services\ServiceContainer;

final class CLI
{
    public static function run(array $argv): void
    {
        if (!defined('AI_STUDIO_BOOTSTRAPPED')) {
            require_once dirname(__DIR__) . '/bootstrap.php';
        }

        $container = function_exists('ai_studio_container') ? ai_studio_container() : new ServiceContainer();
        $logger = new ConsoleLogger();
        $commandManager = new CommandManager($container, $logger);
        $generatorManager = new GeneratorManager($container, $logger);

        self::registerCommands($commandManager, $generatorManager);

        $command = $argv[1] ?? 'help';
        $args = array_slice($argv, 2);
        $commandManager->run($command, $args);
    }

    private static function registerCommands(CommandManager $commandManager, GeneratorManager $generatorManager): void
    {
        $commandManager->register('help', function () use ($commandManager) {
            echo $commandManager->help();
        });

        $commandManager->register('list', function () use ($commandManager) {
            echo $commandManager->listCommands();
        });

        $commandManager->register('list:modules', function () use ($commandManager) {
            echo $commandManager->listModules();
        });

        $commandManager->register('list:plugins', function () use ($commandManager) {
            echo $commandManager->listPlugins();
        });

        $commandManager->register('install', function () {
            require_once AI_STUDIO_PATH . '/install.php';
        });

        $commandManager->register('uninstall', function () {
            require_once AI_STUDIO_PATH . '/uninstall.php';
        });

        $commandManager->register('create:module', function ($args) use ($generatorManager) {
            $generatorManager->createModule($args[0] ?? null);
        });

        $commandManager->register('create:plugin', function ($args) use ($generatorManager) {
            $generatorManager->createPlugin($args[0] ?? null);
        });

        $commandManager->register('create:service', function ($args) use ($generatorManager) {
            $generatorManager->createService($args[0] ?? null);
        });

        $commandManager->register('create:controller', function ($args) use ($generatorManager) {
            $generatorManager->createController($args[0] ?? null);
        });

        $commandManager->register('create:view', function ($args) use ($generatorManager) {
            $generatorManager->createView($args[0] ?? null);
        });

        $commandManager->register('create:test', function ($args) use ($generatorManager) {
            $generatorManager->createTest($args[0] ?? null);
        });

        $commandManager->register('create:api', function ($args) use ($generatorManager) {
            $generatorManager->createApi($args[0] ?? null);
        });

        $commandManager->register('create:route', function ($args) use ($generatorManager) {
            $generatorManager->createRoute($args[0] ?? null);
        });

        $commandManager->register('version', function () {
            $version = defined('AI_STUDIO_VERSION') ? AI_STUDIO_VERSION : trim(file_get_contents(AI_STUDIO_PATH . '/VERSION'));
            echo "AI Development Studio SDK v" . $version . "\n";
        });

        $commandManager->register('about', function () {
            echo "AI Development Studio - Standalone PHP package\n";
        });

        $commandManager->register('doctor', function () {
            echo "Doctor checks...\n";
            echo "Bootstrap loaded: yes\n";
            echo "Package path: " . AI_STUDIO_PATH . "\n";
            echo "Modules path: " . AI_STUDIO_PATH . '/modules' . "\n";
            echo "Plugins path: " . AI_STUDIO_PATH . '/plugins' . "\n";
            echo "Storage path: " . AI_STUDIO_PATH . '/storage' . "\n";
        });
    }
}
