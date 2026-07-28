Internal API endpoints for the studio.

All module APIs should be registered under `api/` and be accessible via a
single entrypoint (e.g. `api/index.php`). API calls must enforce CSRF and
authorization. This folder contains a lightweight router stub for Phase 1.
