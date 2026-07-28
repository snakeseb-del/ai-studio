Plugin system
-------------

Plugins allow third-party extensions to add features without editing core
files. Each plugin should be placed under `plugins/{PluginName}/` and register
itself through the `ModuleManager` or a dedicated plugin manager service.
