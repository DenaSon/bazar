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
php artisan route:list --json > "$RUNNER_TEMP/racer-phase3-before.json"
python3 - <<'PY'
import json,re
from pathlib import Path
files=json.loads(Path('scripts/fixtures/operations-files.json').read_text())
def change(path,fn):
    p=Path(path)
    orig=p.read_text()
    out=fn(orig)
    assert out!=orig,path
    files[path]=out
def sub(s,old,new):
    assert old in s,old
    return s.replace(old,new,1)
def database(s):
    m=re.search(r"        'cache' => \[\n[\s\S]+?\n        \],\n",s)
    assert m
    cache=m.group()
    return sub(s,cache,cache+'\n'+cache.replace("'cache' =>","'queue' =>").replace("REDIS_CACHE_DB', '1'","REDIS_QUEUE_DB', '2'")+'\n'+cache.replace("'cache' =>","'horizon-meta' =>").replace("REDIS_CACHE_DB', '1'","REDIS_HORIZON_DB', '3'"))
change('config/database.php',database)
change('config/queue.php',lambda s: sub(sub(sub(s,"'after_commit' => false,\n        ],\n\n        'beanstalkd'","'after_commit' => true,\n        ],\n\n        'beanstalkd'"),"env('REDIS_QUEUE_CONNECTION', 'default')","env('REDIS_QUEUE_CONNECTION', 'queue')"),"'block_for' => null,\n            'after_commit' => false","'block_for' => null,\n            'after_commit' => true"))
change('config/horizon.php',lambda s: sub(sub(sub(s,"'use' => 'default'","'use' => 'horizon-meta'"),"'maxProcesses' => 10","'maxProcesses' => 1"),"'maxProcesses' => 3","'maxProcesses' => 1"))
change('config/reverb.php',lambda s: sub(sub(s,"env('REVERB_APP_ACCEPT_CLIENT_EVENTS_FROM', 'members')","env('REVERB_APP_ACCEPT_CLIENT_EVENTS_FROM', 'none')"),"env('REVERB_APP_RATE_LIMITING_ENABLED', false)","env('REVERB_APP_RATE_LIMITING_ENABLED', true)"))
change('bootstrap/providers.php',lambda s: sub(s,'    SanctumServiceProvider::class,','    SanctumServiceProvider::class,\n    \\Laravel\\Sentinel\\SentinelServiceProvider::class,\n    \\App\\Providers\\QueueInfrastructureServiceProvider::class,\n    \\Laravel\\Reverb\\ApplicationManagerServiceProvider::class,\n    \\Laravel\\Reverb\\ReverbServiceProvider::class,'))
change('.env.example',lambda s:sub(s,'REDIS_PORT=6379','''REDIS_PORT=6379
REDIS_DB=0
REDIS_CACHE_DB=1
REDIS_QUEUE_DB=2
REDIS_HORIZON_DB=3
REDIS_QUEUE_CONNECTION=queue
# Redis and Reverb remain opt-in for local development.
REVERB_APP_ID=
REVERB_APP_KEY=
REVERB_APP_SECRET=
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
REVERB_SERVER_HOST=127.0.0.1
REVERB_SERVER_PORT=8080
REVERB_ALLOWED_ORIGINS=localhost,127.0.0.1
VITE_REVERB_ENABLED=false
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"'''))
change('.gitignore',lambda s:s+'!.env.redis.example\n/playwright-report/\n/test-results/\n')
change('.devcontainer/Dockerfile',lambda s:sub(s,'    rm -rf /var/lib/apt/lists/*','    if ! php -r "exit(extension_loaded(\'redis\') ? 0 : 1);"; then \\\n        pecl install redis; \\\n        docker-php-ext-enable redis; \\\n    fi; \\\n    rm -rf /var/lib/apt/lists/*'))
def npm(s):
    p=json.loads(s)
    p['scripts']['test:browser']='playwright test'
    return json.dumps(p,indent=4)+'\n'
change('package.json',npm)
change('docs/development/PACKAGE-CONFIGURATION.md',lambda s:sub(s,'Redis, queue and Horizon access policy, Reverb/Echo, browser tests and service isolation. No product broadcast channels or production exposure. Verify services independently.','Redis standalone logical databases, after-commit queue dispatch, worker-only Horizon, opt-in Reverb/Echo with restricted origins and Chromium verification. No product channels or production exposure. See OPERATIONS.md. Production TLS, capacity and access policy remain deferred.'))
for name,content in files.items():
    p=Path(name)
    p.parent.mkdir(parents=True,exist_ok=True)
    p.write_text(content)
Path(__import__('os').environ['RUNNER_TEMP'],'racer-phase3-files.json').write_text(json.dumps(list(files)))
PY
php artisan config:clear
php artisan route:list --json > "$RUNNER_TEMP/racer-phase3-after.json"
python3 - <<'PY'
import os,json,difflib
from pathlib import Path
p=Path(os.environ['RUNNER_TEMP'])
def routes(name):
    return sorted(json.dumps(x,sort_keys=True) for x in json.loads((p/name).read_text()))
before,after=routes('racer-phase3-before.json'),routes('racer-phase3-after.json')
if before != after:
    print('\n'.join(difflib.unified_diff(before,after)))
    raise SystemExit('Unexpected HTTP routes')
print('Verified: no new HTTP routes')
PY
composer validate --strict
composer check-platform-reqs
npm ci --no-audit --no-fund
npm run build
RACER_REDIS_PASSWORD=ci_validation docker compose -f compose.redis.yaml config --quiet
stage() {
python3 - <<'PY'
import json,subprocess,os
from pathlib import Path
files=json.loads(Path(os.environ['RUNNER_TEMP'],'racer-phase3-files.json').read_text())
subprocess.run(['git','add','--',*files],check=True)
PY
}
stage
vendor/bin/pint --dirty
vendor/bin/pint --test
vendor/bin/phpstan analyse --no-progress
DB_CONNECTION=sqlite DB_DATABASE=:memory: DB_URL= RACER_EXPECT_DB_DRIVER=sqlite php artisan test
DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_PORT=3306 DB_DATABASE=racer_test DB_USERNAME=racer DB_PASSWORD=racer_ci_only DB_URL= RACER_EXPECT_DB_DRIVER=mysql php artisan test
npx playwright install --with-deps chromium
bash scripts/check-services.sh
bash scripts/check-boost.sh
composer audit --locked --no-interaction
npm audit --audit-level=high
stage
git diff --cached --check
git diff --cached --stat
