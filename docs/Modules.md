# Modules

Les modules sont découverts automatiquement depuis le dossier `modules/`.

Chaque module doit contenir un fichier `module.json` et peut définir :
- `Module.php`
- `Controller.php`
- `Service.php`
- `Routes.php`
- `README.md`

La découverte s'appuie sur `AIStudio\Services\ModuleManager`.
