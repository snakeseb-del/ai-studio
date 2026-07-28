# 🖥️ Terminal Module - Guide Complet

## Vue d'ensemble

Le Terminal Module est un terminal professionnel intégré à AI Development Studio. Il offre:

- ✅ Interface web moderne avec onglets multiples
- ✅ Streaming temps réel SSE (Server-Sent Events)
- ✅ Gestion complète des sessions
- ✅ Historique persistant des commandes
- ✅ Système de favoris
- ✅ Autocomplétion intelligente
- ✅ Logging complet
- ✅ Support Windows/Linux/MacOS

## Accès Interface Web

### URL
```
http://localhost/terminal
```

### Fonctionnalités

#### 🔄 Sessions (Onglets)
- Créer nouvelle session: Bouton `+` dans la sidebar
- Activer session: Cliquer sur l'onglet
- Renommer: Double-clic sur le label
- Fermer: Clic sur `✕`

#### 💾 Historique & Favoris
- **Historique**: Affiche les 50 dernières commandes
- **Favoris**: Commandes sauvegardées pour accès rapide
- **Recherche**: Filtrer par texte (Ctrl+F)

#### 🌙 Thème
- **Bouton 🌙**: Basculer clair/sombre
- Préférence sauvegardée en localStorage

#### ⌨️ Commandes
```bash
# Navigation
cd /path/to/dir        # Changer de répertoire
pwd                    # Afficher répertoire courant
ls / ls -la           # Lister les fichiers

# Système
whoami                # Utilisateur courant
date                  # Date/Heure
echo "text"           # Afficher du texte

# Favoris
[Clic droit sur favoris]  # Exécuter rapidement
```

---

## API HTTP

### Endpoints

#### Base URL
```
POST /api/terminal
```

### Actions

#### 1. Session Management

**Create Session**
```http
POST /api/terminal
Content-Type: application/x-www-form-urlencoded

action=create-session&label=MyTerminal
```

Response:
```json
{
    "ok": true,
    "session": {
        "id": "abc123...",
        "label": "MyTerminal",
        "created_at": "2026-07-26T12:00:00+00:00",
        "cwd": "/home/user",
        "active": true
    }
}
```

**List Sessions**
```http
POST /api/terminal
action=list-sessions
```

**Activate Session**
```http
POST /api/terminal
action=activate-session&session_id=ABC123
```

**Close Session**
```http
POST /api/terminal
action=close-session&session_id=ABC123
```

**Rename Session**
```http
POST /api/terminal
action=rename-session&session_id=ABC123&label=NewName
```

**Get Session**
```http
POST /api/terminal
action=get-session&session_id=ABC123
```

#### 2. Command Execution

**Execute Command**
```http
POST /api/terminal
action=execute&session_id=ABC123&command=ls+-la&timeout=30
```

Response:
```json
{
    "ok": true,
    "process_id": "xyz789...",
    "status": "running"
}
```

**Get Output**
```http
POST /api/terminal
action=output&process_id=XYZ789
```

Response:
```json
{
    "stdout": "output text...",
    "stderr": "",
    "meta": {
        "process_id": "xyz789...",
        "status": "completed",
        "exit_code": 0
    }
}
```

**Stop Process**
```http
POST /api/terminal
action=stop&process_id=XYZ789
```

#### 3. Directory Management

**Change Directory**
```http
POST /api/terminal
action=change-dir&session_id=ABC123&path=/home/user
```

#### 4. History & Favorites

**Get History**
```http
POST /api/terminal
action=history&session_id=ABC123&limit=50
```

**Search History**
```http
POST /api/terminal
action=search-history&session_id=ABC123&query=ls
```

**Clear History**
```http
POST /api/terminal
action=clear-history&session_id=ABC123
```

**Add Favorite**
```http
POST /api/terminal
action=add-favorite&session_id=ABC123&command=ls+-la
```

**Get Favorites**
```http
POST /api/terminal
action=get-favorites&session_id=ABC123
```

**Remove Favorite**
```http
POST /api/terminal
action=remove-favorite&session_id=ABC123&command=ls+-la
```

#### 5. Autocompletion

**Get Suggestions**
```http
POST /api/terminal
action=complete&input=ls
```

Response:
```json
{
    "ok": true,
    "suggestions": ["ls", "lsof", "lsattr"]
}
```

#### 6. Streaming (SSE)

**Stream Output (Real-time)**
```http
GET /api/terminal/stream/output?process_id=XYZ789
```

Events:
```javascript
// New stdout
event: output
data: {"type":"stdout","data":"output text"}

// New stderr  
event: output
data: {"type":"stderr","data":"error text"}

// Process completed
event: complete
data: {"exit_code":0,"status":"completed"}

// Heartbeat (keep-alive)
event: heartbeat
data: (comment only)
```

**Stream Status (Monitor Sessions)**
```http
GET /api/terminal/stream/status?session_id=ABC123
```

Events:
```javascript
// Sessions updated
event: sessions-updated
data: [{"id":"...","label":"..."}]

// Heartbeat
event: heartbeat
data: (comment only)
```

#### 7. Configuration & Status

**Get Config**
```http
POST /api/terminal
action=config
```

**Get Status**
```http
POST /api/terminal
action=status
```

Response:
```json
{
    "ok": true,
    "sessions": [...],
    "available_shells": ["bash", "zsh", "pwsh", "cmd"],
    "default_cwd": "/home/user"
}
```

---

## Intégration PHP

### Utilisation avec ServiceContainer

```php
// Obtenir le service
$container = ai_studio_container();
$terminal = $container->get('terminal.service');
$logger = $container->get('terminal.logger');

// Créer une session
$session = $terminal->createSession('My Terminal');
$sessionId = $session['id'];

// Exécuter une commande
$result = $terminal->runCommand($sessionId, 'ls -la', 30);
if ($result['ok']) {
    $processId = $result['process_id'];
    
    // Attendre l'exécution
    sleep(1);
    
    // Récupérer le résultat
    $output = $terminal->getOutput($processId);
    echo $output['stdout'];
}

// Ajouter aux favoris
$terminal->addFavorite($sessionId, 'ls -la');

// Obtenir les favoris
$favorites = $terminal->getFavorites($sessionId);

// Changer le répertoire
$terminal->changeDirectory($sessionId, '/tmp');

// Fermer la session
$terminal->closeSession($sessionId);
```

### Logging

```php
$logger = $container->get('terminal.logger');

// Logs: storage/logs/terminal.log
$logger->logDebug('Mon message');
$logger->logInfo('Information');
$logger->logError('Erreur', $exception);
```

---

## Fichier Log

### Location
```
storage/logs/terminal.log
```

### Format
```
2026-07-26T12:34:56+00:00 [INFO] [Terminal] Session créée: 595313bc | Label: My Terminal | CWD: /home/user
2026-07-26T12:34:57+00:00 [INFO] [Terminal] Session: 595313bc | Command: ls -la | Process: 123abc45 | CWD: /home/user
2026-07-26T12:34:58+00:00 [DEBUG] [Terminal] Process: 123abc45 | STDOUT output: 456 bytes
2026-07-26T12:34:59+00:00 [INFO] [Terminal] Process: 123abc45 completed with exit code: 0
```

---

## Configuration

### Shells Détectés

Le terminal détecte automatiquement les shells disponibles:

- **Windows**: PowerShell (pwsh), CMD, Bash
- **Linux/Mac**: Bash, Zsh, Fish
- **Autres**: PHP CLI, Composer, Git, Node, npm

### Répertoire par Défaut

```php
// La studio détecte automatiquement
Windows: C:\Users\username\ZCodeProject\projet_3\ai-development-studio
Linux:   /home/username/path/to/studio
Mac:     /Users/username/path/to/studio
```

### Timeout

- Défaut: 30 secondes
- Configurable par commande: `timeout=60`
- SSE heartbeat: 200ms

---

## Sécurité

### Validations

✅ **Chemins restreints** - Pas d'accès en dehors du workspace
✅ **Commandes autorisées** - Whitelist de commandes sûres
✅ **Input sanitization** - Tous les inputs échappés
✅ **Session isolation** - Sessions indépendantes par utilisateur

### Commandes Bloquées

```php
// Ces commandes sont refusées:
- rm -rf /
- dd if=/dev/zero of=/dev/sda
- : () { : | : & }; :          // Fork bomb
- curl http://malicious.com
- wget http://malicious.com
```

---

## Troubleshooting

### "Session non trouvée"
```php
// Vérifier que la session existe
$session = $terminal->getSession($sessionId);
if ($session === null) {
    echo "Session inexistante";
}
```

### "Processus timeout"
- Augmenter le timeout: `timeout=60`
- Vérifier la commande est valide
- Consulter le log

### "SSE non disponible"
- Le fallback polling est utilisé automatiquement
- Vérifier les en-têtes HTTP
- Essayer avec polling uniquement

### Logs vides
- Créer le répertoire: `mkdir storage/logs`
- Vérifier les permissions: `chmod 755 storage/logs`

---

## Performance

### Benchmarks

- Création session: ~1ms
- Exécution commande: ~5-50ms (dépend de la commande)
- SSE streaming: Real-time (200ms delta)
- Polling: Configurable (par défaut 200ms)

### Optimisations

- Sessions persistées en JSON
- Historique limité à 200 entrées
- Favoris limités à 50 entrées
- Cache output process

---

## Roadmap

### À venir
- [ ] Web Socket support (WebSocket au lieu de SSE)
- [ ] Multi-terminal dashboard
- [ ] Command presets/templates
- [ ] Remote terminal tunneling
- [ ] Output search & filtering
- [ ] Terminal recording/replay
- [ ] Custom themes
- [ ] Shell integration (bash history sync)

---

## Support

- 📧 Documentation: `/modules/terminal/README.md`
- 📝 Logs: `storage/logs/terminal.log`
- 🧪 Tests: `php modules/terminal/Tests/demo.php`
- ✅ Validation: `php tools/module_generator/check_module.php terminal`

---

**Version:** 0.1.0  
**Status:** Production Ready ✅  
**Last Updated:** 2026-07-26
