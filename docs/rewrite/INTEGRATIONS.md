# یکپارچه‌سازی‌ها و قراردادهای ارتباطی آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-INT-001 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای پیکربندی و مسیرهای ارتباطی؛ هیچ سرویس خارجی فراخوانی یا اعتبارسنجی نشده است.

## ۱. محدوده و روش

این سند قراردادهای ارتباطی و وابستگی‌های بیرونی قابل مشاهده در مخزن را فهرست می‌کند: پرداخت، پیامک، ایمیل، ورود اجتماعی، API و احراز هویت، پخش رویداد، صف، تحلیل بازدید و نقشه سایت.

مقادیر محرمانه یا credential-like در مستندات بازنشر نشده‌اند. وجود تنظیمات در مخزن به معنای فعال بودن سرویس در محیط عملیاتی نیست. مقدارهای runtime، فایل .env، config cache، حساب‌های سرویس و دسترسی شبکه بررسی نشده‌اند.

## ۲. فهرست یکپارچه‌سازی‌ها

| حوزه | کتابخانه/سرویس مشاهده‌شده | محل اصلی | وضعیت قابل اثبات از مخزن |
|---|---|---|---|
| درگاه پرداخت | Shetabit Multipay | composer.json، config/payment.php، PaymentService | لایه چنددرگاهی و 21 driver تعریف شده؛ driver پیش‌فرض فایل idpay است؛ اتصال واقعی تأیید نشده |
| پیامک OTP | IPPanel | SMSService، OTPService، config/app.php | مسیر ارسال و دریافت پیامک در کد وجود دارد |
| پیامک ورود | Kavenegar | Auth/LoginController، composer.json | کد verifyLookup وجود دارد؛ services.kavenegar در config/services.php مشاهده نشد |
| پیامک اعلان | IPPanel و SmsChannel سفارشی | Notifications/Channels/SmsChannel.php، NotifiableSmsTrait | ارسال و محاسبه هزینه پیامک در جریان اعلان وجود دارد |
| ایمیل | Laravel Mail / SMTP | OTPService، Auth controllers، config/mail.php | ارسال ایمیل در کد وجود دارد؛ تنظیم عملیاتی SMTP تأیید نشده |
| ورود اجتماعی | Laravel Socialite: Google، Facebook، Discord | Auth/LoginController، config/services.php، routes/web.php | مسیر redirect و callback برای سه provider وجود دارد |
| Zoho OAuth | SocialiteProviders/Zoho | EventServiceProvider، composer.json | provider ثبت شده؛ config/services و مسیر callback متناظر مشاهده نشد |
| احراز هویت API | JWT، Sanctum، Laravel token guard | api controllers، middleware، config/auth.php | چند سازوکار موازی وجود دارد؛ قرارداد واحد نیست |
| پخش بلادرنگ | Pusher، Ably، Redis، Log، Null | config/broadcasting.php، Events، BroadcastServiceProvider | driverها تعریف شده‌اند؛ پیش‌فرض config برابر null است |
| صف | Sync، Database، Beanstalkd، SQS، Redis | config/queue.php، Jobs، Notifications | driverها تعریف شده‌اند؛ پیش‌فرض config برابر sync است |
| ذخیره‌سازی | Local، Private، Public، Assets، S3 | config/filesystems.php، Media/Chat/Ticket services | default برابر local است؛ public/private disk مشخص‌اند؛ S3 پیکربندی شده اما استفاده عملیاتی تأیید نشده |
| تحلیل بازدید | Google Analytics و Spatie Analytics | VisitController، config/analytics.php | درخواست‌های گزارش بازدید/صفحات پرتکرار در کد وجود دارد |
| شمارش بازدید | awssat/laravel-visits | config/visits.php، visits table | engine از نوع eloquent و نگهداری IP به مدت 15 دقیقه تعریف شده |
| نقشه سایت | Spatie Sitemap و HTTP ping به Google/Bing | SitemapService، Console Kernel | تولید و ping در برنامه زمان‌بندی‌شده ثبت شده است |

## ۳. پیکربندی سرویس‌ها

### ۳.۱. پرداخت

- composer.json وابستگی Shetabit Multipay را اعلام می‌کند.
- config/payment.php شامل 21 driver است: local، asanpardakht، behpardakht، digipay، idpay، irankish، nextpay، parsian، pasargad، payir، paypal، payping، paystar، poolam، sadad، saman، sepehr، walleta، yekpay، zarinpal و zibal.
- مقدار default در فایل برابر idpay است.
- merchantId مربوط به idpay در فایل tracked خالی است و callbackUrl نمونه با دامنه placeholder تعریف شده؛ محیط runtime ممکن است config متفاوت یا cache شده داشته باشد.
- callback عمومی در routes/web.php با Route::any('/callback/{payment_id}') به CallbackController متصل است.
- تأیید provider و منطق نهایی‌سازی سفارش در مرحله 08 بررسی شد؛ در این مرحله هیچ درخواست شبکه‌ای به provider ارسال نشده است.
- فعال بودن هر driver، merchant، sandbox/production و URL callback واقعی نامشخص است.

### ۳.۲. پیامک و ایمیل

**IPPanel**
- SMSService از SDK مربوط به IPPanel استفاده می‌کند.
- OTPService برای ارسال/دریافت OTP و SMSChannel برای اعلان‌ها از این مسیر استفاده می‌کنند.
- config/app.php کلید IPPanel را به‌صورت مقدار ثابت در فایل نگه می‌دارد؛ مقدار آن عمداً در مستندات درج نشده است.
- SMSService::send_code_with_pattern در catch خطا از dd() استفاده می‌کند؛ شکست سرویس می‌تواند اجرای درخواست را متوقف کند.

**Kavenegar**
- Auth/LoginController از Kavenegar::verifyLookup و config('services.kavenegar.api_key') استفاده می‌کند.
- config/services.php در نسخه بررسی‌شده کلید kavenegar ندارد؛ مقدار واقعی ممکن است از config cache یا تغییر محیطی ناشی شود، اما در مخزن اثری از آن نیست.

**OTP در دو مسیر متفاوت**
- OTPService: کد 4 رقمی، تولید با mt_rand، محدودیت 3 ارسال در 3 دقیقه و انقضای SmsToken برابر 3 دقیقه.
- Auth/LoginController: OTP جداگانه با Kavenegar، ذخیره در Meta کاربر، انقضای 10 دقیقه، فاصله ارسال مجدد 180 ثانیه و RateLimiter مبتنی بر IP.
- OTPService برای ایمیل از Mail::send استفاده می‌کند؛ این مسیر در بررسی‌شده SmsToken ایجاد نمی‌کند و exp_time نیز در session آن تنظیم نشده است.
- API RegisterController در verifyOtp به SmsToken فعال و Session متکی است؛ مسیر API با middleware گروه api اجرا می‌شود و StartSession در این گروه ثبت نشده است.
- مسیر ثبت‌نام API در نتیجه از session چنددرخواستی استفاده می‌کند، درحالی‌که گروه API به‌صورت پیش‌فرض stateless است.
- Auth RegisterController وب، در نبود SmsToken به session token fallback می‌کند؛ در این شاخه کنترل انقضای token در ConfirmToken مشاهده نشد.

**ایمیل**
- config/mail.php از mailer پیش‌فرض smtp استفاده می‌کند.
- OTPService و Auth controllers از Mail::send استفاده می‌کنند.
- credential-like value در کامنت config/mail.php مشاهده شد؛ مقدار بازنشر نشده و بررسی چرخش/اعتبار آن به مرحله 11 منتقل می‌شود.

### ۳.۳. ورود اجتماعی

- routes/web.php مسیرهای Google، Facebook و Discord را ثبت کرده است.
- config/services.php برای Google، Facebook و Discord تنظیمات provider دارد.
- EventServiceProvider، SocialiteProviders\Zoho را ثبت می‌کند؛ اما در config/services.php و routes/web.php مسیر Zoho متناظر دیده نشد.
- هیچ ورود اجتماعی در این مرحله اجرا نشده است؛ callback، scope، ایمیل برگشتی و رفتار حساب تکراری در محیط واقعی تأیید نشده‌اند.

### ۳.۴. احراز هویت API

سه مسیر موازی در کد وجود دارد:

| مسیر | روش | محل |
|---|---|---|
| ورود وب | Session / guard web | routes/web.php، Auth controllers |
| ورود API | JWTAuth | api/LoginController، jwt.verify middleware |
| ثبت‌نام API | Sanctum createToken | api/RegisterController |
| مسیر /api/user | auth:sanctum | routes/api.php |
| سایر مسیرهای محافظت‌شده API | jwt.verify | routes/api.php |
| guard با نام api | driver=token | config/auth.php |

یافته‌های ساختاری:
- api/RegisterController از Session برای نگهداری مرحله ارسال OTP و مرحله verify استفاده می‌کند؛ گروه api در Kernel فاقد StartSession است.
- ثبت‌نام API توکن Sanctum تولید می‌کند، درحالی‌که login و logout API از JWT استفاده می‌کنند.
- auth.guards.api در config/auth.php از driver=token استفاده می‌کند، نه driver=jwt.
- migration مربوط به personal_access_tokens در database/migrations بررسی‌شده پیدا نشد؛ وجود دستی جدول در production نامشخص است.
- jwt.verify و auth:sanctum در routeهای API کنار هم استفاده می‌شوند؛ قرارداد token برای کلاینت‌ها باید از مصرف واقعی استخراج شود.

### ۳.۵. پخش رویداد و صف

- config/broadcasting.php driver پیش‌فرض را از BROADCAST_DRIVER با fallback برابر null می‌گیرد.
- driverهای pusher، ably، redis، log و null تعریف شده‌اند.
- config/queue.php driver پیش‌فرض را از QUEUE_CONNECTION با fallback برابر sync می‌گیرد.
- driverهای sync، database، beanstalkd، sqs و redis وجود دارند.
- after_commit برای connectionهای صف در فایل بررسی‌شده false است.
- failed_jobs migration وجود دارد؛ migration جدول jobs در فهرست migrationهای بررسی‌شده مشاهده نشد.
- کلاس‌های ShouldQueue با driver sync همچنان به‌صورت هم‌زمان اجرا می‌شوند؛ وجود trait Queueable به‌تنهایی به معنای اجرای صفی نیست.

جزئیات Event، Listener، Observer، Notification و Scheduler در [EVENTS-QUEUES-SCHEDULES.md](EVENTS-QUEUES-SCHEDULES.md) ثبت شده است.

### ۳.۶. تحلیل بازدید و نقشه سایت

- VisitController از Spatie Analytics برای دریافت visitors/page views، صفحات پرتردد و referrerها استفاده می‌کند.
- config/analytics.php شامل service_account_credentials_json به‌صورت مقدار در فایل است؛ مقدار بازنشر نشده است.
- config/visits.php engine=eloquent، remember_ip=15 دقیقه و ignore_crawlers=true دارد.
- migration جدول visits وجود دارد.
- RegistersViews trait در بخش registerView کد غیرفعال/کامنت‌شده دارد؛ مسیر فعال شمارش view باید با مصرف‌کنندگان دیگر تطبیق داده شود.
- SitemapService با Spatie Sitemap فایل‌ها را می‌سازد و برای ping از HTTP به Google/Bing استفاده می‌کند.
- مسیر خروجی در کد به base_path('./../public_html/sitemaps') اشاره دارد؛ یعنی خارج از ریشه معمول برنامه.
- تولید sitemap در Kernel هر دقیقه schedule شده است.

## ۴. API و نقاط ارتباطی مهم

| مسیر | نقش | احراز هویت/محدوده |
|---|---|---|
| POST /api/register | ارسال OTP مرحله اول | گروه api؛ بدون Session middleware |
| POST /api/register/verify | تأیید OTP و ایجاد حساب | گروه api؛ به Session و SmsToken متکی |
| POST /api/login | ورود با رمز و تولید JWT | عمومی |
| POST /api/logout | خروج و invalidate کردن JWT | jwt.verify |
| GET /api/user | اطلاعات کاربر جاری | auth:sanctum |
| سایر مسیرهای محافظت‌شده API | عملیات کاربر | jwt.verify |
| POST /api/upload | آپلود آزمایشی به public disk/trash | در routes/api.php عمومی ثبت شده |
| GET /callback/{payment_id} و روش‌های دیگر | callback درگاه | عمومی؛ Route::any |
| GET /chat-media/{message}/{variant} | دریافت فایل چت | auth؛ کنترل عضویت در ChatController |
| GET /private/{user_id}/{file_name} | دریافت فایل خصوصی کاربر | auth؛ مالک یا مدیر |
| GET /sync-route، /mm، /crq/{any?} و مسیر پاک‌سازی cache | عملیات Artisan/نگهداری | در routes/web.php؛ کنترل دسترسی مستقل در خود closureها دیده نشد |

## ۵. پیکربندی و اسرار

در فایل‌های tracked موارد credential-like مشاهده شد:
- config/app.php: کلید IPPanel به‌صورت مقدار ثابت.
- config/analytics.php: داده service account گوگل به‌صورت مقدار در فایل.
- config/mail.php: مقدار credential-like در کامنت.
- config/payment.php: تنظیمات درگاه با merchant خالی و callback URL نمونه.
- config/services.php: تنظیمات OAuth از env خوانده می‌شوند؛ Kavenegar و Zoho در فایل وجود ندارند.

هیچ مقدار محرمانه‌ای در این سند بازنشر نشده است. اعتبار، استفاده عملیاتی، افشای قبلی و نیاز به rotation در مرحله 11 بررسی می‌شود.

## ۶. مرزهای مرحله‌ای

- جزئیات کامل رویدادها، اعلان‌ها، Observerها، صف و زمان‌بندی: [EVENTS-QUEUES-SCHEDULES.md](EVENTS-QUEUES-SCHEDULES.md).
- دیسک‌ها، فایل‌ها، رسانه‌ها، دسترسی خصوصی و چرخه مهاجرت: [FILE-STORAGE.md](FILE-STORAGE.md).
- امنیت callback، credential، endpointهای Artisan، دسترسی فایل، OTP، token و حریم خصوصی: مرحله 11.
- انتخاب قرارداد نهایی API، سرویس فعال، provider و رفتار مورد انتظار نسخه جدید: مرحله 12.

این سند فقط وضع موجود را ثبت می‌کند. هیچ config، credential، route، سرویس یا کد اجرایی تغییر نکرده است.
