# Local operations foundation

Default development remains SQLite + database queue and cache; Reverb browser connection is off. No external service is required by composer setup.

For isolated Redis development, copy .env.redis.example to .env.redis, choose a unique password, and run:
```bash
docker compose --env-file .env.redis -f compose.redis.yaml up -d
```
Set REDIS_PORT=6380 and REDIS_PASSWORD in the untracked .env. PHP needs phpredis, pcntl and posix (Linux/WSL or the development container). Set QUEUE_CONNECTION=redis only when intentionally using Redis. Start php artisan horizon for worker supervision only; the dashboard and API are not registered. Do not publish Horizon routes before access policy approval.

To use Reverb locally, generate distinct app ID, key and secret in .env, use loopback host and restricted allowed origins. Set BROADCAST_CONNECTION=reverb and VITE_REVERB_ENABLED=true only in the intended environment; rebuild assets after changing Vite variables. Start php artisan reverb:start. Never expose REVERB_APP_SECRET via VITE_ variables. No product channels are registered. For deployment use TLS, explicit allowed origins, secret storage, supervised processes and capacity/retention decisions.

CI uses disposable MySQL and Redis containers and a separate temporary SQLite file for the real service smoke. With dependencies installed, Chromium installed (npx playwright install --with-deps chromium), and a dedicated disposable loopback Redis instance, run RACER_SERVICE_SMOKE=1 bash scripts/check-services.sh (set REDIS_PORT and REDIS_PASSWORD for that instance). Do not point the smoke test at shared or production Redis. The script starts temporary loopback HTTP and Reverb servers and uses a test-only public probe channel containing no user data. It requires the test router and never adds product routes. Browser traces and reports are ignored by Git.

Redis database IDs 0/1/2/3 are initial standalone local defaults. Logical separation is not physical isolation; use distinct services and appropriate durability/eviction settings for production. The provisional worker concurrency of one is not a capacity decision.

## MVP policy

Keep database-backed local queues/cache and disabled Reverb as simple defaults. Redis/Horizon and realtime smoke tests verify imported technical options; internal chat and product realtime channels are Post-MVP. The legacy smoke environment variable above must match the scripts until the coordinated MVP-01 rename. Production settings require a separate release review.
