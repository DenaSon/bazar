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
php artisan route:list --json > "$RUNNER_TEMP/racer-phase2-before.json"
python3 - <<'PY'
from pathlib import Path
import shutil
for source,target in [
    ('vendor/laravel/fortify/database/migrations/2014_10_12_200000_add_two_factor_columns_to_users_table.php','database/migrations/2026_12_07_000004_add_two_factor_columns_to_users_table.php'),
    ('vendor/laravel/sanctum/database/migrations/2019_12_14_000001_create_personal_access_tokens_table.php','database/migrations/2026_12_07_000005_create_personal_access_tokens_table.php'),
]:
    assert not Path(target).exists(), target
    shutil.copyfile(source,target)
def replace(path, changes):
    p=Path(path)
    s=p.read_text()
    for before,after in changes:
        assert before in s, (path,before)
        s=s.replace(before,after,1)
    p.write_text(s)
replace('bootstrap/providers.php', [
    ('    ScoutServiceProvider::class,', '    ScoutServiceProvider::class,\n    \\Laravel\\Fortify\\FortifyServiceProvider::class,\n    \\Laravel\\Sanctum\\SanctumServiceProvider::class,'),
])
replace('app/Providers/AppServiceProvider.php', [
    ('        //', '        // Keep auth HTTP endpoints unavailable until the product identity contract is approved.\n        \\Laravel\\Fortify\\Fortify::ignoreRoutes();'),
])
replace('app/Models/User.php', [
    ("#[Hidden(['password', 'remember_token'])]", "#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]"),
    ('use HasFactory, HasRoles, Notifiable;', 'use \\Laravel\\Sanctum\\HasApiTokens, HasFactory, HasRoles, Notifiable, \\Laravel\\Fortify\\TwoFactorAuthenticatable;'),
])
replace('config/fortify.php', [
    ("'views' => true", "'views' => false"),
    ("'home' => '/home'", "'home' => '/'"),
    ("""        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::updateProfileInformation(),
        Features::updatePasswords(),
        Features::twoFactorAuthentication(),
        Features::passkeys(),""", """        Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]),"""),
])
replace('config/sanctum.php', [
    ("'guard' => ['web'],", "'guard' => ['web'],\n\n    'routes' => false,"),
    ("'expiration' => null", "'expiration' => 60"),
    ("env('SANCTUM_TOKEN_PREFIX', '')", "env('SANCTUM_TOKEN_PREFIX', 'racer_')"),
])
PY
# Payment configuration intentionally denies all drivers until provider approval.
# The built-in Local driver is exercised directly in isolated tests only.
cat > config/payment.php <<'PHP'
<?php

return [
    'default' => null,
    'drivers' => [],
    'map' => [],
];
PHP
cp scripts/fixtures/IdentityFoundationTest.php tests/Feature/IdentityFoundationTest.php
php artisan config:clear
php artisan route:list --json > "$RUNNER_TEMP/racer-phase2-after.json"
python3 - <<'PY'
import os,json,difflib
from pathlib import Path
p=Path(os.environ['RUNNER_TEMP'])
def routes(name):
    return sorted(json.dumps(x,sort_keys=True) for x in json.loads((p/name).read_text()))
before,after=routes('racer-phase2-before.json'),routes('racer-phase2-after.json')
if before != after:
    print('\n'.join(difflib.unified_diff(before,after)))
    raise SystemExit('Unexpected HTTP routes')
print('Verified: no new HTTP routes')
PY
npm ci --no-audit --no-fund
npm run build
vendor/bin/pint --dirty
vendor/bin/pint tests/Feature/IdentityFoundationTest.php
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= RACER_EXPECT_DB_DRIVER=sqlite php artisan test
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=racer_test DB_USERNAME=racer DB_PASSWORD=racer_ci_only DB_URL= RACER_EXPECT_DB_DRIVER=mysql php artisan test
bash scripts/check-boost.sh
composer audit --locked --no-interaction
npm audit --audit-level=high
git add bootstrap/providers.php app/Providers/AppServiceProvider.php app/Models/User.php config/fortify.php config/sanctum.php config/payment.php database/migrations/2026_12_07_000004_add_two_factor_columns_to_users_table.php database/migrations/2026_12_07_000005_create_personal_access_tokens_table.php tests/Feature/IdentityFoundationTest.php
git diff --cached --check
git diff --cached --stat
