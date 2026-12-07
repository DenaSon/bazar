# معماری پیشنهادی بازنویسی آتوریت (ARCHITECTURE)

| مشخصه | مقدار |
|---|---|
| شناسه | AT-RW-ARCH-012 |
| نسخه | 0.1.0 |
| تاریخ | 2026-12-04 |
| مرحله | 12.04 |
| وضعیت | طرح پیشنهادی؛ اولویت پشته با درخواست کاربر مشخص، تصویب نهایی محصول و زیرساخت باز |
| شاخه | docs/rewrite-analysis |
| کد مرجع AS-IS | [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) |
| اسناد مبنا | [SRS.md](SRS.md)، [TRACEABILITY.md](TRACEABILITY.md)، [DECISIONS.md](DECISIONS.md)، [SYSTEM-MAP.md](SYSTEM-MAP.md)، [NON-FUNCTIONAL-REQUIREMENTS.md](NON-FUNCTIONAL-REQUIREMENTS.md) |

## ۱. هدف و قیود

نسخه جدید باید قابلیت‌های مصوب آتوریت را با معماری مستقل، نگهداری ساده، صحت مالی و رقابتی و قابلیت رشد پیاده کند؛ نه بازتولید Laravel 8، Mix، jQuery و الگوهای قدیمی. شواهد AS-IS در اسناد مراحل 01–11 حفظ شده‌اند. طراحی مقصد در این سند TO-BE پیشنهادی است.

اولویت صریح کاربر در 12.04: Laravel 13.*، Livewire، Tailwind CSS، Blade kits، daisyUI، MySQL و CI/CD و استقرار. این اولویت مبنای انتخاب است؛ نسخه‌های دقیق، ابزارهای مکمل، محل میزبانی و قراردادهای تجاری هنوز مصوب نیستند. «Blade kits» در این طرح به معنای مجموعه کامپوننت‌های قابل استفاده مجدد Blade با daisyUI و قالب‌های داخلی تفسیر شده است؛ اگر منظور بسته تجاری خاصی باشد در زمان تصویب stack بررسی می‌شود.

هدف طراحی: پوشش سطح معماری 25 ماژول، 188 رکورد FR (135 پایه + 53 توسعه/تعریف)، 26 NFR و 47 کارت TR؛ پوشش به معنی تعهد پیاده‌سازی همه در MVP یا اثبات عملکرد نیست. FR-231 و FR-253 تا تعریف DEC-022 مسدودند. دامنه MVP در 12.05 پیشنهاد می‌شود. هیچ نصب، کدنویسی، تغییر تنظیمات، آزمون، استقرار یا مهاجرت انجام نشده است.

## ۲. تصمیم معماری کلان

### ۲.۱ گزینه‌ها

| معیار | یکپارچه سنتی | یکپارچه ماژولار (Modular Monolith) | سرویس‌های مستقل (Microservices) |
|---|---|---|---|
| هزینه شروع و عملیات | کم | کم تا متوسط | زیاد |
| جداسازی دامنه و آزمون | وابستگی بالا در صورت نبود قواعد | مرز صریح و آزمون مستقل | مرز شبکه‌ای مستقل، قرارداد پیچیده‌تر |
| تراکنش رقابت/مالی | ساده ولی خطر منطق پراکنده | تراکنش DB مشترک با مالکیت داده مشخص | هماهنگی توزیع‌شده، saga و تطبیق بیشتر |
| استقرار | یک واحد | یک کد و چند فرایند تخصصی | چند واحد مستقل |
| مقیاس‌پذیری | غالباً همه برنامه | web/worker/realtime جدا؛ استخراج در آینده | مقیاس مستقل هر سرویس |
| تناسب با اولویت تیم | بالا ولی ریسک تکرار بدهی | بالا | نیاز به توان عملیاتی اثبات‌نشده |

**انتخاب پیشنهادی ADR-001:** Modular Monolith روی Laravel 13، یک مخزن کد محصول، یک پایگاه داده منطقی تراکنشی، مرز مالکیت ماژول و چند فرایند قابل استقرار مستقل از نظر ظرفیت (وب، worker، scheduler، websocket). «فرایند مستقل» به معنی microservice یا DB مستقل نیست. این انتخاب برای هماهنگی ظرفیت/بلیت/نتیجه/رتبه/وجوه و هزینه عملیات مناسب است. عدد ظرفیت یا هزینه فرض نمی‌شود.

مرز دامنه‌ها با API داخلی و قرارداد داده مشخص؛ از ارتباط مستقیم UI با Eloquent برای تغییر قواعد حساس، دسترسی مستقیم بین ماژول‌ها به جدول مالک دیگر، event chain غیرشفاف و Shared Kernel حجیم پرهیز شود. اگر بار یا مالکیت تیمی مستقل و هزینه واقعی coupling اثبات شد، سرویس رسانه، ارتباط بلادرنگ یا پردازش اعلان نامزد جداسازی هستند؛ مالی/رقابت بدون تحلیل تراکنش و reconciliation استخراج نشوند.

### ۲.۲ نمودار زمینه و اجرای منطقی

```mermaid
flowchart TB
  U[مهمان و بازیکن و برگزارکننده] --> P[HTTPS / Reverse proxy]
  A[مدیر سایت و اپراتور] --> P
  C[کلاینت API مصوب] --> P
  P --> W[Laravel 13 Web + Livewire + API]
  W --> D[Application use cases / Domain modules]
  D --> M[(MySQL InnoDB)]
  D --> R[(Redis cache / session / queue)]
  D --> F[File storage public / private]
  R --> H[Queue workers / Horizon]
  S[Scheduler واحد یا دارای قفل] --> H
  H --> M
  H --> F
  H --> X[Provider adapters: payment SMS mail]
  X --> P
  H --> B[Reverb / Broadcast]
  P --> B
  B --> U
  B --> A
  W --> O[Logs metrics alerts]
  H --> O
  B --> O
  M --> BK[Encrypted backup / restore]
  F --> BK
```

مسیر provider callback از ingress محافظت‌شده به use case تأیید پرداخت، نه به UI؛ وب‌سوکت فقط اعلان وضعیت مجاز است و منبع حقیقت نیست. Redis منبع حقیقت مانده یا نتیجه نیست. backup جدا از محیط عملیاتی و با آزمون restore. نمودار topology منطقی است؛ تعداد سرور، منطقه و SLA تعیین نشده‌اند.

## ۳. پشته فناوری پیشنهادی

| لایه | انتخاب | وضعیت/دلیل |
|---|---|---|
| Backend | Laravel 13.x | اولویت کاربر؛ چارچوب اصلی، Service Container، validation، policy، queue، scheduler |
| PHP | PHP 8.4.x پیشنهادی؛ 8.5.x گزینه بررسی | Laravel 13 حداقل 8.3 و دامنه رسمی 8.3–8.5؛ انتخاب دقیق پس از سازگاری host/extension/dependency |
| UI server-rendered | Blade + Livewire 4.x | اولویت کاربر؛ رندر عمومی SEO-friendly و پنل واکنشی؛ سازگاری اعلام‌شده Livewire با Laravel 13 |
| UI toolkit | Tailwind CSS 4.x + daisyUI 5.x + Blade component kit داخلی | اولویت کاربر؛ یک زبان بصری مشترک، RTL، theme و اجزای قابل آزمون؛ daisyUI 5 با Tailwind 4 سازگار |
| تعامل محلی | Alpine.js همراه Livewire؛ JavaScript/TypeScript محدود حسب نیاز | مودال، drag، media player، bracket rendering، Echo؛ بدون بارگذاری دوباره Alpine |
| Starter kit / auth | Laravel Livewire Starter Kit یا نصب تمیز Laravel + Fortify | kit رسمی از Flux UI استفاده می‌کند؛ برای daisyUI اجزای Flux جایگزین/جدا می‌شوند یا نصب تمیز؛ نیاز به بررسی مجوز و وابستگی |
| API | Laravel HTTP controllers، Form Request، API Resource/DTO، OpenAPI؛ Sanctum نامزد | نشست وب/Livewire جدا از API token؛ JWT قدیمی فقط در صورت نیاز مهاجرت/کلاینت مصوب؛ DEC-008 |
| OAuth / OTP | Socialite برای providerهای سازگار؛ Fortify + سرویس چالش OTP دامنه‌ای | انتخاب provider و سیاست 2FA در DEC-007/009/037 |
| DB | MySQL 8.4 LTS، InnoDB، utf8mb4، strict mode | اولویت MySQL؛ 8.4 LTS پیشنهاد نسخه؛ FK، unique، transaction و lock؛ schema واقعی/مقصد باز |
| Cache / session / queues | Redis با جداسازی منطقی cache/session/queue؛ Laravel Horizon | پیشنهاد مکمل؛ Horizon فقط صف Redis را مدیریت می‌کند؛ سیاست durability و eviction مستقل از cache |
| Realtime | Laravel Reverb + Laravel Echo | پیشنهاد مکمل سازگار با زیست‌بوم؛ private/presence channels، WSS و reconnect؛ سرویس سازگار مدیریت‌شده گزینه جایگزین |
| Asset build | Vite + Laravel Vite plugin + npm lockfile | جایگزین Mix؛ CSS/JS minify و فایل fingerprint؛ Node نسخه LTS سازگار پس از انتخاب Vite |
| Storage | Laravel Filesystem، private local یا S3-compatible، public media جدا | محل/سرویس پس از بررسی ظرفیت و دسترسی؛ private پیش‌فرض برای حساس |
| Tests | Pest یا PHPUnit (انتخاب یک مبنا)، Livewire tests، مرورگر E2E با Playwright نامزد | آزمون unit/domain، integration MySQL، API contract، UI، concurrency و migration |
| کیفیت | Laravel Pint، PHPStan/Larastan نامزد، dependency audit، secret scanning | سازگاری نسخه‌ها و مجوز ابزار CI بررسی شود |
| CI/CD | GitHub Actions + artifact immutable + staging + approval production | اولویت کاربر برای CI/CD؛ قابلیت محیط و required reviewer وابسته به plan مخزن؛ جایگزین approval عملیاتی مستند |
| Runtime | Linux + Nginx یا reverse proxy هم‌ارز + PHP-FPM؛ Docker Compose نامزد محیط توسعه/استقرار | پیشنهاد کم‌پیچیدگی؛ Octane/Kubernetes فقط پس از شاهد ظرفیت؛ انتخاب VPS/managed باز |
| Observability | log ساختاریافته، correlation ID، health checks، Horizon، ابزار metrics/alert و Laravel Pulse نامزد | SLO و ابزار نهایی پس از baseline؛ هیچ داده حساس در telemetry |

نسخه‌های patch با lockfile و artifact قفل شوند؛ وابستگی‌های Composer/npm، PHP extension، مرورگر، Redis و DB در محیط پاک و CI قبل از تصویب قطعی حل و آزموده شوند. سازگاری مستند اعلام‌شده مساوی نصب موفق این پروژه نیست. به‌روزرسانی patch و وصله امنیتی سیاست نسخه‌دار داشته باشد. هیچ پکیج ثالث صرفاً برای سبک معماری یا ACL الزامی نیست؛ Spatie permission/Mary UI و دیگر بسته‌ها در صورت ارزش و سازگاری بررسی می‌شوند، نه تصمیم ضمنی.

### ۳.۱ منابع عمومی فنی بررسی‌شده (2026-12-04)

- [Laravel 13 release notes](https://laravel.com/php/docs/releases): انتشار 2026-03-17، PHP 8.3–8.5، رفع امنیتی تا 2028-03-17.
- [Laravel starter kits](https://laravel.com/php/docs/13.x/starter-kits)، [Livewire 4 docs](https://livewire.laravel.com/docs/4.x/installation)، [Livewire package metadata](https://packagist.org/packages/livewire/livewire): kit رسمی از Fortify و برای Livewire از Flux UI استفاده می‌کند؛ metadata سازگاری Illuminate 13 را اعلام می‌کند.
- [daisyUI 5](https://daisyui.com/docs/v5/)، [Laravel installation](https://daisyui.com/docs/install/laravel/): هماهنگی daisyUI 5 و Tailwind 4.
- [MySQL 8.4 releases](https://dev.mysql.com/doc/refman/8.4/en/mysql-releases.html): شاخه LTS.
- [Vite](https://laravel.com/php/docs/13.x/vite)، [Fortify](https://laravel.com/php/docs/13.x/fortify)، [Sanctum](https://laravel.com/php/docs/13.x/sanctum).
- [Reverb](https://laravel.com/php/docs/13.x/reverb)، [Horizon](https://laravel.com/php/docs/13.x/horizon)، [Queues](https://laravel.com/php/docs/13.x/queues)، [Deployment](https://laravel.com/php/docs/13.x/deployment).
- [GitHub environments](https://docs.github.com/en/actions/concepts/workflows-and-actions/deployment-environments)، [Plan constraints](https://docs.github.com/en/actions/how-tos/deploy/configure-and-manage-deployments/manage-environments).
این منابع فقط انتخاب فناوری را پشتیبانی می‌کنند؛ منبع قابلیت‌های آتوریت اسناد داخلی است.

## ۴. دامنه‌های معماری و مالکیت

شناسه BC (Bounded Context) جدید و مستقل از MOD است. 25 MOD منطقی قبلی حفظ شده‌اند، به 13 حوزه مالکیت پیشنهادی نگاشت می‌شوند. حوزه با یک package یا microservice یکی نیست. مالکیت جدول مقصد منطقی است، نه نام/تعداد جدول مصوب.

| BC | دامنه | MODهای مالک اصلی | داده و وظیفه مرجع |
|---|---|---|---|
| BC-01 | Identity & Access | 002,003 | هویت، پروفایل، OTP/session، credential، محدودیت حساب، داده احراز و شناسه بازی؛ نقش سراسری با سیاست Admin |
| BC-02 | Discovery & Catalog | 001,007,008 | کاتالوگ بازی/پلتفرم و جغرافیا، query/read model کشف، پروفایل و رقابت مجاز؛ مالک نتیجه یا رقابت نیست |
| BC-03 | Competition | 009,010,011 | رقابت، انتشار، revision، ظرفیت، سهمیه، دعوت و تفویض؛ تیم/ایونت در توسعه مصوب |
| BC-04 | Match Engine | 012,013 | قرعه، مرحله، گروه، هفته، بازی، زمان و نتیجه، قوانین قالب |
| BC-05 | Ranking & Awards | 014 | رتبه، تاریخچه، جایگاه، مدال، entitlement جایزه؛ مالک پول نیست |
| BC-06 | Trust & Support | 015,019,020 | شکایت رقابتی، تیکت، گزارش محتوا/کاربر، رسیدگی و moderation؛ تغییر نتیجه/مسدودی از قرارداد مالک |
| BC-07 | Finance | 016,017 | حساب و ledger، hold، سفارش، پرداخت، callback، برداشت، درآمد و تسویه؛ تنها مالک تغییر مانده |
| BC-08 | Plans & Pricing | 018 | طرح، حق امکانات، قیمت، تخفیف و رزرو/مصرف؛ مالک اعتبار اشتراک، ثبت پول از Finance |
| BC-09 | Social | 004,005 | پست، دیوار، تعامل، follow/block، ذخیره و توسعه گروه/استوری |
| BC-10 | Messaging | 006 | گفتگو، اعضا، پیام، receipt و وضعیت آرشیو مصوب؛ فایل از Storage |
| BC-11 | Notifications | 021 | اعلان درون برنامه، مقصد و delivery state، ترجیحات دریافت، هماهنگی SMS/mail و Push؛ هزینه از Finance |
| BC-12 | Content & Media | 022 | CMS، دسته/تگ، FAQ، menu، asset metadata و انتشار؛ فایل عمومی/خصوصی از Platform |
| BC-13 | Administration & Platform | 023,024,025 | رابط مدیریت، تخصیص role/permission با قرارداد Identity، گزارش read model، adapterهای زیرساختی، storage، API ingress، audit/ops؛ مالک منطق کسب‌وکار تخصصی نیست |

BC-13 یک گروه معماری/زیرساخت است، در پیاده‌سازی به Admin، Reporting، Platform تقسیم منطقی می‌شود تا به god module تبدیل نشود. تنظیم حساب بانکی/مدرک با Identity و جریان برداشت با Finance؛ اعتبارسنجی حقوقی/بانکی provider در DEC-027/037 باز است. Trust درخواست مجاز تغییر را به Match Engine/Identity می‌فرستد، نه تغییر مستقیم داده آن‌ها.

### ۴.۱ نمودار وابستگی کاربردی

```mermaid
flowchart LR
  UI[Public / Dashboard / Admin / API] --> APP[Application use cases]
  APP --> ID[Identity]
  APP --> CAT[Discovery / Catalog]
  APP --> COMP[Competition]
  APP --> ENG[Match Engine]
  APP --> RANK[Ranking / Awards]
  APP --> FIN[Finance]
  APP --> PLAN[Plans / Pricing]
  APP --> TRUST[Trust / Support]
  APP --> SOC[Social]
  APP --> CHAT[Messaging]
  APP --> NOTIF[Notifications]
  APP --> CMS[Content]
  APP --> OPS[Admin / Platform]
  COMP -->|eligibility contract| ID
  COMP -->|entitlement contract| PLAN
  COMP -->|reserve or settle| FIN
  ENG -->|roster and policy| COMP
  ENG -->|finalized result| RANK
  RANK -->|award intent| FIN
  TRUST -->|authorized decision| APP
  FIN -->|provider result| APP
  APP -->|outbox after commit| NOTIF
  CHAT -->|member-authorized media| OPS
  CAT -->|authorized read projection| OPS
```

این شکل جریان قرارداد در use case است نه گراف import کلاس‌ها؛ APP هماهنگ‌کننده use case مشترک، نه سرویس سراسری همه‌کاره. اجرای معکوس رخدادها از طریق قراردادهای نسخه‌دار و بدون import حلقوی. هنگام هماهنگی تراکنشی بین ماژول‌ها، Application Orchestrator تنها نقطه هماهنگ‌کننده است؛ دامنه‌ها مستقیماً یکدیگر را فراخوانی بازگشتی نمی‌کنند.

## ۵. لایه‌بندی و ساختار مخزن هدف

پیشنهاد ساختار ساده ماژولار با Eloquent و الگوی Laravel، بدون الزام DDD کامل در CRUD. این tree صرفاً مستند طراحی است؛ هیچ فایل یا پوشه اجرایی ایجاد نمی‌شود.

```text
app/
  Modules/
    Identity/
    Catalog/
    Competition/
    MatchEngine/
    Ranking/
    TrustSupport/
    Finance/
    Plans/
    Social/
    Messaging/
    Notifications/
    Content/
    Administration/
    Reporting/
    Platform/
      [per module as needed]
      Domain/          # rules, value objects, state transitions
      Application/     # actions/use cases, queries, DTO, ports
      Infrastructure/  # Eloquent, repositories if useful, adapters
      Presentation/    # HTTP controllers, Livewire, resources, policies
  Shared/              # minimal: IDs, Money, Clock, event contracts
  Providers/
  Console/
bootstrap/
config/
database/
  migrations/
  factories/
  seeders/
resources/
  views/
    layouts/
    components/ui/
    pages/public/
    pages/dashboard/
    pages/admin/
  css/
  js/
routes/
  web.php
  api.php
  channels.php
  console.php
tests/
  Unit/
  Feature/
  Integration/
  Browser/
  Architecture/
docs/
  rewrite/
.github/
  workflows/
```

مسیر فیزیکی Livewire components، namespacing و autoload با convention نسخه 4 سازگار شود؛ registered namespace/paths یا ساختار پیش‌فرض در آزمایش سازگاری انتخاب شود. هر ماژول می‌تواند فقط Action/Model/Policy لازم را داشته باشد؛ repository interface برای داده ساده اجباری نیست. قانون dependency: Presentation → Application → Domain؛ Infrastructure قرارداد application/domain را پیاده می‌کند. Eloquent برای persistence و query استفاده شود؛ قواعد حساس و state transition در Action/Domain نه accessor/Blade/Observer پنهان. عملیات غیرحساس CRUD نیز validation و policy دارد. لاگ و queue dispatch قابل مشاهده، نه side-effect implicit.

### ۵.۱ الگوی Use Case

1. ورودی از Controller/Livewire/Job/CLI با ActorContext و DTO معتبر؛ route/model binding معادل مجوز نیست.
2. Policy و قیدهای دامنه (مالک، role، state، entitlement، حریم خصوصی).
3. Transaction در Application Action، lock/unique برای invariant؛ external network بیرون lock.
4. نوشتن داده مالک ماژول و رکورد audit/receipt و outbox در همان تراکنش لازم.
5. پاسخ DTO/Resource یا redirect؛ outbox worker پس از commit پردازش می‌کند؛ پردازش حداقل یک‌بار با idempotency.
6. خطای دامنه به وضعیت روشن و بدون افشای جزئیات؛ خطای provider قابل پیگیری و reconciliation؛ هیچ success کاذب.

## ۶. معماری رابط کاربری

### ۶.۱ سه سطح رابط

| سطح | الگو | مثال |
|---|---|---|
| عمومی | Blade SSR و meta/OG/canonical، caching کنترل‌شده؛ Livewire برای فیلتر و تعامل | خانه، بازی، مسابقات، جزئیات، رتبه، بلاگ، صفحه عمومی |
| پنل کاربر | Livewire components با فرم و pagination؛ اجزای کوچک برای actionهای واکنشی | حساب، خوراک، چت، wallet، رقابت من، مدیریت براکت، بازی‌ها |
| پنل مدیریت | Blade layout مستقل + Livewire tables/forms، policy per action و audit | صف بررسی، کاربران، برداشت، مدارک، گزارش، تیکت، CMS |

Blade kits: button، input، select، modal، dropdown، toast، alert، card، badge، tabs، table، pagination، empty/loading/error، avatar، upload، navigation؛ طراحی tokenمحور رنگ/فاصله/typography و theme روشن/تیره. daisyUI کلاس‌های پایه، Blade API اجزا و رفتار دسترس‌پذیری؛ Livewire state فقط آنچه لازم است. JS محدود برای drag/drop، bracket zoom/pan، lazy media، chat scroll و Echo. لاجیک نتایج و پرداخت در client محاسبه/نهایی نشود. فایل‌های JS/CSS پس از Vite قابل مشاهده در مرورگرند؛ build/minify معادل مخفی‌سازی یا امنیت نیست؛ اسرار و قواعد حساس server-side بمانند.

### ۶.۲ کارایی، RTL و دسترس‌پذیری

- صفحه عمومی با HTML قابل crawl؛ canonical/redirect برای URLهای ارزشمند بعد از DEC-014؛ iframe سیاست مجوز مستقل و محدودیت frame origins.
- فهرست طولانی با cursor pagination در صورت مناسب، eager loading، projections و cache tag/version؛ UI از دریافت کل تاریخچه/براکت بزرگ و polling تهاجمی اجتناب کند.
- تغییر bra​​cket از event مجاز به refetch/delta با revision؛ widget محلی برای رسم و مقیاس، Livewire برای عمل مجاز سرور. پیام‌ها pagination، unread و scroll حفظ شوند؛ پیام دریافت‌شده فقط برای عضو.
- RTL فارسی، تاریخ شمسی در نمایش و ورودی با تبدیل کنترل‌شده، ذخیره زمان UTC، zone تجاری/مهلت مصوب، مبلغ با واحد مشخص. keyboard/focus، contrast و responsive در معیار پذیرش.
- Livewire action و property قابل دست‌کاری فرض شوند؛ validate و authorize در هر درخواست و load object با مالکیت، locked property تنها کمک دفاعی. بارگذاری موقت فایل محدود و private؛ validate MIME/size، سیاست اسکن و پاکسازی.
- assets تولیدی و theme واحد؛ Flux/Mary یا بسته‌های دیگر فقط در صورت تأیید عدم تداخل CSS و سازگاری. نیازهای بصری ترلو با تصاویر واقعی و acceptance design تکمیل شوند.

## ۷. معماری امنیت و هویت

مرجع [ACCESS-CONTROL.md](ACCESS-CONTROL.md)، [SECURITY-FINDINGS.md](SECURITY-FINDINGS.md)، DEC-005…012/027/034/041؛ NFR-001…005/016/023. برنامه جدید نباید نقص های قدیمی را منتقل کند.

- Auth: Fortify برای هسته session/password/reset/verify؛ OTP اختصاصی با چالش purpose-bound، identifier، expiry، attempts، hash، consume-once، rate limit توزیع‌شده؛ عدم گذرواژه پیش‌فرض مشترک. OAuth provider پس از احراز ownership و policy linking؛ 2FA و مدیریت دستگاه تابع DEC-009.
- Web/Livewire: session امن و rotation بعد از ورود، CSRF برای state change، HttpOnly/Secure/SameSite مناسب جریان، revoke و audit. API: Sanctum token نامزد برای کلاینت مصوب؛ scope و expiry/revoke، Resource allow-list؛ قرارداد JWT legacy در صورت نیاز DEC-008. هیچ User خام serialize نشود.
- RBAC برای نقش سراسری + Policies بر اساس resource ownership، دعوت پذیرفته‌شده، مجوز جزئی مدیر مسابقه و state؛ deny-by-default، کنترل block/ban در همه ورودی‌ها و job مرتبط. Pro entitlement مجوز admin نیست.
- مرز عملیات: HTTP عمومی فقط routeهای محصول؛ ابزار تست، artisan و migration از فرآیند عملیات مجاز؛ اصل کمترین اختیار، secrets خارج مخزن/لاگ، rotation با مالک مجاز؛ محیط production debug=false.
- فایل حساس: private storage، authorization قبل از download یا URL کوتاه‌عمر، مسیر canonical و نام تصادفی؛ هیچ مدرک هویتی از disk عمومی. محدودیت MIME/size، اسکن حسب policy، پاکسازی فایل یتیم بعد از retention.
- ورودی: allow-list، escape/sanitize محتوای کاربر، rate limits، validate redirect/CSRF/origin؛ callback با امضا/verify مستقل، داده حداقلی و بدون اثر تکراری.
- audit: actor واقعی (کاربر، سیستم یا provider)، subject، action، timestamp، correlation و outcome؛ فیلد حساس ماسک؛ مجوز و retention طبق DEC-041.
- معیار انتشار: 12 SEC شناسایی‌شده با تست منفی مرتبط NFR، از جمله سه P0؛ عدم ادعای رفع سیستم فعلی؛ عدم انتشار نسخه جدید با نقص مسدودکننده تأییدشده.

## ۸. موتور رقابت و رتبه

مرجع [WORKFLOWS.md](WORKFLOWS.md)، SRS FR-040…080، DEC-015…023. موتور دامنه‌ای با Strategy مستقل از UI و پرداخت؛ الگوریتم تا تأیید قواعد محصول قابل تعویض است.

| جزء | مسئولیت |
|---|---|
| Competition lifecycle | چرخه رقابت و چرخه انتشار/approval جدا، revision مجاز، state machine صریح |
| Enrollment | ظرفیت، participant/entry مستقل از user، eligibility مشترک دعوت/خرید، سهمیه و withdrawal |
| Format contract | validate configuration، seed، generate initial structure، calculate standings، advance stage، determine placement |
| Single elimination | bracket، Bye، پیشروی، رده سوم طبق قواعد مصوب |
| Group stage | گروه‌بندی، round-robin، امتیاز/tie-break مصوب، qualifier به حذفی |
| League | هفته/بازی، رفت و برگشت و تعداد زوج/فرد مطابق DEC-019 |
| Extensions | double elimination، FFA، Champions League، two-leg knockout، تیم/ایونت؛ strategy مستقل؛ TR-029 مبهم و بدون implementation contract |
| Match lifecycle | زمان، proposal/result، پاسخ حریف، تصمیم مدیر، deadline و اعتراض با transition و actor |
| Ranking & awards | فرمول نسخه‌دار مصوب، ledger/history تغییر رتبه، جایگاه و مدال؛ entitlement پرداخت از Finance |

### ۸.۱ اصول invariant

- قید ظرفیت در DB/transaction و lock روی aggregate رقابت یا counter معتبر؛ pending reservation موقت با expiry مصوب در صورت پرداخت درگاه. پرداخت دیررس پس از انقضا یا ظرفیت پر وارد reconciliation/refund طبق DEC-025/026 شود؛ هیچ oversell.
- هر draw به draw_version، rules_version و seed (در صورت تصادفی) قابل بازسازی؛ جفت و مرحله یکتا؛ بازقرعه پس از شروع فقط با سیاست مصوب و تاریخچه. Bye حریف واقعی نیست و نباید رتبه/جایزه مضاعف ایجاد کند.
- نتیجه نهایی versioned؛ transition compare-and-set یا lock؛ proposal، deadline و Complaint همزمان نهایی‌سازی را دور نزنند. رتبه و جایزه فقط از finalization معتبر؛ idempotency key نتیجه/نسخه و ledger correction برای اصلاح مجاز، نه حذف تاریخچه.
- محاسبات گروه/لیگ و tie-break تابع ruleset مصوب؛ پیش‌فرض عددی فعلی (3/1 و رفتار لیگ زوج) شاهد AS-IS است نه انتخاب خودکار. TR-039 چهار سناریو با deadline و نقش مصوب؛ TR-045 جهت 3–0 و scope بن باز.
- end رقابت به اتمام بازی‌های لازم، نبود مانع حل‌نشده و settlement intent وابسته؛ وضعیت مالی و چرخه رقابت مستقل اما هماهنگ. خواندن نتیجه یا status هیچ write نکند.

## ۹. معماری مالی

مرجع [FINANCIAL-FLOWS.md](FINANCIAL-FLOWS.md)، DEC-024…030، NFR-006/016/018. مالی حساس‌ترین مرز consistency است؛ یک منبع نوشتن برای تغییر پول. ledger دوبل پیشنهادی، نه تعیین سیاست مالی قطعی.

### ۹.۱ موجودیت و مسئولیت منطقی

| جزء | مسئولیت |
|---|---|
| Account & balance projection | حساب کیف اصلی، هدیه، وجوه قابل استفاده/مسدود؛ مانده projection قابل تطبیق با ledger |
| Journal + postings | دفتر تغییرات append-only، entry متوازن در واحد مصوب؛ posting به account مشخص؛ correction/reversal با پیوند |
| Hold | reservation ورودی/جایزه/وثیقه/برداشت با lifecycle و owner/amount/version؛ release یا capture دقیق یک‌بار |
| Order + order line | نوع محصول، snapshot قیمت/تعرفه/تخفیف و سهم منابع، وضعیت مستقل از payment attempt |
| Payment attempt + provider receipt | شناسه درخواست، شناسه verify یکتا در محدوده provider، amount/currency، status و failure reason؛ callback replay-safe |
| Refund / withdrawal / settlement | دستور بازپرداخت و پرداخت بیرونی، وضعیت و evidence انتقال، reconciliation؛ snapshot حساب بانکی محدود |
| Pricing / entitlement | Plans & Pricing مالک حق/قیمت، Finance مالک اثر مالی؛ رزرو و consume تخفیف با نتیجه سفارش هماهنگ |
| Reconciliation / audit | تطبیق ledger، مانده، hold، سفارش و provider؛ گزارش تاریخی و ثبت actor مستقل از owner |

پیشنهاد واحد پول: integer minor unit با precision صریح در قرارداد Money یا DECIMAL ثابت اگر سیاست نیاز دارد؛ ریال/تومان و سقف/دقت در DEC-024 با مالی مشخص شود. از float/string برای مبلغ قطعی پرهیز؛ تبدیل نمایش فقط لایه UI؛ در مهاجرت هر منبع واحد جداگانه بررسی شود. ledger متوازن به معنای صفر کردن اختلاف تاریخی نیست؛ opening entry با مرجع منبع و تایید مالی. کیف هدیه/عادی و قابل برداشت بودن جدا؛ سیاست بازگشت هدیه و کارمزد مصوب. مبلغ موجودی از client یا callback غیرتأییدشده پذیرفته نشود.

### ۹.۲ گردش پرداخت و نهایی‌سازی

```mermaid
sequenceDiagram
  participant U as User
  participant A as Application
  participant F as Finance
  participant C as Competition
  participant P as Provider
  U->>A: Request ticket or product
  A->>C: Validate and reserve capacity (if needed)
  A->>F: Create order and reserve wallet share
  F-->>A: Pending order with immutable price
  A->>P: Create gateway attempt (outside DB lock)
  P-->>U: Payment UI
  P->>A: Callback (untrusted until verify)
  A->>P: Verify authenticity and amount
  A->>F: Finalize verified attempt, idempotency check
  Note over F,C: Local transaction via orchestrator: finalize money and product or mark exception
  F->>C: Fulfill valid reservation once
  F-->>A: Confirmed or reconciliation required
  A-->>U: Actual status
```

نمودار نمای مفهومی یک پرداخت درگاه/ترکیبی است؛ پرداخت کامل کیف بدون gateway با تراکنش داخلی. تراکنش شبکه‌ای اتمیک با DB ممکن نیست؛ provider verify قبل از commit محلی و receipt/reconciliation برای crash بین دو مرحله. اگر fulfilment ناممکن، paid-but-unfulfilled/exception state و compensating refund طبق قرارداد؛ تأیید پرداخت به معنی تأیید محصول نیست. سفارش شارژ کیف، بلیت و Pro use case جدا، state transition صریح. قفل کوتاه و ترتیب lock ثابت؛ retry deadlock محدود؛ idempotency key scoped و payload fingerprint؛ job retry باعث credit/debit اضافه نشود.

### ۹.۳ مسیرهای حساس دیگر

- ایجاد رقابت: quote تعرفه و prize/cancellation hold، ذخیره order/hold/competition state در هماهنگی؛ پیش‌نویس نباید منتشر شود؛ approval مستقل.
- خرید بلیت: eligibility و reservation؛ تأیید معتبر به participant یکتا و hold ورودی تبدیل شود؛ آزادسازی در پایان/لغو بر اساس rule.
- پایان رقابت: award intent یکتا با result_version، capture/transfer هر سهم و release residual طبق قرارداد؛ تاریخچه reconcile.
- لغو/انصراف: جدول سیاست بر اساس وضعیت و نوع رقابت، منبع پول و جریمه؛ عملیات reversal/refund idempotent؛ اگر provider async، status pending تا evidence.
- برداشت: hold اولیه، بازبینی مجاز، ثبت انتقال واقعی یا تسویه دستی با evidence مصوب؛ لغو/رد release یک‌باره، پس از تسویه لغو خام ممنوع.
- هدیه: debit/credit متوازن و OTP/limits؛ سقف‌ها برای همه روش‌های مشمول واحد؛ gift source و destination مستقل.
- SMS: برآورد/رزرو هزینه و نتیجه تحویل طبق قرارداد provider؛ عدم ارسال fallback ثابت، ثبت هزینه و release/refund برای شکست طبق DEC-035.
- طرح/تخفیف: price snapshot، reservation/expiry، مصرف فقط در وضعیت مصوب؛ UI lock همراه policy سمت سرور.

## ۱۰. داده، قرارداد و یکپارچگی

طرح منطقی [architecture/DATA-CONTRACTS.md](architecture/DATA-CONTRACTS.md) و [MIGRATION-PLAN.md](MIGRATION-PLAN.md). DB اصلی MySQL؛ queryهای projection ممکن است با join کنترل‌شده/DB read model داده حوزه‌های دیگر را بخوانند، ولی write فقط از مالک. FK/unique/constraints، type سازگار، UTC و utf8mb4؛ index از query واقعی و EXPLAIN؛ cache invalidation پس از commit. هیچ schema فیزیکی یا mapping ستون نهایی در این مرحله تصویب نمی‌شود.

API versioned پیشنهادی /api/v1؛ HTTP semantics، pagination، validation errors، DTO allow-list، client capabilities و scopes؛ OpenAPI از کاتالوگ عملیات مصوب. TR-011/012 به معنی نیاز API تمام امکانات مصوب است، نه الزام exposure هر ابزار داخلی. ثبت 327 اعلان route قبلی فقط مخرج static؛ GAP-009/010 و DEC-002 همچنان باز. Web و API و job از Application مشترک استفاده کنند. provider ports (PaymentGateway, SmsGateway, MailTransport, SocialIdentity, FileStore, Broadcast) با adapters و contract test؛ درگاه‌ها/هویت اجتماعی فعال از DEC-037، بدون تعهد به همه driverها.

## ۱۱. زیرساخت، CI/CD و عملیات

طرح تفصیلی [architecture/DELIVERY-OPERATIONS.md](architecture/DELIVERY-OPERATIONS.md). محیط local/testing/staging/production مستقل از نظر DB، queue، keys و provider. CI روی PR کد آینده، Composer/npm lock، آزمون unit/integration و UI، تحلیل ایستا، scan و build Vite؛ artifact ثابت به staging سپس production با approval. شاخه docs/rewrite-analysis صرفاً مستندات و خارج از deploy است. هیچ workflow واقعی ساخته/فعال نشده.

Web processes stateless تا حد امکان با session/cache مشترک؛ workerهای جدا برای critical-finance، competition، notifications، media و default با اولویت و محدودیت؛ Scheduler با قفل مشترک و single execution logical؛ Reverb مستقل از HTTP با WSS و authorization. Redis داده cache و صف حیاتی را از نظر eviction/durability جدا کند؛ MySQL و فایل backup/restore. استقرار نسخه سازگار با migration expand/contract و reload worker/reverb. rollback برنامه با DB سازگار؛ بعد از cutover/نوشتن جدید، بازگشت نیازمند تطبیق دلتا و مجوز.

## ۱۲. پیوند به الزامات و تصمیم‌ها

[architecture/REQUIREMENT-MAP.md](architecture/REQUIREMENT-MAP.md) نگاشت 25 MOD و 188 FR و 26 NFR به BC و ADR پیشنهادی، و 47 TR و 46 DEC را ثبت می‌کند. [architecture/ADR.md](architecture/ADR.md) دلیل، گزینه ردشده/تعویق‌خورده، پیامد، شرط بازنگری و وضعیت هر تصمیم معماری را دارد. تمام DECهای قبلی و Q/RISK/GAP باز می‌مانند. ADR مستقل از DEC محصول است و هیچ تصمیم فنی را به جای کارفرما قطعی نمی‌کند.

## ۱۳. معیار خروج 12.04 و ملاحظات

- طرح معماری، مرز مالکیت، پشته اولویت‌دار، ADR، قرارداد حساس، CI/CD و عملیات با SRS/DEC سازگار و قابل ردیابی باشند.
- پیش از پیاده‌سازی: حل dependency واقعی، محیط آزمایشی مجاز، schema و آمار پالایش‌شده، قرارداد کلاینت/provider، سیاست مالی و رقابت، SLA/RPO/RTO، مرورگر و مجوز بسته‌ها، تأیید دامنه و معیار پذیرش.
- قبل از انتشار: تست امنیت/مالکیت، concurrency ظرفیت و پرداخت، ledger reconciliation، رندر و کارایی، backup/restore و rollback تمرین‌شده. هیچ تست فعلاً اجرا نشده؛ عدد کارایی یا ظرفیت فرض نشده است.
- جهت اصلی Laravel/Livewire/Tailwind/daisyUI/Blade/MySQL از درخواست کاربر آمده؛ PHP 8.4، Livewire 4، Tailwind 4، daisyUI 5، MySQL 8.4، Redis/Horizon/Reverb، Fortify/Sanctum، GitHub Actions، PHP-FPM و مرزبندی BC پیشنهاد تحلیلگر هستند. تصمیم نهایی به شواهد و تصویب وابسته است.
- گام بعد **12.05 — ROADMAP.md**: پیشنهاد برش MVP و تکمیلی بر اساس سفرها، وابستگی، تصمیم‌های باز و امکان مهاجرت، بدون وعده زمان/قیمت.

| نسخه | تاریخ | تغییر |
|---|---|---|
| 0.1.0 | 2026-12-04 | معماری پیشنهادی با اولویت فناوری کاربر؛ تصویب نهایی و اجرا باز |
