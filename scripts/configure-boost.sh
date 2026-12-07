#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
test -f composer.lock
composer install --no-interaction --prefer-dist --no-progress
test ! -e .env
cp .env.example .env
git check-ignore -q .env
php artisan key:generate --no-interaction
php artisan boost:install --guidelines --skills --mcp --no-interaction
# Boost may emit machine-specific PHP and workspace paths. Keep only the
# portable project-local transport for the checked-in MCP configuration.
python3 - <<'PY'
import json
import pathlib
import tomllib

root = pathlib.Path.cwd()
codex = root / '.codex/config.toml'
cfg = tomllib.loads(codex.read_text())
assert 'laravel-boost' in cfg['mcp_servers'], cfg
assert set(cfg['mcp_servers']) == {'laravel-boost'}, 'Unexpected Codex MCP server'
codex.write_text('[mcp_servers.laravel-boost]\ncommand = "php"\nargs = ["artisan", "boost:mcp"]\n')
claude = root / '.mcp.json'
cfg = json.loads(claude.read_text())
assert 'laravel-boost' in cfg['mcpServers'], cfg
assert set(cfg['mcpServers']) == {'laravel-boost'}, 'Unexpected Claude MCP server'
cfg['mcpServers']['laravel-boost'] = {'command': 'php', 'args': ['artisan', 'boost:mcp']}
claude.write_text(json.dumps(cfg, indent=4) + '\n')
agents = (root / 'AGENTS.md').read_text()
assert 'Scope gate' in agents, 'Custom scope guidelines missing from AGENTS.md'
assert 'php.new/install' not in agents, 'Bootstrap guidelines were not replaced'
for name in ['laravel-best-practices', 'livewire-development', 'tailwindcss-development', 'testing-best-practices']:
    for directory in ['.agents/skills', '.claude/skills']:
        assert (root / directory / name / 'SKILL.md').is_file(), (directory, name)
print('Verified Codex and Claude project instructions and skills')
PY
bash scripts/check-boost.sh
git add -A
if git diff --cached --name-only | grep -Fxv '.env.example' | grep -E '(^|/)(\.env($|\.)|auth\.json$|vendor/|node_modules/|database\.sqlite$|public/build/|[^/]*\.key$)'; then
    echo "Unexpected generated files staged."
    exit 1
fi
git diff --cached --check
git diff --cached --stat
