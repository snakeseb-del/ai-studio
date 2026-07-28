# Architecture

AI Development Studio est organisé autour de services légers et d'une discovery automatique.

- `bootstrap.php` charge le package et initialise l'autoloading.
- `services/` contient les services réutilisables.
- `modules/` contient les modules découverts automatiquement.
- `plugins/` contient les plugins découverts automatiquement.
- `config/` contient la configuration du package.
- `assets/` contient les ressources statiques du package.
- `sdk/` contient les outils de génération.
- `api/` expose les endpoints internes.
- `tests/` contient les scripts de validation.
