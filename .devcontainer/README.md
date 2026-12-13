# Bazar — GitHub Codespaces

Open [Bazar in Codespaces](https://codespaces.new/DenaSon/bazar), select master and the smallest available machine. The repository already contains Laravel; the dev container only installs locked dependencies, builds assets and initializes a disposable SQLite database on a new local environment. It never pushes code or regenerates an existing application key.

Use `bash .devcontainer/setup.sh` to retry setup after resolving an error. For an existing environment, inspect its database settings before manually running migrations. Keep forwarded port 8000 private.

```bash
php artisan test
php artisan serve --host=0.0.0.0 --port=8000
```

See [development stack](../docs/development/STACK.md), [workflow](../docs/development/WORKFLOW.md) and [MySQL configuration](../docs/development/ENVIRONMENT.md). Stop the Codespace when idle. Container startup on a real Codespace must be verified separately.

MVP-01 aligns the container label and runtime defaults with Bazar. Review existing untracked .env settings manually; setup does not overwrite them. Codespaces startup must be verified for this repository; no successful Bazar startup is claimed.
