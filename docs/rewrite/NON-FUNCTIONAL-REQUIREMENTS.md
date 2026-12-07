# الزامات غیرعملکردی، امنیت و بهره‌برداری

شناسه: AT-RW-NFR-011 | نسخه: 0.1.0 | تاریخ: 2026-12-04
مرجع کد: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)
وضعیت: تحلیل ایستا و الزامات پیشنهادی Rewrite؛ هیچ تغییر اجرایی یا آزمون بار/نفوذ انجام نشده. اعداد هدف، ظرفیت و SLA مصوب نیستند.

## ۱. خط مبنای فنی (AS-IS)

| حوزه | شاهد | محدودیت |
|---|---|---|
| زمان اجرا | composer.json: PHP >=8.1، Laravel ^8.53؛ package.json و webpack.mix.js: Mix، Blade و JS | نسخه واقعی PHP/DB/Node، پشتیبانی نسخه‌ها و وابستگی نصب‌شده نامعلوم؛ انتخاب نسخه مقصد مرحله 12 |
| پایگاه داده | config/database.php: fallback mysql، utf8mb4، utf8mb4_unicode_ci، strict=false؛ اتصال‌های دیگر تعریف شده‌اند | strict، collation، نسخه موتور، indexها و schema عملیاتی تأیید نشده‌اند |
| نشست | config/session.php: fallback file، 120 دقیقه، encrypt=false، secure fallback=true، http_only=true، same_site=null | cookie/header واقعی و رفتار proxy/HTTPS نامعلوم؛ encrypt مربوط به داده نشست است نه حکم درباره رمزنگاری cookie |
| کش | config/cache.php: fallback file؛ array/database/redis/memcached و گزینه‌های دیگر | کش مشترک و قفل چند سرور اثبات نشده |
| صف | config/queue.php: fallback sync، after_commit=false برای اتصالات غیرهمزمان، retry_after=90 برای چند اتصال | worker، backoff، timeout، failed_jobs و جدول jobs واقعی نامعلوم |
| پخش بلادرنگ | config/broadcasting.php: fallback null؛ رویدادهای چت/رقابت | اتصال واقعی و تأخیر نامعلوم |
| فایل | config/filesystems.php؛ FILE-STORAGE | ظرفیت، backup و دسترسی وب‌سرور نامعلوم |
| ثبت خطا | config/logging.php: fallback stack→single، سطح پیش‌فرض debug؛ daily با 14 روز؛ کانال‌های debug/missing_permissions/Payment | تنظیم runtime، rotation کانال single و ارسال مرکزی اثبات نشده |
| خطاهای برنامه | app/Exceptions/Handler.php: dontReport خالی، dontFlash سه فیلد رمز؛ callback reportable بدون منطق سفارشی | ثبت مرکزی، پالایش فیلدهای حساس و correlation ID اثبات نشده |
| استقرار | README.md محتوای عمومی Laravel؛ موجودی root و tests در SOURCE-INVENTORY | runbook و توپولوژی استقرار/CI/CD در منابع خوانده‌شده اثبات نشده؛ نبود خارج از مخزن نتیجه نمی‌شود |
| آزمون | phpunit.xml: Unit/Feature؛ APP_ENV=testing، cache/session/mail=array، queue=sync، دو تنظیم SQLite کامنت | DB ایزوله باید صریح تأیید شود؛ آزمون‌ها اجرا نشدند |

### نقاط حساس کارایی و همزمانی

| شاهد کد یا مستند | خطر محتمل | سنجش لازم |
|---|---|---|
| NotificationController::sendAnnouncement و User::all/notify در حلقه (EVENTS-QUEUES-SCHEDULES §4) | حافظه و تأخیر ارسال انبوه | تعداد کاربر، زمان/حافظه، queue lag |
| Console/Kernel: تولید sitemap، مهاجرت و ChartData در هر دقیقه | فشار DB/فایل، همپوشانی وظایف | مدت وظایف، cron، قفل، p95 query |
| SitemapService: chunkById برای فهرست‌های بزرگ | الگوی پردازش دسته‌ای موجود؛ مدت ساخت و رشد فایل نامعلوم | حجم index و زمان تولید |
| ChatController: cache resolve، ذخیره رسانه و broadcast terminating | تأخیر I/O، مصرف فایل/تصویر و وضعیت stale | زمان ارسال، reconnect، فایل بزرگ |
| CompetitionLive::flush: یک سیگنال per competition در پایان درخواست | کاهش رخدادهای تکراری؛ از دست رفتن رخداد در شکست و refetch همزمان | نرخ event و refetch، latency و recovery |
| WORKFLOWS WF-003/005/007/009/010؛ FINANCIAL-FLOWS | رقابت همزمان برای ظرفیت، نتیجه، رتبه و پول | آزمون concurrent signup، finalization، callback تکراری |
| DATA-MODEL MIG-006/007/010 | داده چندریختی و index/FK نامطمئن | EXPLAIN روی queryهای پرتکرار و schema واقعی |

هیچ N+1، گلوگاه عددی، ظرفیت کاربر همزمان یا زمان پاسخ اندازه‌گیری نشده؛ جدول بالا فرضیه مبتنی بر شاهد است.

## ۲. جمع‌بندی امنیت و ردیابی

شناسه‌های SEC-001…SEC-012 در [SECURITY-FINDINGS.md](SECURITY-FINDINGS.md) حفظ شده‌اند. شدت قبلی اولویت تحلیلی است نه CVSS یا اثبات رخداد. SEC-001/002/003 در آن سند P0 هستند. گروه‌های تکمیلی زیر شناسه SEC جدید نمی‌سازند و به ریسک/پرسش موجود متصل‌اند.

| محور | شاهد AS-IS | ردیابی | معیار پیشنهادی نسخه مقصد |
|---|---|---|---|
| حساب و OTP | گذرواژه اولیه مشترک، mt_rand، قرارداد OTP چندگانه | SEC-001/007/009، Q-156…164، TR-008/028 | احراز امن، انقضا/محدودیت، عدم پذیرش گذرواژه مشترک، ابطال نشست و بازیابی آزموده |
| ACL و مالکیت | Privileges و محرومیت fail-open، بررسی مجوز تفویضی | SEC-002/005/008؛ ACCESS-MATRIX | deny پیش‌فرض و آزمون منفی تمام عملیات حساس بین نقش/مالکیت |
| افشای مدل و مدارک | پاسخ مستقیم User، disk عمومی مدارک | SEC-003/004/011، Q-184…189 | فیلد مجاز صریح؛ فایل خصوصی فقط برای بازیگر مجاز؛ حذف/نگهداری مصوب |
| عملیات و اسرار | مسیرهای نگهداری وب و credential-like در config/کامنت | SEC-006/012، RISK-026/033/034 | عملیات فقط سطح مجاز؛ عدم وجود secret فعال در artifact/log؛ بررسی تاریخچه و چرخش در صورت لزوم توسط مالک |
| CSRF و redirect | VerifyCsrfToken::$except شامل api/*، callback/* و /t/*/action؛ SEC-010 | SEC-010؛ routes/web.php، Http/Kernel | تفکیک API توکنی از نشست؛ اثبات محافظت از عملیات نشست و اصالت callback، مقصد redirect مجاز |
| پرداخت | FIN-WF-005؛ Q-155/205؛ RISK-017 | FINANCIAL-FLOWS، TR-024/025 | تطبیق مبلغ/شناسه/وضعیت، عملیات یکتا و عدم تغییر مالی بدون مجوز |
| اعلان و تماس | fallback شماره، SMS-only، log messageData | Q-165/166/198/203/219 | مقصد معتبر، کنترل هزینه و حداقل‌سازی داده لاگ، رضایت و سقف ارسال |
| کانال بلادرنگ | competition عمومی؛ iChat خصوصی؛ حضور | Q-169/175/204/221 | عدم افشای داده/رخداد حساس به غیرعضو؛ آزمون reconnect |
| رسانه و اجتماع | فایل تیکت public، انتقال چت خصوصی، ورودی پست/رسانه | Q-177/184/185/186/187/226؛ FILE-STORAGE | کنترل نوع/حجم/مالکیت، عدم دسترسی مستقیم غیرمجاز، moderation و retention |

وجود استثنای CSRF به تنهایی اثبات آسیب‌پذیری نیست؛ نوع احراز و قرارداد هر مسیر تعیین‌کننده است. گروه api علاوه بر SubstituteBindings شامل CheckSystemStatus و Privileges است (بازبینی Http/Kernel مرحله 09)؛ عبارت خلاصه SEC-005 که فقط SubstituteBindings ذکر می‌کند کامل نیست، اما نبود CheckBanned در گروه API همچنان شاهد است. داده محرمانه یا جزئیات بهره‌برداری در این سند درج نشده است.

## ۳. کاتالوگ الزامات پیشنهادی (TO-BE)

هر شناسه NFR پایدار برای SRS است. مقادیر زیر پیشنهاد تحلیلگر برای بازبینی‌اند، نه تصمیم کارفرما. همه الزامات امنیت/یکپارچگی لازم برای انتشار باید پوشش داشته باشند؛ تعیین هدف عددی و دامنه release در مرحله 12. معیارهای صفر خطای حیاتی، سازگاری و عدم دسترسی غیرمجاز، معیار قبولی آزمون تعریف‌شده هستند نه ادعای تضمین مطلق.

| ID | الزام پیشنهادی | معیار پذیرش/اندازه‌گیری | شاهد/وابستگی |
|---|---|---|---|
| NFR-001 | احراز هویت امن و یکپارچه | سناریوهای OTP، ورود، بازیابی، انقضا، revoke و حساب مسدود در وب/API پاس شوند؛ صفر پذیرش غیرمجاز در مجموعه آزمون | SEC-001/005/007/009؛ TR-008/028 |
| NFR-002 | مجوز سمت سرور و مالکیت | ماتریس ACCESS-MATRIX برای هر عمل حساس و نقش مثبت/منفی؛ نبود Permission به عبور منجر نشود | SEC-002/008 |
| NFR-003 | حفاظت از داده و فایل | پاسخ‌های API با schema مجاز؛ تست غیرعضو/غیرمالک فایل و آزمون عدم حضور فیلد حساس | SEC-003/004/011 |
| NFR-004 | مدیریت اسرار و مرز عملیات | اسکن artifact و log بدون secret فعال؛ عملیات مدیریتی عمومی در آزمون دسترسی ناموفق؛ فرایند rotation مستند | SEC-006/012 |
| NFR-005 | امنیت درخواست و کلاینت | آزمون CSRF برای عملیات نشست، اعتبار origin/redirect و callback طبق قرارداد، rate limit و upload محدود | VerifyCsrfToken؛ SEC-009/010/011 |
| NFR-006 | صحت مالی و idempotency | تکرار/همزمانی callback و job مالی تغییر خالص اضافه ایجاد نکند؛ تطبیق مانده و دفتر مالی بر حسب واحد مصوب | FINANCIAL-FLOWS؛ MIG-008؛ RISK-017/021 |
| NFR-007 | صحت رقابت همزمان | ثبت‌نام همزمان بیش از ظرفیت مصوب نشود؛ نتیجه/رتبه/جایزه تکراری نشود؛ وضعیت‌های غیرمجاز رد شوند | WORKFLOWS؛ TR-039/045 |
| NFR-008 | کارایی وب و API | p50/p95/p99 و نرخ خطای سفرهای اصلی در بار توافقی اندازه‌گیری شوند؛ هدف ms و RPS باز | MOD-001/008/010/013/017 |
| NFR-009 | کارایی رابط و رسانه | معیار LCP/INP/CLS روی صفحات خانه، رقابت، چت؛ حجم bundle و رسانه و دستگاه/شبکه مرجع ثبت شود؛ آستانه مصوب باز | PUBLIC-FRONTEND؛ TR-010/043 |
| NFR-010 | مقیاس‌پذیری DB و کش | پروفایل query، index و ظرفیت اتصال در بار مصوب؛ سازگاری invalidation/lock در چند instance آزموده شود | DATA-MODEL؛ config/cache.php |
| NFR-011 | صف قابل اتکا | retry/backoff/timeout و dead-letter/failed-job مشخص؛ تکرار، crash، rollback تراکنش و بازیابی بدون اثر دوباره آزموده | Q-168/170/171؛ EVENTS-QUEUES-SCHEDULES |
| NFR-012 | زمان‌بندی قابل اتکا | هر وظیفه مالک، cadence، قفل، deadline و هشدار دارد؛ اجرای همزمان/جاافتاده آزموده شود | Console/Kernel |
| NFR-013 | تحمل شکست provider | timeout و خطای پرداخت/SMS/mail/broadcast با نتیجه قابل پیگیری و retry امن/مصوب؛ عدم ارسال مجدد مالی | INTEGRATIONS؛ Q-205 |
| NFR-014 | دسترس‌پذیری سرویس | SLI موفقیت و latency مسیرهای بحرانی، SLO و maintenance window تعیین و اندازه‌گیری شود؛ مقدار SLA باز | MOD-025 |
| NFR-015 | مشاهده‌پذیری | log ساختاریافته، correlation، actor و outcome برای عملیات حیاتی؛ هشدار و dashboard برای error rate/queue lag/DB/storage/provider | config/logging.php؛ Handler |
| NFR-016 | محرمانگی لاگ و audit | رمز/OTP/token/اطلاعات بانکی کامل در log مشاهده نشود؛ actor/action/time/before-after مجاز برای تغییر حساس و retention مصوب | Q-155/163/182/195 |
| NFR-017 | پشتیبان‌گیری و بازیابی | backup رمزنگاری‌شده DB+فایل و تنظیمات لازم با کنترل دسترسی؛ restore آزموده، checksum و RPO/RTO مصوب | MIGRATION-PLAN |
| NFR-018 | انتقال داده قابل تطبیق | نگاشت schema/ID/morph/status، orphan/duplicate و reconciliation؛ اختلاف مالی حل‌نشده صفر در زمان تأیید | MIG-001…013 |
| NFR-019 | سازگاری کلاینت و API | contract و versioning، مرورگر/دستگاه‌های مصوب، graceful degradation و آزمون کلاینت | TR-011/012، INTEGRATIONS |
| NFR-020 | بومی‌سازی و دسترس‌پذیری رابط | RTL، فارسی، تاریخ شمسی و زمان مرجع، نمایش ارقام/واحد مالی؛ keyboard و focus و خوانایی در سفرهای مصوب | PUBLIC-FRONTEND، MOD-025 |
| NFR-021 | نگهداشت و کیفیت | اجرای reproducible build و آزمون‌ها در محیط ایزوله، ثبت وابستگی، review و عدم انتشار با نقص مسدودکننده | composer.json، phpunit.xml |
| NFR-022 | استقرار و بازگشت | استقرار staging، migration جدا و مجاز، smoke test، rollback تمرین‌شده و مالک تصمیم | MIGRATION-PLAN، Q-176 |
| NFR-023 | حریم خصوصی و چرخه عمر | طبقه‌بندی، حداقل‌سازی، retention و حذف/ناشناس‌سازی سازگار با تاریخچه مالی؛ سیاست مصوب | SEC-004، MIG-009/012؛ TR-031/042 |
| NFR-024 | ارتباط بلادرنگ و اعلان | اندازه‌گیری latency، تحویل/عدم تحویل، reconnect و همگام‌سازی؛ مجوز و ترجیح کاربر و نبود duplicate در سناریوی تعریف‌شده | TR-006/034/044 |
| NFR-025 | پایش ظرفیت و رشد | مدل ظرفیت DB، رسانه، کاربران، رقابت‌ها و صف؛ هشدار آستانه قابل تنظیم، تست بار و برنامه رشد | MOD-024/025 |
| NFR-026 | امنیت زنجیره تامین | موجودی نسخه‌های نصب، بررسی وابستگی و وصله‌ها در زمان انتخاب stack؛ عدم نقص مسدودکننده تأییدشده هنگام release | composer.json/package.json؛ نسخه مقصد باز |

## ۴. طرح سنجش و آزمون

### موجودی آزمون فعلی
SOURCE-INVENTORY تعداد 5 فایل Feature و 8 فایل Unit با suffix Test.php نشان می‌دهد. بررسی مستقیم منتخب:
- tests/Feature/CompetitionAdminTest.php: DatabaseTransactions؛ دعوت، سقف سه مدیر، نقش pending، دسترسی غیرمالک، مجوز.
- tests/Feature/MatchDeadlineTest.php: DatabaseTransactions؛ تأیید نتیجه پس از مرحله، عدم اعمال دوباره رتبه، اعتراض، پاپ‌آپ ثبت نتیجه مدیر، قید مجوز، زمان یک ساعت پیش از پایان، اختلاف زمان. این شواهد تست نوشته‌شده، TR-039 را از نظر رفتار مورد انتظار تقویت می‌کنند؛ پاس شدن و پوشش کامل همه حالت‌ها اثبات نشده.
- tests/Feature/RouteTest.php: انتظار HTTP 200 و view dashboard.home؛ اعتبار نام view در runtime باز.
- سایر فایل‌های Unit/Feature طبق موجودی: نمونه‌ها، TweetCommentView، CompetitionLogLinkNormalizer، CompetitionRevisionDisplay، EliminationFinalMatch، HandleCompetitionUpdateNotification، ReopenAutoByes، TournamentWithdrawalDraw، UserObserver؛ محتوای همه آن‌ها در مرحله 11 بازخوانی کامل نشده است.
- phpunit.xml تنظیم SQLite را کامنت دارد؛ اجرای بدون تأیید DB test مجاز نیست. استفاده از DatabaseTransactions به تنهایی تضمین جداسازی محیط نیست.

| مجموعه آزمون پیشنهادی | دامنه | قبولی |
|---|---|---|
| Unit | قواعد براکت، deadline، رتبه، قیمت، مجوز و تبدیل داده | سناریوهای مصوب و مرزی |
| Feature/contract | وب/API، نقش‌ها، نشست، callback و فایل | پاسخ/تغییر وضعیت مطابق قرارداد؛ نمونه منفی |
| Integration | provider sandbox، queue، storage و broadcast | failure/retry/reconnect و حفظ یکپارچگی |
| Concurrency | ثبت‌نام، نتایج، کیف پول، callback، scheduler | عدم تجاوز ظرفیت و اثر مالی/رتبه تکراری |
| Performance | خانه، جست‌وجو، مسابقه، چت، admin و گزارش | baseline و percentile در بار مشخص؛ هدف باز |
| Recovery | backup/restore، قطع provider/worker، cutover و rollback | دستیابی RPO/RTO مصوب؛ reconciliation |
| UX/compatibility | RTL، تاریخ/زمان، موبایل، مرورگر، دسترسی keyboard | سفرهای پذیرش و سازگاری مصوب |
| Security | access matrix، serialization، نشست، فایل، secret scan و محدودیت درخواست | عدم نقص مسدودکننده باز در دامنه انتشار |

### ورودی‌های عددی لازم پیش از تعیین SLO
تعداد کاربر فعال و همزمان، رقابت/مسابقه روزانه، اوج ثبت‌نام، تعداد پیام/اعلان، حجم رسانه و نرخ رشد، حجم DB و پنجره نگهداری، مناطق/شبکه کاربر، هزینه زیرساخت، RPO/RTO مورد انتظار، وابستگی provider و baseline latency/error. هیچ عددی بدون داده واقعی به عنوان ظرفیت فعلی یا تعهد درج نشده است.

## ۵. خروج از مرحله و تصمیم‌های باز
الزامات پیشنهادی به مرحله 12 برای تأیید و ردیابی می‌روند. طرح انتقال در [MIGRATION-PLAN.md](MIGRATION-PLAN.md)، پرسش‌ها در [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md). هیچ تست، load test، scan فعال، migration، تغییر تنظیمات، درخواست provider یا دسترسی تولید انجام نشده. دسترسی read-only به schema، آمار و تنظیمات پالایش‌شده در صورت مجوز لازم است. انتخاب فناوری جدید، اهداف عددی و دامنه MVP در این مرحله مصوب نیست.
