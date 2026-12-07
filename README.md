# Racer

Rewrite project. **Technical foundation only — product implementation requires explicit owner approval.**

## Stack and quality

Laravel 13, PHP 8.4, Livewire 4, Mary UI 2, Tailwind CSS 4, daisyUI 5, Node 24, MySQL 8.4, Pest, Larastan, Pint and Laravel Boost. Dependencies are locked; GitHub Actions verifies both SQLite and MySQL, asset builds, code style, static analysis, dependency audits, real Redis/Horizon/Reverb/Echo smoke tests, Chromium and MCP.

## Development

On a trusted Linux/WSL/Git Bash environment with the prerequisites installed:

```bash
bash scripts/setup-dev.sh
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

The default local environment is SQLite. For the separate MySQL development service see the environment guide. The setup script does not reset existing application keys, overwrite .env, run migrations against external databases or push code.

## Documentation

- [Development stack](docs/development/STACK.md)
- [Environment and MySQL](docs/development/ENVIRONMENT.md)
- [Engineering workflow and TDD](docs/development/WORKFLOW.md)
- [Technical baseline checklist](docs/development/BASELINE.md)
- [Package configuration and verification](docs/development/PACKAGE-CONFIGURATION.md)
- [Redis and realtime operations](docs/development/OPERATIONS.md)
- [Agent instructions](AGENTS.md)
- [CI runs](https://github.com/DenaSon/racer/actions/workflows/ci.yml)

No production deployment, legacy migration or business functionality is included.
