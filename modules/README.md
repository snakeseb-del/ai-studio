Modules
-------

Each feature of the studio is implemented as a module. Modules live in their
own directory under `modules/{ModuleName}/` and contain `module.json`,
`assets/`, `controllers/`, `views/`, etc. The core `ModuleManager` handles
activation, deactivation and loading.
