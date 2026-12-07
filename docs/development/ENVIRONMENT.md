# Development environment

## Defaults

- PHP 8.4, Composer 2, Node.js 24 and npm.
- Application locale: fa; fallback: en. Initial generic validation translations are partial; untranslated framework messages may use English.
- Internal application timezone: UTC. Default display timezone: Asia/Tehran. The display configuration is a convention, not a date conversion implementation.
- SQLite is the zero-configuration local default. MySQL 8.4 is the intended database engine.
- .env.example is a development template, not a deployment configuration. Production must disable debug, use distinct credentials and a separate environment.

Run `bash scripts/setup-dev.sh` in a trusted clone. It uses committed lockfiles and creates a fresh local SQLite database only when it creates a fresh .env. Existing environments are not automatically migrated.

## Optional standalone MySQL service (Docker)

This service is for development only; Docker must be available in the chosen environment. No software needs to be installed on the project owner's personal machine if an appropriate cloud environment is used.

1. Copy .env.mysql.example to .env.mysql; set a unique local password (never production credentials).
2. Run `docker compose --env-file .env.mysql -f compose.dev.yaml up -d --wait mysql`.
3. Configure the untracked application .env: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3307, DB_DATABASE=racer, DB_USERNAME=racer, DB_PASSWORD equal to your local password. Leave DB_URL unset. Use the host connection only from the same Docker host.
4. Confirm the target database is the disposable racer development database, then run `php artisan migrate`.

The database is bound to loopback only, with a persistent named development volume and a random root password. Do not expose port 3307 publicly. Stop it with `docker compose --env-file .env.mysql -f compose.dev.yaml down`; do not remove its volume unless you intentionally want to erase local development data.

The CI MySQL service is separate and disposable. CI uses an explicit database driver assertion; it never uses an external database.

## Codex

Follow the Boost instructions in STACK.md. The project includes MCP configuration, but a live Codex client session must be verified independently.
