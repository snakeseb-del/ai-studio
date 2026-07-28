<?php
// Simple terminal module shell view.
$data = $data ?? [];
$sessions = $data['sessions'] ?? [];
$defaultCwd = htmlspecialchars($data['default_cwd'] ?? '');
$shells = $data['shells'] ?? [];
$config = $data['config'] ?? [];
?>
<div class="terminal-module">
    <h1>AI Studio Terminal</h1>
    <div class="terminal-info">
        <p><strong>Working directory:</strong> <?php echo $defaultCwd; ?></p>
        <p><strong>Available shells:</strong> <?php echo htmlspecialchars(implode(', ', $shells)); ?></p>
    </div>
    <div class="terminal-sessions">
        <h2>Sessions</h2>
        <?php if (empty($sessions)): ?>
            <p>Aucune session active.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($sessions as $session): ?>
                    <li><?php echo htmlspecialchars($session['label'] ?? $session['id']); ?> - <?php echo htmlspecialchars($session['cwd'] ?? ''); ?> <?php echo (!empty($session['active']) ? '(active)' : ''); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="terminal-actions">
        <p>La fonctionnalité de terminal est disponible via l'API `/api/terminal`.</p>
    </div>
</div>
