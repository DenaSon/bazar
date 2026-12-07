#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
git diff --quiet
git diff --cached --quiet
test ! -e .env
cp .env.example .env
git check-ignore -q .env
composer install --no-interaction --prefer-dist --no-progress
php artisan key:generate --no-interaction
php artisan route:list --json > "$RUNNER_TEMP/racer-routes-before.json"
cp composer.lock "$RUNNER_TEMP/racer-composer-before.lock"
cp package-lock.json "$RUNNER_TEMP/racer-npm-before.lock"

# Keep the new Laravel providers inactive until an explicitly authorized configuration phase.
python3 - <<'PY'
import json
from pathlib import Path
p = Path('composer.json')
data = json.loads(p.read_text())
packages = [
    'spatie/laravel-permission',
    'spatie/laravel-activitylog',
    'laravel/fortify',
    'spatie/laravel-medialibrary',
    'laravel/sanctum',
    'laravel/reverb',
    'laravel/horizon',
    'shetabit/payment',
    'spatie/laravel-sitemap',
    'laravel/scout',
]
assert not (set(packages) & data['require'].keys()), 'Installer is for the initial dependency installation only.'
excluded = data.setdefault('extra', {}).setdefault('laravel', {}).setdefault('dont-discover', [])
excluded.extend(name for name in packages if name not in excluded)
# Fortify also installs these independently discovered auth packages.
excluded.extend(name for name in ['laravel/passkeys', 'laravel/sentinel'] if name not in excluded)
p.write_text(json.dumps(data, indent=4, ensure_ascii=False) + '\n')
PY

composer require --no-interaction --prefer-dist --no-progress --with-dependencies --minimal-changes \
    spatie/laravel-permission spatie/laravel-activitylog laravel/fortify \
    spatie/laravel-medialibrary laravel/sanctum laravel/reverb laravel/horizon \
    shetabit/payment spatie/laravel-sitemap laravel/scout brick/money

npm install --save-prod laravel-echo pusher-js --no-audit --no-fund
npm install --save-dev @playwright/test --no-audit --no-fund

composer validate --strict
composer check-platform-reqs
php artisan route:list --json > "$RUNNER_TEMP/racer-routes-after.json"
python3 - <<'PY'
import json, os
from pathlib import Path
root = Path(os.environ['RUNNER_TEMP'])
def routes(name):
    return sorted(json.dumps(r, sort_keys=True) for r in json.loads((root / name).read_text()))
before, after = routes('racer-routes-before.json'), routes('racer-routes-after.json')
if before != after:
    import difflib
    print('\n'.join(difflib.unified_diff(before, after, fromfile='before', tofile='after')))
    raise SystemExit('Dependency-only install unexpectedly changed the route table.')
print('Verified: existing route table unchanged.')
PY

npm run build
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= RACER_EXPECT_DB_DRIVER=sqlite php artisan test
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=racer_test DB_USERNAME=racer DB_PASSWORD=racer_ci_only DB_URL= RACER_EXPECT_DB_DRIVER=mysql php artisan test
bash scripts/check-boost.sh
composer audit --locked --no-interaction
npm audit --audit-level=high
npx --no-install playwright --version

python3 - <<'PY'
import json
import os
from pathlib import Path
php_names = [
    'spatie/laravel-permission', 'spatie/laravel-activitylog', 'laravel/fortify',
    'spatie/laravel-medialibrary', 'laravel/sanctum', 'laravel/reverb', 'laravel/horizon',
    'shetabit/payment', 'spatie/laravel-sitemap', 'laravel/scout', 'brick/money',
]
js_names = ['laravel-echo', 'pusher-js', '@playwright/test']
before = json.loads((Path(os.environ['RUNNER_TEMP']) / 'racer-composer-before.lock').read_text())
after = json.loads(Path('composer.lock').read_text())
def php_versions(lock):
    return {p['name']: p['version'] for p in lock['packages'] + lock['packages-dev']}
old, new = php_versions(before), php_versions(after)
npm = json.loads(Path('package-lock.json').read_text())['packages']
previous_npm = json.loads((Path(os.environ['RUNNER_TEMP']) / 'racer-npm-before.lock').read_text())['packages']
php_changes = [(n, v, new.get(n, 'removed')) for n, v in old.items() if new.get(n) != v]
js_changes = [(n, v.get('version'), npm.get(n, {}).get('version', 'removed')) for n, v in previous_npm.items() if n and v.get('version') != npm.get(n, {}).get('version', 'removed')]
for n in php_names:
    assert n in new, n
for n in js_names:
    assert 'node_modules/' + n in npm, n
print('PHP pre-existing dependency changes:', php_changes)
print('npm pre-existing dependency changes:', js_changes)
lines = [
    '# Approved packages — installation inventory', '',
    'Dependency installation only. No package configuration, provider activation, published migrations, product features, service credentials or browser binaries are included.',
    '', '| Composer package | Locked version |', '| --- | --- |',
]
lines += [f'| {n} | {new[n]} |' for n in php_names]
lines += ['', '| npm package | Locked version |', '| --- | --- |']
lines += [f'| {n} | {npm["node_modules/" + n]["version"]} |' for n in js_names]
lines += ['', 'pusher-js is the transport dependency for Laravel Echo/Reverb. Playwright browser installation and execution are deferred. PHP Laravel providers listed in composer.json extra.laravel.dont-discover are deliberately inactive pending configuration.', '', 'Redis server and PHP Redis connection configuration, queue workers, Reverb process, policies, storage collections, payment credentials, API contracts and search driver configuration remain deferred.', '', 'Existing locked PHP version changes:']
lines += [f'- {n}: {a} -> {b}' for n,a,b in php_changes] or ['- None.']
lines += ['', 'Existing locked npm version changes:']
lines += [f'- {n}: {a} -> {b}' for n,a,b in js_changes] or ['- None.']
lines += ['', 'Verification before commit: existing route table unchanged, Composer validation and platform requirements, asset build, Pint, Larastan, SQLite and MySQL tests, Boost MCP handshake, dependency audits and Playwright CLI version.', '']
Path('docs/development/PACKAGES.md').write_text('\n'.join(lines))
PY

# Stage only the approved dependency manifests and generated inventory.
git add composer.json composer.lock package.json package-lock.json docs/development/PACKAGES.md
unexpected="$(git status --porcelain --untracked-files=all | grep -vE '^[AM]  (composer\.json|composer\.lock|package\.json|package-lock\.json|docs/development/PACKAGES\.md)$' || true)"
if [[ -n "$unexpected" ]]; then
    printf 'Unexpected worktree changes:\n%s\n' "$unexpected"
    exit 1
fi
git diff --cached --check
git diff --cached --stat
