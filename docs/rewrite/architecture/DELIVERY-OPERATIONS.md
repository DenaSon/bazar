# طرح تحویل مستمر، استقرار و بهره‌برداری

شناسه AT-RW-ARCH-OPS-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [ARCHITECTURE.md](../ARCHITECTURE.md)، [NON-FUNCTIONAL-REQUIREMENTS.md](../NON-FUNCTIONAL-REQUIREMENTS.md)، [EVENTS-QUEUES-SCHEDULES.md](../EVENTS-QUEUES-SCHEDULES.md)، [MIGRATION-PLAN.md](../MIGRATION-PLAN.md)، DEC-001/010/034…046.
این طرح پیشنهاد CI/CD و استقرار مقصد است؛ هیچ workflow، سرور، credential، محیط یا هزینه واقعی ایجاد/انتخاب نشده.

## ۱. محیط‌ها و مرز انتشار

| محیط | هدف | داده/اتصال | سیاست |
|---|---|---|---|
| Local | توسعه و بازتولید خطا | MySQL و Redis ایزوله، fake provider، seed مصنوعی | Docker Compose نامزد؛ بدون داده و کلید تولید |
| CI / Testing | آزمون خودکار و build | MySQL نسخه همسان مقصد، Redis جدا، fake HTTP/SMS/mail/storage | DB موقت و حذف بعد از job؛ guard علیه production DB |
| Staging | پذیرش و تمرین استقرار/مهاجرت | داده مصنوعی یا پالایش‌شده با مجوز؛ sandbox provider | access محدود؛ artifact همان production؛ عدم ارسال پیامک/پرداخت واقعی بدون مجوز |
| Production | خدمت کاربران | DB/Redis/storage و provider مجاز | secrets جدا؛ approval، audit، backup، health و rollback |

شاخه فعلی docs/rewrite-analysis مستندسازی است و هرگز deploy نشود. آینده: PR کوتاه‌عمر به شاخه محافظت‌شده توسعه، release tag نسخه‌دار و commit SHA immutable؛ نام شاخه واقعی و repository مقصد نیازمند تأیید. GitHub Actions انتخاب پیشنهادی CI/CD؛ availability required reviewer برای private repo به plan بستگی دارد. اگر امکان native approval نیست، job انتشار production با کنترل دسترسی و تأیید مستقل ثبت‌شده در سامانه عملیات اجرا شود؛ دورزدن approval مجاز نیست.

## ۲. خط لوله CI پیشنهادی

```mermaid
flowchart TD
  PR[Pull request / protected branch] --> L[Lockfiles and dependency checks]
  L --> S[Lint / static analysis / secret scan]
  L --> T[Isolated MySQL and Redis tests]
  L --> B[Vite build / frontend checks]
  S --> G{All required gates pass?}
  T --> G
  B --> G
  G -->|no| STOP[Block merge or release]
  G -->|yes| A[Versioned immutable artifact]
  A --> ST[Deploy staging]
  ST --> E[Smoke / E2E / migration checks]
  E --> AP{Authorized production approval}
  AP -->|yes| PD[Deploy same artifact]
  AP -->|no| HOLD[No production change]
  PD --> H[Health and smoke / monitor]
  H -->|failed| RB[Stop rollout / assessed rollback]
```

| مرحله | کنترل | معیار خروج |
|---|---|---|
| CI-01 | Composer/npm lockfiles، PHP extensions، Node LTS سازگار، pinned actions | نصب reproducible در clean environment؛ عدم استفاده از dependency شناور بدون lock |
| CI-02 | Pint، تحلیل PHPStan/Larastan، ممنوعیت import بین‌ماژولی، lint frontend | عدم regression از baseline مصوب، عدم خطای مسدودکننده |
| CI-03 | Composer/npm audit، secret scan، SBOM نامزد، مجوز بسته‌ها و CVE review | بدون نقص مسدودکننده تأییدشده؛ exception مستند و دارای مالک |
| CI-04 | unit موتور و پول، Feature و Policy، API/Livewire، integration MySQL/Redis | pass سناریوهای مصوب و منفی، بدون اتصال تولید؛ SQLite جایگزین کامل MySQL نیست |
| CI-05 | concurrency/idempotency/failure injection، browser E2E منتخب | ظرفیت/ledger/result بدون اثر اضافه؛ خطا قابل مشاهده؛ آزمون رندر RTL |
| CI-06 | Vite build، manifest، artifact و checksum | فایل CSS/JS minified/fingerprinted؛ no secrets؛ artifact commit SHA مشخص |
| CI-07 | staging deploy، migration compatibility، smoke/contract tests | تأیید staging و evidence نسخه |
| CI-08 | approval production، deploy و health | مالک مجاز، release ID، گزارش خطا، امکان توقف و rollback ارزیابی‌شده |

CI برای تغییرات صرفاً مستندات می‌تواند فقط Markdown/link check داشته باشد؛ هیچ trigger اجرایی برای شاخه فعلی ساخته نشود. PR غیرقابل اعتماد به secrets deploy دسترسی نداشته باشد؛ permissions کمینه، actions third-party pinned SHA، artifact provenance و environment scopes. deployment concurrency بر محیط؛ لغو وسط migration بدون بررسی ممنوع. شرط release به branch/tag محافظت‌شده، approval و artifact آزموده‌شده. کلید SSH کوتاه‌عمر/OIDC در صورت پشتیبانی host، در غیر این صورت credential محدود و rotation مصوب.

## ۳. topology پیشنهادی کم‌پیچیدگی

- reverse proxy HTTPS/TLS، محدودسازی request، timeout مناسب Livewire/upload و مسیر WSS؛ document root فقط public/؛ health endpoint بدون secret یا جزئیات حساس.
- PHP-FPM web process قابل scale افقی؛ session/cache مشترک. filesystem محلی web instance منبع مشترک فایل نیست؛ storage مستقل/مشترک برای چند web instance.
- MySQL InnoDB پایدار، ارتباط خصوصی/TLS حسب شبکه، backup رمزنگاری‌شده، user محدود runtime؛ DDL فقط نقش migration مجاز. read replica فقط پس از baseline و با رعایت read-your-writes برای وضعیت حساس.
- Redis برای cache/session/queue: جدا کردن persistent queue/session از cache evictable (instance یا سیاست عملیاتی مناسب؛ logical DB به تنهایی isolation eviction نمی‌دهد)؛ monitoring memory، persistence، recovery؛ Redis down به معنی خطای کنترل‌شده، نه bypass.
- workerها زیر process supervisor؛ Horizon نامزد مدیریت صف Redis. Scheduler واحد یا قفل distributed و on-one-server؛ Reverb process جدا، reverse proxy WSS، allowed origins و auth channel. scale Reverb پس از اندازه‌گیری connection count.
- فایل public و private جدا؛ storage S3-compatible یا volume پایدار با backup و checksum؛ private فقط با authorization.
- پیشنهاد start ساده روی VPS/container یا managed service بر اساس budget و قابلیت host؛ تک‌سرور می‌تواند single point of failure باشد؛ SLA بدون معماری HA و baseline تعهد نمی‌شود. تفکیک process حتی اگر هم‌میزبان، و جداسازی محیط staging/production؛ Kubernetes/Octane/cluster از ابتدا الزامی نیست.

## ۴. صف و زمان‌بندی

| صف پیشنهادی | نمونه وظیفه | سیاست |
|---|---|---|
| critical-finance | reconcile payment، settle/refund intent، SMS charge | idempotent، retry فقط اگر safe، وضعیت exception و audit؛ بدون تکرار انتقال واقعی |
| competition | deadline، advance stage، ranking intent | aggregate version، lock و ترتیب منطقی؛ backlog هشدار |
| notifications | in-app/email/SMS/push/broadcast | outbox، dedup، provider rate limit و consent؛ failure per-recipient |
| media | بررسی فایل، thumbnail، پردازش رسانه | timeout و محدودیت حجم/CPU؛ quarantine فایل نامعتبر |
| default | projection، cache invalidation و کار غیرحیاتی | retry محدود، dead-letter/failed-job review |

تعداد worker، timeout/backoff/tries و priority پس از حجم/latency؛ timeout job کمتر از retry_after در تنظیمات سازگار؛ graceful termination و lease expiry. Horizon فقط Redis queue؛ در صورت fallback DB queue worker مستقل لازم است یا fallback صریحاً غیرمجاز. پیام پرداخت verify‌شده در DB پایدار؛ job queue تنها حامل کار است. retry/replay مالی بعد از بررسی receipt و idempotency.

| زمان‌بندی منطقی | هدف | قید |
|---|---|---|
| deadline scan | بررسی زمان/نتیجه بر اساس due_at و rules | cadence با SLA؛ batch، lock و آزمون missed run |
| reconciliation | تطبیق پرداخت/hold/refund/withdrawal در جریان | evidence و alert؛ نه تغییر خام مانده |
| outbox sweep | انتشار رخداد پایدار و بازیابی lease | dedup و queue lag |
| inactive notification | گروه هدف و opt-out مصوب | منع ارسال بی‌هدف؛ consent و هزینه |
| sitemap / aggregates | به‌روزرسانی صفحات عمومی و آمار | cadence مبتنی بر freshness؛ نه هر دقیقه پیش‌فرض |
| cleanup | فایل موقت/توکن منقضی/retention | مجوز و audit؛ عدم حذف تاریخچه مالی |

مهاجرت schema هرگز job دوره‌ای عمومی نیست. هر وظیفه schedule شامل مالک، due_at، timeout، lock، overlap، error alert و runbook؛ اجرای جدا برای deployment و import. عدم موفقیت scheduler موجب رد/پذیرش نادرست نتیجه نشود؛ بررسی deadline در application action هم لازم است.

## ۵. مراحل deploy و rollback

1. ثبت release SHA/version، سازگاری PHP/dependencies/schema، preflight و وضعیت health، backup و rehearsal برای تغییر حساس.
2. artifact ثابت شامل vendor مناسب و build assets؛ config runtime خارج artifact؛ deploy release directory یا container image با digest؛ migration فقط مرحله کنترل‌شده و یک اجرا.
3. برای schema: expand (افزودن سازگار)، transition/backfill idempotent و validated، سپس contract پس از گذشت پنجره rollback و تأیید. تغییر غیرسازگار نیازمند maintenance/cutover مستقل. صرف rollback کد، schema را برنمی‌گرداند.
4. فعال‌سازی release، cache config/route/view در صورت سازگاری، reload PHP و graceful restart worker/Horizon/Reverb؛ queue schema/payload version سازگار با نسخه در حال اجرا؛ Scheduler بدون دو نویسنده.
5. health/readiness و smoke: login sandbox کنترل‌شده، صفحه عمومی، query DB، queue/outbox، websocket، storage، provider health بدون پرداخت واقعی؛ metrics و خطا بعد از انتشار.
6. در failure توقف rollout و تعیین نوع: code-only با schema سازگار → بازگشت artifact قبلی؛ DB/cutover یا داده جدید → runbook MIGRATION-PLAN G0…G7 و تطبیق delta، تصمیم go/no-go و مالک مجاز؛ destructive rollback خودکار ممنوع.

## ۶. پایش و پشتیبان‌گیری

| سیگنال | معیار نمونه (هدف عددی باز) |
|---|---|
| وب/API | p50/p95/p99 latency، نرخ error، RPS، health |
| Livewire/UI | LCP/INP/CLS، bundle/media size، خطای JS و شبکه |
| MySQL | slow queries، connection، lock waits/deadlocks، disk، backup age |
| Redis/Queue | queue lag/failed jobs/retry، memory/eviction، outbox age |
| Scheduler | last successful run، missed deadline/overlap |
| Finance | unreconciled count/value، callback duplicates، pending expiry، balance mismatch |
| Competition | capacity rejection/oversell invariant، deadline lag، invalid state transitions |
| Reverb | connections، delivery lag، reconnect، denied channels |
| Providers | timeout/error، latency، SMS cost/partial failure، payment verification |
| Storage | capacity، file checksum mismatch، orphan counts و access failures |

logs JSON ساختاریافته با correlation/actor/outcome؛ audit از log عمومی جدا و RBAC؛ عدم OTP/token/password/full bank/secret. alert مالک و runbook، retention مصوب. backup DB + فایل + metadata/config لازم (secrets در سامانه امن جدا)، رمزنگاری، off-host نسخه‌دار؛ restore در محیط ایزوله و checksum. RPO/RTO، SLA و حجم واقعی DEC-042/043، اعداد ساختگی نیستند.

## ۷. معیار خروج عملیاتی

پذیرش NFR-008…018/019/021/022/025/026 و SEC مربوط در محیط مجاز؛ اندازه‌گیری و هدف توافقی، CI gates، test evidence، rollback rehearsal، approval و مالک on-call تعیین‌شده. هیچ تست، workflow، migration یا استقرار در 12.04 اجرا نشده؛ این سند runbook پیشنهادی است نه deployment فعلی.
