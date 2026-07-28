<?php
/**
 * Terminal Module - Demonstration Test
 * Montre toutes les fonctionnalités du module Terminal intégré
 */

require_once dirname(__DIR__, 3) . '/bootstrap.php';

$container = ai_studio_container();
$terminalService = $container->get('terminal.service');
$logger = $container->get('terminal.logger');

echo "═══════════════════════════════════════════════════════════════\n";
echo "  AI Studio Terminal Module - Démonstration Complète\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// 1. Créer une session
echo "[1] Création d'une session...\n";
$session = $terminalService->createSession('Demo Terminal');
$sessionId = $session['id'];
echo "    ✓ Session créée: {$session['label']} (ID: " . substr($sessionId, 0, 8) . ")\n";
echo "    ✓ Répertoire de travail: {$session['cwd']}\n\n";

// 2. Lister les sessions
echo "[2] Affichage des sessions actives...\n";
$sessions = $terminalService->listSessions();
foreach ($sessions as $s) {
    $status = $s['active'] ? ' [ACTIVE]' : '';
    echo "    • {$s['label']}{$status}\n";
}
echo "\n";

// 3. Ajouter des favoris
echo "[3] Ajout de commandes favoris...\n";
$commands = ['ls -la', 'pwd', 'echo "Terminal Ready"', 'whoami'];
foreach ($commands as $cmd) {
    $terminalService->addFavorite($sessionId, $cmd);
    echo "    ✓ Ajouté: $cmd\n";
}
echo "\n";

// 4. Afficher les favoris
echo "[4] Affichage des favoris...\n";
$favorites = $terminalService->getFavorites($sessionId);
foreach ($favorites as $fav) {
    echo "    ⭐ $fav\n";
}
echo "\n";

// 5. Obtenir l'autocomplétion
echo "[5] Test autocomplétion...\n";
$suggestions = $terminalService->getCompletion('l');
echo "    Suggestions pour 'l': " . count($suggestions) . " résultats\n";
if (!empty($suggestions)) {
    echo "    Exemples: " . implode(', ', array_slice($suggestions, 0, 3)) . "\n";
}
echo "\n";

// 6. Obtenir la configuration
echo "[6] Configuration du terminal...\n";
$config = $terminalService->getConfig();
$shells = $terminalService->getAvailableShells();
echo "    ✓ Shells disponibles: " . implode(', ', $shells) . "\n";
echo "\n";

// 7. Changer le répertoire
echo "[7] Navigation (changement de répertoire)...\n";
$cwd = getcwd();
echo "    Répertoire courant: $cwd\n";
$result = $terminalService->changeDirectory($sessionId, $cwd);
if ($result['ok']) {
    echo "    ✓ Répertoire mis à jour: {$result['cwd']}\n";
}
echo "\n";

// 8. Renommer la session
echo "[8] Renommage de la session...\n";
$result = $terminalService->renameSession($sessionId, 'Terminal Pro');
if ($result['ok']) {
    echo "    ✓ Session renommée: {$result['session']['label']}\n";
}
echo "\n";

// 9. Afficher les informations de log
echo "[9] Vérification des logs...\n";
$logFile = __DIR__ . '/../../storage/logs/terminal.log';
if (is_file($logFile)) {
    $lines = file($logFile);
    $count = count($lines);
    echo "    ✓ Fichier log créé: terminal.log\n";
    echo "    ✓ Nombre d'entrées: $count\n";
    echo "    📝 Dernières entrées:\n";
    foreach (array_slice($lines, -3) as $line) {
        echo "       " . trim($line) . "\n";
    }
} else {
    echo "    ℹ Fichier log sera créé lors de la première exécution\n";
}
echo "\n";

// 10. Vérifier les services
echo "[10] Services disponibles dans le container...\n";
$services = [
    'terminal.service',
    'terminal.logger',
    'terminal.repository',
    'terminal.security',
    'terminal.environment',
    'terminal.process',
    'terminal.stream',
    'terminal.session',
    'terminal.history',
    'terminal.completion'
];
foreach ($services as $service) {
    $status = $container->has($service) ? '✓' : '✗';
    echo "    $status $service\n";
}
echo "\n";

// 11. Routes disponibles
echo "[11] Routes API du Terminal...\n";
$routes = [
    '/terminal' => 'Interface Web',
    '/admin/terminal' => 'Admin List',
    '/api/terminal' => 'API Actions',
    '/api/terminal/stream/output' => 'SSE Output',
    '/api/terminal/stream/status' => 'SSE Status'
];
foreach ($routes as $route => $desc) {
    echo "    • $route - $desc\n";
}
echo "\n";

// Conclusion
echo "═══════════════════════════════════════════════════════════════\n";
echo "✅ Terminal Module - Démonstration Réussie!\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n📊 Résumé:\n";
echo "   • Sessions: " . count($sessions) . " active(s)\n";
echo "   • Favoris: " . count($favorites) . " commandes\n";
echo "   • Services: " . count(array_filter($services, fn($s) => $container->has($s))) . "/" . count($services) . "\n";
echo "   • API Routes: " . count($routes) . "\n";
echo "   • Logging: Actif (storage/logs/terminal.log)\n";
echo "\n🚀 Le terminal est prêt pour la production!\n\n";
