# Project Context & Environment
This is a Laravel application running inside Docker via **Laravel Sail**.

## Critical Execution Rules
- **NEVER run `php`, `composer`, `npm`, or `pint` directly on the host machine.**
- **ALWAYS prefix commands with `./vendor/bin/sail`** (do not assume a `sail` shell alias exists in the agent's subshell).
- Before running commands, ensure containers are running (`./vendor/bin/sail ps`). If stopped, start them with `./vendor/bin/sail up -d`.
