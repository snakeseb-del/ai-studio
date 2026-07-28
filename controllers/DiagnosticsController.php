<?php
namespace AIStudio\Controllers;

use AIStudio\Services\ModuleManager;
use AIStudio\Services\PluginManager;
use AIStudio\Services\ServiceContainer;

class DiagnosticsController
{
    private ServiceContainer $c;

    public function __construct(ServiceContainer $container)
    {
        $this->c = $container;
    }

    public function index(): string
    {
        $mm = $this->c->get('module_manager');
        $pm = $this->c->get('plugin_manager');
        $logger = $this->c->get('logger');
        $rm = $this->c->get('router_manager');

        ob_start();
        echo '<h1>AI Studio Diagnostics</h1>';
        echo '<h2>Modules</h2><pre>' . htmlspecialchars(json_encode($mm->getDiscovered(), JSON_PRETTY_PRINT)) . '</pre>';
        echo '<h2>Module State</h2><pre>' . htmlspecialchars(json_encode($mm->getModules(), JSON_PRETTY_PRINT)) . '</pre>';
        echo '<h2>Plugins</h2><pre>' . htmlspecialchars(json_encode($pm->getPlugins(), JSON_PRETTY_PRINT)) . '</pre>';
        echo '<h2>Routes</h2><pre>' . htmlspecialchars(json_encode($rm->getRoutes(), JSON_PRETTY_PRINT)) . '</pre>';
        echo '<h2>Logs (last 2000 chars)</h2><pre>' . htmlspecialchars(@file_get_contents(AI_STUDIO_PATH . '/storage/logs/ai_studio.log')) . '</pre>';

        return (string) ob_get_clean();
    }
}
