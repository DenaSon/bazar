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
php artisan route:list --json > "$RUNNER_TEMP/racer-phase1-routes-before.json"
python3 - <<'PY'
from pathlib import Path
import shutil
def copy(src, dest, changes=()):
    target = Path(dest)
    assert not target.exists(), f'Unexpected existing file: {target}'
    text = Path(src).read_text()
    for before, after in changes:
        assert before in text, (src, before)
        text = text.replace(before, after, 1)
    target.write_text(text)
copy('vendor/spatie/laravel-permission/config/permission.php', 'config/permission.php')
copy('vendor/spatie/laravel-activitylog/config/activitylog.php', 'config/activitylog.php', [
    ("'default_except_attributes' => []", "'default_except_attributes' => ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes']"),
])
copy('vendor/spatie/laravel-medialibrary/config/media-library.php', 'config/media-library.php', [
    ("env('MEDIA_DISK', 'public')", "env('MEDIA_DISK', 'local')"),
])
copy('vendor/spatie/laravel-sitemap/config/sitemap.php', 'config/sitemap.php')
copy('vendor/laravel/scout/config/scout.php', 'config/scout.php', [
    ("env('SCOUT_DRIVER', 'collection')", "env('SCOUT_DRIVER', 'database')"),
    ("'after_commit' => false", "'after_commit' => true"),
])
# Config templates only; do not activate any authentication or operational dashboard routes.
copy('vendor/laravel/fortify/config/fortify.php', 'config/fortify.php')
copy('vendor/laravel/sanctum/config/sanctum.php', 'config/sanctum.php')
copy('vendor/laravel/horizon/config/horizon.php', 'config/horizon.php')
copy('vendor/laravel/reverb/config/reverb.php', 'config/reverb.php', [
    ("env('REVERB_SERVER_HOST', '0.0.0.0')", "env('REVERB_SERVER_HOST', '127.0.0.1')"),
    ("'allowed_origins' => ['*']", "'allowed_origins' => array_values(array_filter(array_map('trim', explode(',', env('REVERB_ALLOWED_ORIGINS', 'localhost,127.0.0.1')))))"),
])
for package, stub, target, table in [
    ('laravel-permission', 'create_permission_tables', '2026_12_07_000001_create_permission_tables.php', None),
    ('laravel-activitylog', 'create_activity_log_table', '2026_12_07_000002_create_activity_log_table.php', 'activity_log'),
    ('laravel-medialibrary', 'create_media_table', '2026_12_07_000003_create_media_table.php', 'media'),
]:
    src = Path('vendor/spatie') / package / 'database/migrations' / (stub + '.php.stub')
    text = src.read_text()
    if table and 'function down(' not in text:
        assert text.rstrip().endswith('};')
        text = text.rstrip()[:-2] + f"\n    public function down(): void\n    {{\n        Schema::dropIfExists('{table}');\n    }}\n}};\n"
    dest = Path('database/migrations') / target
    assert not dest.exists()
    dest.write_text(text)
PY
# Explicit provider activation; keep Composer's auto-discovery exclusions unchanged.
python3 - <<'PY'
from pathlib import Path
p = Path('bootstrap/providers.php')
s = p.read_text()
assert 'AppServiceProvider::class,' in s
p.write_text(s.replace('AppServiceProvider::class,', '''AppServiceProvider::class,
    \\Spatie\\Permission\\PermissionServiceProvider::class,
    \\Spatie\\Activitylog\\ActivitylogServiceProvider::class,
    \\Spatie\\MediaLibrary\\MediaLibraryServiceProvider::class,
    \\Spatie\\Sitemap\\SitemapServiceProvider::class,
    \\Laravel\\Scout\\ScoutServiceProvider::class,'''))
p = Path('app/Models/User.php')
s = p.read_text()
assert 'use HasFactory, Notifiable;' in s
s = s.replace('use Illuminate\\Notifications\\Notifiable;', 'use Illuminate\\Notifications\\Notifiable;\nuse Spatie\\Permission\\Traits\\HasRoles;')
s = s.replace('use HasFactory, Notifiable;', 'use HasFactory, HasRoles, Notifiable;')
p.write_text(s)
PY
php artisan config:clear
php artisan route:list --json > "$RUNNER_TEMP/racer-phase1-routes-after.json"
python3 - <<'PY'
import os,json
from pathlib import Path
p=Path(os.environ['RUNNER_TEMP'])
def routes(name):
    return sorted(json.dumps(x,sort_keys=True) for x in json.loads((p/name).read_text()))
assert routes('racer-phase1-routes-before.json') == routes('racer-phase1-routes-after.json'), 'Unexpected route changes'
print('Verified: no new HTTP routes')
PY
cp scripts/fixtures/PackageFoundationTest.php tests/Feature/PackageFoundationTest.php
npm ci --no-audit --no-fund
npm run build
# Format only files introduced or changed by this phase.
vendor/bin/pint --dirty
vendor/bin/pint tests/Feature/PackageFoundationTest.php
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= RACER_EXPECT_DB_DRIVER=sqlite php artisan test
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=racer_test DB_USERNAME=racer DB_PASSWORD=racer_ci_only DB_URL= RACER_EXPECT_DB_DRIVER=mysql php artisan test
bash scripts/check-boost.sh
composer audit --locked --no-interaction
npm audit --audit-level=high
git add tests/Feature/PackageFoundationTest.php bootstrap/providers.php app/Models/User.php config/permission.php config/activitylog.php config/media-library.php config/sitemap.php config/scout.php config/fortify.php config/sanctum.php config/horizon.php config/reverb.php database/migrations/2026_12_07_00000*_*.php
git diff --cached --check
git diff --cached --stat
