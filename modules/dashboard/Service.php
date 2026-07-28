<?php
namespace AIStudio\Modules\Dashboard;

use AIStudio\Services\ServiceContainer;

class Service
{
    private ServiceContainer $container;
    private Repository $repository;

    public function __construct(ServiceContainer $container)
    {
        $this->container = $container;
        $this->repository = new Repository($container);
    }

    public function getDashboardData(): array
    {
        return [
            'overview' => $this->repository->getOverview(),
            'modules' => $this->repository->getInstalledModules(),
            'plugins' => $this->repository->getPlugins(),
            'system' => $this->repository->getSystemStatus(),
            'services' => $this->repository->getServiceStates(),
            'routes' => $this->repository->getRoutes(),
            'assets' => $this->repository->getAssets(),
            'hooks' => $this->repository->getHooks(),
            'events' => $this->repository->getRecentEvents(),
            'errors' => $this->repository->getRecentErrors(),
            'activities' => $this->repository->getRecentActivities(),
            'cache' => $this->repository->getCacheInfo(),
            'configuration' => $this->repository->getConfiguration(),
            'sdk' => $this->repository->getSdkInfo(),
            'cli' => $this->repository->getCliCommands(),
            'widgets' => $this->repository->getWidgetPreferences(),
            'quick_actions' => $this->repository->getQuickActions(),
            'recent_projects' => $this->repository->getRecentProjects(),
            'notifications' => $this->repository->getNotifications(),
            'statistics' => $this->repository->getStatistics(),
            'shortcuts' => $this->repository->getShortcuts(),
            'updated_at' => date('c'),
        ];
    }

    public function saveWidgetPreferences(array $preferences): bool
    {
        return $this->repository->saveWidgetPreferences($preferences);
    }

    public function getSystemHealthData(): array
    {
        return [
            'system' => $this->repository->getSystemStatus(),
            'cache' => $this->repository->getCacheInfo(),
            'configuration' => $this->repository->getConfiguration(),
            'modules' => $this->repository->getInstalledModules(),
            'plugins' => $this->repository->getPlugins(),
            'routes' => $this->repository->getRoutes(),
            'assets' => $this->repository->getAssets(),
            'global_status' => $this->repository->getGlobalStatus(),
        ];
    }

    public function getActivityMonitorData(): array
    {
        return [
            'history' => $this->repository->getRecentActivities(),
            'logs' => $this->repository->getLogsTail(80),
            'events' => $this->repository->getRecentEvents(),
            'actions' => $this->repository->getQuickActions(),
        ];
    }

    public function getStatisticsData(): array
    {
        return $this->repository->getStatistics();
    }

    public function getQuickActionsData(): array
    {
        return $this->repository->getQuickActions();
    }

    public function getRecentProjectsData(): array
    {
        return $this->repository->getRecentProjects();
    }

    public function getNotificationsData(): array
    {
        return $this->repository->getNotifications();
    }
}
