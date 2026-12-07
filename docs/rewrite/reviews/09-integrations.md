# گزارش مرحله 09 — تحلیل سرویس‌ها و ارتباطات

شناسه: AT-RW-REV-09 | نسخه: 0.1.0 | تاریخ: 2026-12-04
راهنما: [ANALYSIS-GUIDE.md](../ANALYSIS-GUIDE.md)
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)
شاخه مستندات: docs/rewrite-analysis
وضعیت: تحلیل ایستای مسیرهای اصلی ثبت شد؛ تأیید عملیاتی و تکمیل پوشش قراردادهای منتخب باز است.

## ۱. هدف و محدوده

استخراج مرزهای ارتباطی آتوریت، API، providerهای خارجی، اعلان‌ها، SMS/Email، بلادرنگ، رویداد/شنونده/Observer، job/queue/scheduler، ذخیره فایل و رفتار شکست. تمرکز روی وضع موجود است؛ انتخاب معماری جدید، اصلاح امنیت، تعویض سرویس، اجرای migration و تغییر رفتار خارج از محدوده است.

## ۲. خروجی‌های مرحله

| مستند | محتوا |
|---|---|
| [INTEGRATIONS.md](../INTEGRATIONS.md) | API، پرداخت، پیامک/ایمیل، ورود اجتماعی، پیکربندی و وابستگی‌ها |
| [EVENTS-QUEUES-SCHEDULES.md](../EVENTS-QUEUES-SCHEDULES.md) | ثبت رویدادها، اعلان‌ها، Observer، broadcast، queue و scheduler |
| [FILE-STORAGE.md](../FILE-STORAGE.md) | diskها، آپلود، پیوست، مالکیت و انتقال رسانه |
| [SOURCE-INVENTORY.md](../SOURCE-INVENTORY.md) | پوشش منابع و مرزهای تحلیل |
| [OPEN-QUESTIONS.md](../OPEN-QUESTIONS.md) | پرسش‌ها، ریسک‌ها و پیگیری مرحله 09 |

سه مستند اصلی پیش از ثبت این گزارش در شاخه مشاهده شدند؛ بازبینی مستقل آن‌ها بر اساس کد مرجع و تکمیل گزارش انجام شد. محتوا و تاریخچه موجود حفظ شده‌اند.

## ۳. یافته‌های کلیدی و شواهد

| شناسه محلی | یافته | شاهد کد مرجع |
|---|---|---|
| INT-F01 | API مستقل و API نشست وب دو گروه متفاوت هستند. مسیر مستقل ۲۸ اعلان مستقیم دارد؛ ثبت‌نام و ورود قرارداد token متفاوت دارند. | routes/api.php، routes/web.php، RouteServiceProvider، api/RegisterController، api/LoginController |
| INT-F02 | ثبت‌نام API از Session/SmsToken و createToken استفاده می‌کند؛ login/logout از JWT. گروه api بدون StartSession و throttle مرکزی کامنت‌شده است؛ Sanctum وابستگی مستقیم composer نیست. | Http/Kernel.php، RegisterController، JwtMiddleware، composer.json |
| INT-F03 | OAuth گوگل، فیس‌بوک، دیسکورد مسیر redirect/callback دارد؛ Zoho extension ثبت‌شده است ولی فعال بودن عملیاتی اثبات نشده. | Auth/LoginController، EventServiceProvider، composer.json |
| INT-F04 | IPPanel در SMSService برای ارسال الگو، اعتبار، inbox و هزینه استفاده می‌شود؛ OTP ایمیل و تلفن مسیرهای متفاوت دارند. | SMSService، OTPService، Auth/LoginController |
| INT-F05 | کانال SMS خطا را log و false برمی‌گرداند؛ اعلان تیکت در شاخه SMS-only کانال database ندارد. بعضی پیامک‌ها تعرفه را از wallet کم و transaction/site earn ثبت می‌کنند. | SmsChannel، MessageAddedNotification، NotifiableSmsTrait |
| INT-F06 | OTP ارسال پیامک در catch از dd استفاده می‌کند؛ در مسیر ایمیل، exp_time و SmsToken در همان شاخه ایجاد نمی‌شوند. | SMSService::send_code_with_pattern، OTPService::handel_user_with_email |
| INT-F07 | پرداخت لایه چنددرگاهی Shetabit دارد؛ purchase/transaction_id/callback/verify در کد موجودند؛ driver عملیاتی، timeout، replay و اعتبارسنجی provider تأیید نشده. | GatewayPayment، CallbackController؛ FINANCIAL-FLOWS |
| INT-F08 | ۲۳ نگاشت رویداد صریح در provider و ۱۴ observer ثبت‌شده دیده می‌شود؛ MedalObserver در ثبت مرکزی کامنت است. | EventServiceProvider::$listen و boot |
| INT-F09 | پیام چت و seen روی کانال خصوصی کاربر پخش می‌شوند؛ رخداد سبک competition.updated عمومی و شامل sections است. | routes/channels.php، messageSent، MessageSeen، App/Events/CompetitionUpdated، CompetitionLive |
| INT-F10 | dispatch چت و flush رقابت به terminating منتقل شده‌اند؛ اولی ShouldBroadcast و دومی ShouldBroadcastNow است. تضمین تحویل و بازیابی رخداد نامعلوم است. | api/ChatController، Support/CompetitionLive |
| INT-F11 | دو Job پیاده‌ساز ShouldQueue هستند؛ InactiveUserNotification هم ShouldQueue است. پیش‌فرض config صف sync و broadcast null است؛ runtime نامعلوم. | Jobs/*، InactiveUserNotification، config/queue.php، config/broadcasting.php |
| INT-F12 | شش وظیفه ثبت‌شده: پنج مورد دقیقه‌ای و یک یادآوری روزانه. migrate و sitemap و auto-confirm قفل withoutOverlapping دارند. | Console/Kernel.php |
| INT-F13 | یادآوری غیرفعال فقط یک شناسه ثابت را هدف می‌گیرد؛ نمودار ماهانه در callback دقیقه‌ای append می‌شود و ترتیب بازه زمانی معکوس است. | SendInactiveUserNotificationJob، Console/Kernel.php |
| INT-F14 | رسانه چت روی private ذخیره و با بررسی عضویت دریافت می‌شود؛ migration انتقال رسانه، فایل public را حذف می‌کند و down بازگردانی ندارد. | api/ChatController، migration 2026_11_14_000002_move_chat_media_to_private_disk.php |
| INT-F15 | پیوست تیکت روی public و آپلود آزمایشی روی public/trash است؛ دسترسی مستقیم فایل‌ها و سیاست پاکسازی عملیاتی بررسی نشده‌اند. | TicketService، TestAPI، routes/api.php، config/filesystems.php |
| INT-F16 | فایل خصوصی کاربر با شرط مالک یا ادمین و پاسخ 403/404 کنترل می‌شود؛ قرارداد همه مسیرهای فایل هنوز نیازمند تست است. | PrivateStorageController |

شمارش‌ها ایستا هستند، نه خروجی اجرای route:list/event:list/schedule:list. نام‌های مشابه CompetitionUpdated در namespaceهای متفاوت به معنای یک رویداد واحد نیستند. هیچ مقدار محرمانه یا داده شخصی در گزارش ثبت نشده است.

## ۴. ماتریس پوشش

| حوزه | وضعیت |
|---|---|
| routeها و روش‌های احراز هویت | فهرست و مسیرهای اصلی مستند؛ قرارداد کامل ورودی/خروجی همه APIها باز |
| SMS/Email و providerهای بیرونی | مسیرهای اصلی و وابستگی‌ها مستند؛ اتصال واقعی باز |
| رویداد و Observer | نگاشت مرکزی ثبت؛ رفتار تمام listenerها و queueability تک‌تک باز |
| اعلان | کانال‌ها و نمونه‌های اصلی بررسی؛ ماتریس کامل تمام کلاس‌ها باز |
| broadcast | کانال‌ها و رخدادهای منتخب بررسی؛ مجوز و reconnect عملیاتی باز |
| صف و job | دو job و config بررسی؛ worker، retry/backoff و failed-job monitoring باز |
| scheduler | شش تعریف اصلی و قفل‌های منتخب مستند؛ cron و تاریخچه واقعی باز |
| فایل | disk و مسیرهای منتخب عمومی/خصوصی و migration مستند؛ داده واقعی و وب‌سرور باز |
| provider callback و خطا | قرارداد کد و مسیرهای خطای منتخب مستند؛ sandbox و reconciliation باز |

## ۵. کنترل پایان

- [x] یکپارچه‌سازی‌ها و APIهای اصلی شناسایی و مستند شدند.
- [x] کانال‌های پیامک، ایمیل، اعلان داخلی و رفتار خطاهای منتخب ثبت شدند.
- [x] ثبت مرکزی Event/Listener/Observer و ارتباط بلادرنگ ثبت شد.
- [x] صف و jobها و تناوب کارهای زمان‌بندی‌شده مستند شدند.
- [x] ذخیره‌سازی عمومی/خصوصی، چت، تیکت و انتقال فایل ثبت شد.
- [x] محدودیت‌های تحلیل و ریسک‌های باز به فهرست پیگیری متصل شدند.
- [ ] پوشش exhaustive همه قراردادهای API، اعلان‌ها و شنونده‌ها؛ در فهرست موارد باز.
- [ ] اثبات driverهای فعال، cron/worker، تحویل پیام، provider sandbox و داده production؛ دسترسی عملیاتی فراهم نشده است.

## ۶. مرحله بعد

مرحله 10 — نیازمندی‌های توسعه: بازیابی نسخه مرجع خروجی ترلو، شمارش و تطبیق تک‌تک کارت‌ها با ماژول‌ها و قابلیت‌های AS-IS، ثبت شکاف/تعارض/تکرار و تصمیم‌های لازم. مرحله 11 برای امنیت، کارایی، عملیات، مهاجرت و اعتبارسنجی موارد باز و مرحله 12 برای SRS، کنترل پوشش، ماتریس ردیابی و نقشه راه MVP/تکمیلی باقی می‌ماند.

هیچ کد اجرایی، config، migration، داده، سرویس بیرونی یا فایل عملیاتی تغییر نکرده و هیچ فرمان، job، پرداخت، OTP، callback یا عملیات واقعی اجرا نشده است.


## ۷. تکمیل و بازبینی مستقل مستندات مرحله 09

در بازبینی تکمیلی، مستندات اصلی مرحله 09 با همان commit مرجع دوباره تطبیق داده شدند. موارد زیر به‌عنوان یافته‌های تکمیلی ثبت شدند:

### API، OTP و provider
- api middleware group در Kernel فاقد StartSession است و throttle:api نیز کامنت شده است؛ RegisterController API با Session کار می‌کند.
- RegisterController API توکن Sanctum می‌سازد، LoginController API JWT می‌دهد و logout با jwt.verify محافظت شده است. Sanctum در composer.json وابستگی مستقیم نیست و migration personal_access_tokens نیز در فهرست migrationهای بررسی‌شده وجود ندارد.
- مسیر email OTP در OTPService SmsToken ایجاد نمی‌کند و exp_time نیز در session آن تنظیم نشده است؛ API verify به SmsToken فعال وابسته است.
- Auth LoginController از Kavenegar و services.kavenegar.api_key استفاده می‌کند، اما services.kavenegar در config/services.php موجود نیست.
- SocialiteProviders/Zoho ثبت شده ولی config/route متناظر دیده نشد.
- IPPanel key در config/app.php و Google Analytics service account در config/analytics.php به‌صورت مقدار داخل فایل مشاهده شدند؛ مقادیر بازنشر نشده‌اند.
- config/mail.php یک credential-like value در کامنت دارد؛ مقدار بازنشر نشده است.
- config/payment.php driver پیش‌فرض idpay دارد؛ merchantId آن در فایل خالی و callback URL نمونه است. فعال بودن runtime مشخص نیست.

### Event، Notification و Queue
- Eventهای messageSent و MessageSeen از ShouldBroadcast و CompetitionUpdated ریشه از ShouldBroadcastNow استفاده می‌کنند.
- چند کلاس دارای broadcastOn، بدون ShouldBroadcast هستند؛ وجود broadcastOn به‌تنهایی انتشار WebSocket را تضمین نمی‌کند.
- MessageAddedNotification در حالت SMS فقط SmsChannel را برمی‌گرداند.
- NewAnnouncement و NotificationController::sendAnnouncement در مسیر بررسی‌شده synchronous هستند؛ User::all در حلقه notify می‌شود.
- queue fallback برابر sync، broadcasting fallback برابر null و after_commit=false است.
- failed_jobs migration وجود دارد؛ migration jobs در پوشه migrations بررسی‌شده پیدا نشد.
- SendInactiveUserNotificationJob query با id=10 دارد.
- SendToAll::toArray دارای dd(3454) است؛ call site فعال در مسیرهای بررسی‌شده پیدا نشد.

### Scheduler و Storage
- Scheduler هر دقیقه migrate --force را با pathهای ثابت، sitemap:generate --ping، UpdateCompetitionStatusJob و matches:auto-confirm را فراخوانی می‌کند؛ chart callback نیز هر دقیقه اجرا می‌شود.
- بازه whereBetween در callback نمودار به ترتیب now تا now-30days ساخته شده و ترکیب orWhereها نیازمند بررسی است.
- /run-schedule قبل از Artisan::call دارای return است؛ اجرای schedule:run در مسیر فعلی unreachable است.
- routeهای نگهداری /ca، /sync-route، /mm و /crq پیش از گروه auth قرار دارند.
- media و ticket در مسیرهای بررسی‌شده public هستند؛ chat و private user files روی private disk قرار دارند.
- TestAPI::upload به‌صورت عمومی فایل را در public/trash ذخیره می‌کند.
- migration انتقال chat media به private فایل public قبلی را حذف می‌کند و down آن بازگردانی ندارد.
- storage واقعی، CDN، web server و migration history production بررسی نشده‌اند.

### تکمیل مرتبط با مرحله 08
Observerهای Order، WalletTransaction و FrozenAssets ردیف Financial ایجاد می‌کنند. OrderObserver و برخی شاخه‌های FrozenAssetsObserver user_id را از auth()->user() می‌گیرند، درحالی‌که WalletTransactionObserver از user_id تراکنش استفاده می‌کند. این اصلاح در FINANCIAL-FLOWS.md، reviews/08-financial.md و Q-141 ثبت شده است.

### مستندات و پیگیری
- [INTEGRATIONS.md](../INTEGRATIONS.md)
- [EVENTS-QUEUES-SCHEDULES.md](../EVENTS-QUEUES-SCHEDULES.md)
- [FILE-STORAGE.md](../FILE-STORAGE.md)
- پرسش‌های Q-156 تا Q-201 و ریسک‌های RISK-024 تا RISK-035 در [OPEN-QUESTIONS.md](../OPEN-QUESTIONS.md) افزوده شدند.

هیچ سرویس، job، scheduler، migration، API، SMS، email، file upload یا broadcast اجرا نشد. هیچ کد اجرایی یا تنظیمات production تغییر نکرده است.
