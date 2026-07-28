<?php
/** @var array $dashboard */
$overview = $dashboard['overview'] ?? [];
$modules = $dashboard['modules'] ?? [];
$plugins = $dashboard['plugins'] ?? [];
$system = $dashboard['system'] ?? [];
$services = $dashboard['services'] ?? [];
$routes = $dashboard['routes'] ?? [];
$assets = $dashboard['assets'] ?? [];
$hooks = $dashboard['hooks'] ?? [];
$events = $dashboard['events'] ?? [];
$errors = $dashboard['errors'] ?? [];
$activities = $dashboard['activities'] ?? [];
$widgets = $dashboard['widgets'] ?? [];
$statistics = $dashboard['statistics'] ?? [];
$quickActions = $dashboard['quick_actions'] ?? [];
$recentProjects = $dashboard['recent_projects'] ?? [];
$notifications = $dashboard['notifications'] ?? [];
$configuration = $dashboard['configuration'] ?? [];
$cache = $dashboard['cache'] ?? [];
$shortcuts = $dashboard['shortcuts'] ?? [];
$updatedAt = $dashboard['updated_at'] ?? '';
$style = @file_get_contents(__DIR__ . '/../Assets/css/dashboard.css');
$script = @file_get_contents(__DIR__ . '/../Assets/js/dashboard.js');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>AI Studio Dashboard</title>
    <?php if ($style !== false): ?>
        <style><?php echo $style; ?></style>
    <?php endif; ?>
</head>
<body class="ai-studio-dashboard-container">
    <div class="dashboard-shell">
        <header class="dashboard-header">
            <div>
                <h1>AI Studio Dashboard</h1>
                <p>Vue d'ensemble complète du Studio et état du système.</p>
            </div>
            <div class="dashboard-header-meta">
                <span class="dashboard-badge">Mis à jour le <?php echo htmlspecialchars($updatedAt); ?></span>
            </div>
        </header>

        <nav class="dashboard-tabs">
            <button type="button" class="dashboard-tab is-active" data-page="overview">Overview</button>
            <button type="button" class="dashboard-tab" data-page="system-health">System Health</button>
            <button type="button" class="dashboard-tab" data-page="activity-monitor">Activity</button>
            <button type="button" class="dashboard-tab" data-page="statistics">Statistics</button>
            <button type="button" class="dashboard-tab" data-page="quick-actions">Quick Actions</button>
            <button type="button" class="dashboard-tab" data-page="recent-projects">Recent Projects</button>
            <button type="button" class="dashboard-tab" data-page="notifications">Notifications</button>
        </nav>

        <section class="dashboard-widgets-panel">
            <div class="dashboard-card dashboard-widgets-card">
                <h2>Widgets personnalisables</h2>
                <p>Activez, ordonnez et personnalisez les widgets du Dashboard.</p>
                <ul class="widget-toggle-list">
                    <?php foreach ($widgets as $widget): ?>
                        <li>
                            <label>
                                <input type="checkbox" class="widget-toggle" data-widget="<?php echo htmlspecialchars($widget['id']); ?>" <?php echo $widget['visible'] ? 'checked' : ''; ?> />
                                <?php echo htmlspecialchars($widget['label']); ?>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <p class="widget-help">Glissez-déposez les cartes pour réorganiser l'affichage.</p>
            </div>
        </section>

        <div class="dashboard-pages">
            <section class="dashboard-page is-active" data-page="overview">
                <div class="dashboard-grid dashboard-grid--top">
                    <article class="dashboard-card widget" data-widget="overview" draggable="true">
                        <h2>Vue d’ensemble</h2>
                        <dl>
                            <dt>Modules découverts</dt><dd><?php echo htmlspecialchars($overview['modules_total'] ?? 0); ?></dd>
                            <dt>Modules activés</dt><dd><?php echo htmlspecialchars($overview['modules_enabled'] ?? 0); ?></dd>
                            <dt>Plugins détectés</dt><dd><?php echo htmlspecialchars($overview['plugins_total'] ?? 0); ?></dd>
                            <dt>Module actif</dt><dd><?php echo htmlspecialchars($overview['active_module'] ?? 'dashboard'); ?></dd>
                        </dl>
                    </article>

                    <article class="dashboard-card widget" data-widget="system" draggable="true">
                        <h2>Informations système</h2>
                        <dl>
                            <dt>PHP</dt><dd><?php echo htmlspecialchars($system['php_version'] ?? ''); ?></dd>
                            <dt>OS</dt><dd><?php echo htmlspecialchars($system['os_family'] ?? ''); ?></dd>
                            <dt>Limite mémoire</dt><dd><?php echo htmlspecialchars($system['memory_limit'] ?? ''); ?></dd>
                            <dt>Timezone</dt><dd><?php echo htmlspecialchars($system['timezone'] ?? ''); ?></dd>
                            <dt>Stockage</dt><dd><?php echo htmlspecialchars($system['storage_path'] ?? ''); ?></dd>
                        </dl>
                    </article>

                    <article class="dashboard-card widget" data-widget="services" draggable="true">
                        <h2>Services</h2>
                        <ul>
                            <?php foreach ($services as $service => $state): ?>
                                <li><?php echo htmlspecialchars($service); ?> : <strong><?php echo htmlspecialchars($state); ?></strong></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>

                <div class="dashboard-grid dashboard-grid--tables">
                    <article class="dashboard-card widget" data-widget="modules" draggable="true">
                        <h2>Modules installés</h2>
                        <table>
                            <thead>
                                <tr><th>Nom</th><th>Version</th><th>Activé</th><th>Description</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($modules as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['version']); ?></td>
                                        <td><?php echo $item['enabled'] ? 'Oui' : 'Non'; ?></td>
                                        <td><?php echo htmlspecialchars($item['description']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </article>

                    <article class="dashboard-card widget" data-widget="plugins" draggable="true">
                        <h2>Plugins installés</h2>
                        <table>
                            <thead>
                                <tr><th>Nom</th><th>Version</th><th>Activé</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($plugins as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['version']); ?></td>
                                        <td><?php echo $item['enabled'] ? 'Oui' : 'Non'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </article>
                </div>
            </section>

            <section class="dashboard-page" data-page="system-health">
                <div class="dashboard-grid dashboard-grid--top">
                    <article class="dashboard-card widget" data-widget="cache" draggable="true">
                        <h2>Cache</h2>
                        <dl>
                            <dt>Activé</dt><dd><?php echo ($cache['enabled'] ?? false) ? 'Oui' : 'Non'; ?></dd>
                            <dt>Fichiers</dt><dd><?php echo htmlspecialchars($cache['files'] ?? 0); ?></dd>
                            <dt>Taille</dt><dd><?php echo htmlspecialchars($cache['size_bytes'] ?? 0); ?> bytes</dd>
                        </dl>
                    </article>

                    <article class="dashboard-card widget" data-widget="configuration" draggable="true">
                        <h2>Configuration</h2>
                        <dl>
                            <dt>Source</dt><dd><?php echo htmlspecialchars($configuration['source'] ?? ''); ?></dd>
                            <dt>Clés</dt><dd><?php echo htmlspecialchars($configuration['count'] ?? 0); ?></dd>
                        </dl>
                    </article>

                    <article class="dashboard-card widget" data-widget="routes" draggable="true">
                        <h2>Routes</h2>
                        <dl>
                            <dt>Routes définies</dt><dd><?php echo htmlspecialchars(count($routes)); ?></dd>
                        </dl>
                    </article>
                </div>

                <div class="dashboard-grid dashboard-grid--summary">
                    <article class="dashboard-card widget" data-widget="hooks" draggable="true">
                        <h2>Hooks</h2>
                        <p><?php echo htmlspecialchars(count($hooks)); ?> hooks enregistrés</p>
                    </article>

                    <article class="dashboard-card widget" data-widget="sdk" draggable="true">
                        <h2>SDK</h2>
                        <p>Version : <?php echo htmlspecialchars($dashboard['sdk']['version'] ?? 'unknown'); ?></p>
                        <p>PHP : <?php echo htmlspecialchars($dashboard['sdk']['php'] ?? ''); ?></p>
                    </article>
                </div>
            </section>

            <section class="dashboard-page" data-page="activity-monitor">
                <div class="dashboard-grid dashboard-grid--summary">
                    <article class="dashboard-card widget" data-widget="activities" draggable="true">
                        <h2>Activité récente</h2>
                        <ul>
                            <?php foreach ($activities as $activity): ?>
                                <li><strong><?php echo htmlspecialchars($activity['when']); ?></strong> - <?php echo htmlspecialchars($activity['label']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>

                    <article class="dashboard-card widget" data-widget="events" draggable="true">
                        <h2>Évènements</h2>
                        <pre><?php echo htmlspecialchars(implode("\n", $events ?: ['Aucun événement récent.'])); ?></pre>
                    </article>

                    <article class="dashboard-card widget" data-widget="errors" draggable="true">
                        <h2>Erreurs récentes</h2>
                        <pre><?php echo htmlspecialchars(implode("\n", $errors ?: ['Aucune erreur récente.'])); ?></pre>
                    </article>
                </div>
            </section>

            <section class="dashboard-page" data-page="statistics">
                <div class="dashboard-grid dashboard-grid--stats">
                    <?php foreach ($statistics as $label => $value): ?>
                        <article class="dashboard-card widget" data-widget="statistics" draggable="true">
                            <h2><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $label))); ?></h2>
                            <p class="stat-value"><?php echo htmlspecialchars((string) $value); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="dashboard-page" data-page="quick-actions">
                <div class="dashboard-grid dashboard-grid--summary">
                    <article class="dashboard-card widget" data-widget="cli" draggable="true">
                        <h2>Actions rapides</h2>
                        <ul>
                            <?php foreach ($quickActions as $action): ?>
                                <li><strong><?php echo htmlspecialchars($action['label']); ?></strong> <code><?php echo htmlspecialchars($action['command']); ?></code></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>

                    <article class="dashboard-card widget" data-widget="shortcuts" draggable="true">
                        <h2>Raccourcis</h2>
                        <ul>
                            <?php foreach ($shortcuts as $item): ?>
                                <li><a href="<?php echo htmlspecialchars($item['path']); ?>"><?php echo htmlspecialchars($item['label']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            </section>

            <section class="dashboard-page" data-page="recent-projects">
                <div class="dashboard-grid dashboard-grid--summary">
                    <article class="dashboard-card widget" data-widget="recent-projects" draggable="true">
                        <h2>Projets récents</h2>
                        <ul>
                            <?php foreach ($recentProjects as $project): ?>
                                <li><strong><?php echo htmlspecialchars($project['name']); ?></strong> - <?php echo htmlspecialchars($project['last_used']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            </section>

            <section class="dashboard-page" data-page="notifications">
                <div class="dashboard-grid dashboard-grid--summary">
                    <article class="dashboard-card widget" data-widget="notifications" draggable="true">
                        <h2>Notifications</h2>
                        <dl>
                            <dt>Erreurs</dt><dd><?php echo htmlspecialchars($notifications['errors'] ?? 0); ?></dd>
                            <dt>Warnings</dt><dd><?php echo htmlspecialchars($notifications['warnings'] ?? 0); ?></dd>
                            <dt>Infos</dt><dd><?php echo htmlspecialchars($notifications['infos'] ?? 0); ?></dd>
                            <dt>Succès</dt><dd><?php echo htmlspecialchars($notifications['success'] ?? 0); ?></dd>
                        </dl>
                        <ul>
                            <?php foreach ($notifications['samples'] ?? [] as $note): ?>
                                <li class="notification-<?php echo htmlspecialchars($note['type']); ?>"><?php echo htmlspecialchars($note['message']); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>
                </div>
            </section>
        </div>
    </div>

    <?php if ($script !== false): ?>
        <script><?php echo $script; ?></script>
    <?php endif; ?>
</body>
</html>
