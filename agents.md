# Project Context & Environment
This is a Laravel application running inside Docker via **Laravel Sail**.

## Critical Execution Rules
- **NEVER run `php`, `composer`, `npm`, or `pint` directly on the host machine.**
- **ALWAYS prefix commands with `./vendor/bin/sail`** (do not assume a `sail` shell alias exists in the agent's subshell).
- Before running commands, ensure containers are running (`./vendor/bin/sail ps`). If stopped, start them with `./vendor/bin/sail up -d`.

- ## Environment & Docker (Laravel Sail)
* **Pre-flight Docker Check:** Always verify that the Docker daemon is running (`docker info > /dev/null 2>&1`) before running `./vendor/bin/sail up -d` or any Sail commands.
* **Handling Inactive Docker:** If Docker is not running, **do not** attempt to run `sail up`. Instead, inform the user that Docker Desktop / the Docker daemon needs to be started first, and wait for confirmation before proceeding.


## Testing
- Always run PHP tests inside Sail; never run `phpunit` or `artisan test` directly on the host.
- Run tests with `./vendor/bin/sail test <test-file-or-filter>`.
- If Laravel log or PHPUnit cache permission errors occur, run PHPUnit in the container with `LOG_CHANNEL=stderr` and `--do-not-cache-result`, for example:
  `./vendor/bin/sail exec laravel.test sh -lc 'LOG_CHANNEL=stderr ./vendor/bin/phpunit --do-not-cache-result <test-file-or-filter>'`
