# Development environment

## Development defaults

- PHP 8.4, Composer 2, Node.js 24 and npm.
- Application locale: fa_AF (Dari); fallback: en. Supported UI locales: fa_AF, ps, en. Initial generic validation translations are partial; untranslated framework messages may use English.
- Internal application timezone: UTC. Display timezone: Asia/Kabul. The display configuration is a convention, not a date conversion implementation.
- SQLite is the zero-configuration local default. MySQL 8.4 is the intended database engine.
- .env.example is a development template, not a deployment configuration. Production must disable debug, use distinct credentials and a separate environment.

Run `bash scripts/setup-dev.sh` in a trusted clone. It uses committed lockfiles and creates a fresh local SQLite database only when it creates a fresh .env. Existing environments are not automatically migrated.

## Optional standalone MySQL service (Docker)

The Bazar development database uses a separate Compose project and named volume. Existing environments must be reviewed manually; do not copy credentials or data from another project.

This service is for development only; Docker must be available in the chosen environment. No software needs to be installed on the project owner's personal machine if an appropriate cloud environment is used.

1. Copy .env.mysql.example to .env.mysql; set a unique local password (never production credentials).
2. Run `docker compose --env-file .env.mysql -f compose.dev.yaml up -d --wait mysql`.
3. Configure the untracked application .env: DB_CONNECTION=mysql, DB_HOST=127.0.0.1, DB_PORT=3307, DB_DATABASE=bazar, DB_USERNAME=bazar, DB_PASSWORD equal to your local password. Leave DB_URL unset. Use the host connection only from the same Docker host.
4. Confirm the target database is the disposable bazar development database, then run `php artisan migrate`.

The database is bound to loopback only, with a persistent named development volume and a random root password. Do not expose port 3307 publicly. Stop it with `docker compose --env-file .env.mysql -f compose.dev.yaml down`; do not remove its volume unless you intentionally want to erase local development data.

The CI MySQL service is separate and disposable. CI uses an explicit database driver assertion; it never uses an external database.

## Codex

Follow the Boost instructions in STACK.md. The project includes MCP configuration, but a live Codex client session must be verified independently.

### Restricted network and native MCP verification

Do not broaden internet access unnecessarily. The base Vite build uses system fonts rather than fetching a remote font during compilation; typography is deferred to the approved design system. Composer audits still require access to Packagist (packagist.org; allow additional exact hosts only if logs show a need). Keep dependency audits mandatory; a proxy 403 is an incomplete audit, not a clean result. Use CI for independent evidence.

Start a fresh Codex task on the latest master. Verify git HEAD, dependency installation, build, both test databases where available, and code-quality gates. Use the project's .codex/config.toml only in a trusted environment. A direct tool call by the active Codex agent to laravel-boost/get-absolute-url or another read-only tool is required to prove native MCP attachment. Running scripts/check-boost.sh or codex mcp list alone does not establish that the current agent has the server. If the cloud session cannot attach local MCP servers, record that limitation and use a supported trusted Codex client environment; never expose Boost to the public internet or use production databases. See [OPERATIONS.md](OPERATIONS.md) for the isolated database queue and browser checks.

For an existing Codespace or clone, setup does not overwrite .env. Review APP_NAME, APP_LOCALE, APP_DISPLAY_TIMEZONE, local database settings and Compose env variable names against the examples. Do not delete existing volumes or migrate another project's database.
