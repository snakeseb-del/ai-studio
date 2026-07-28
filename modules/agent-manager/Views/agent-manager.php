<?php
/** @var array $data */
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Agent Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/modules/agent-manager/Assets/css/style.css">
</head>
<body>
    <div class="agent-manager-container">
        <header class="agent-manager-header">
            <h1>Agent Manager</h1>
            <p>Coordinate AI agents and their workflow state.</p>
        </header>

        <main>
            <section class="agent-manager-panel">
                <form id="agent-create-form" class="agent-create-form">
                    <h2>Créer un agent</h2>
                    <input type="hidden" id="agent-id" name="id" value="">
                    <label>
                        Nom
                        <input type="text" id="agent-name" name="name" placeholder="Research Agent" required>
                    </label>
                    <label>
                        Statut
                        <select id="agent-status" name="status">
                            <option value="idle">idle</option>
                            <option value="running">running</option>
                            <option value="paused">paused</option>
                            <option value="error">error</option>
                        </select>
                    </label>
                    <label>
                        Workflow
                        <input type="text" id="agent-workflow" name="workflow" placeholder="research">
                    </label>
                    <div class="agent-form-actions">
                        <button type="submit" id="agent-submit">Créer</button>
                        <button type="button" id="agent-cancel" class="secondary hidden">Annuler</button>
                        <button type="button" id="agent-refresh" class="secondary">Liste</button>
                    </div>
                </form>
            </section>

            <section class="agent-manager-panel">
                <h2>Agents</h2>
                <div id="agent-list" class="agent-list">
                    <div class="loading">Chargement des agents…</div>
                </div>
            </section>

            <section class="agent-manager-feedback">
                <div id="agent-feedback" class="feedback" role="status"></div>
            </section>
        </main>
    </div>
    <script src="/modules/agent-manager/Assets/js/app.js"></script>
</body>
</html>
