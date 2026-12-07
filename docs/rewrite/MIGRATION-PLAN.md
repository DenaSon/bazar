# برنامه پیشنهادی انتقال داده، فایل و استقرار نسخه بازنویسی

شناسه: AT-RW-MIG-011 | نسخه: 0.2.0 | تاریخ: 2026-12-04
مرجع کد: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)
وضعیت: تکمیل طراحی مستند در 12.08؛ طرح تحلیلی پیشنهادی، نه دستور اجرای انتقال. مدل مقصد، دسترسی تولید، حجم داده، RPO/RTO، زمان توقف و مالک تأیید هنوز مصوب نیستند.

## ۱. مبنا و اصول
[DATA-MODEL.md](DATA-MODEL.md) و [data/TABLE-DICTIONARY.md](data/TABLE-DICTIONARY.md) مبنای 87 جدول شناخته‌شده در مهاجرت‌های مخزن هستند. این تعداد معادل تعداد قطعی جداول تولید نیست. [FINANCIAL-FLOWS.md](FINANCIAL-FLOWS.md)، [FILE-STORAGE.md](FILE-STORAGE.md)، [SECURITY-FINDINGS.md](SECURITY-FINDINGS.md) و [NON-FUNCTIONAL-REQUIREMENTS.md](NON-FUNCTIONAL-REQUIREMENTS.md) قراردادهای تکمیلی‌اند.

- کد قدیم، snapshot منبع و داده مقصد مستقل باشند؛ هیچ migration قدیمی بدون بررسی روی تولید اجرا نشود.
- اصل حفظ داده تا تعیین retention و تأیید رسمی است؛ بایگانی یا حذف در جدول زیر صرفاً گزینه پیشنهادی است.
- انتقال با شناسه پایدار و نگاشت نسخه‌دار؛ قابلیت اجرای مجدد بدون تغییر مضاعف.
- جلوگیری از side effect هنگام بارگذاری داده (پیامک، ایمیل، اعلان، callback، پرداخت جایزه، Observerهای مالی و scheduler). تفاوت اجرای import با گردش عادی کسب‌وکار مستند شود.
- هیچ credential، توکن فعال، payload حساس یا داده کاربر به مخزن مستندات منتقل نشود.
- نسخه مقصد قبل از استخراج داده کامل از نظر نقش، مدل، قرارداد پول و وضعیت‌های رقابت تصویب شود.

## ۲. ماتریس پوشش همه دامنه‌های داده

| دامنه و تعداد | جداول مرجع | راهبرد پیشنهادی | کنترل اصلی |
|---|---|---|---|
| DAT-01 (14) هویت | users, password_resets, sms_token, identity, cards, user_restrictions, user_profile_games, unregistered_users, privileges, permissions, roles, model_has_permissions, model_has_roles, role_has_permissions | حساب و رابطه‌ها با نگاشت مجوز؛ reset/OTP موقت به صورت پیش‌فرض منتقل نشود؛ تعیین تکلیف رمز اولیه و نشست‌های قدیم | حساب‌های یکتا، type و وضعیت، ارتباط مدارک/کارت، مجوزهای مؤثر؛ عدم انتقال مجوز ناخواسته |
| DAT-02 (8) مرجع | countries, provinces, cities, games, consoles, categories, categorizables, consolables | حفظ شناسه یا نگاشت؛ تمایز انواع morph و داده seed از کاربر | یکتایی slug، parent و رابطه؛ موارد ارجاع‌شده |
| DAT-03 (11) تورنمنت | competitions, events, participants, invites, competition_restrictions, competition_bans, competition_admins, competition_revisions, competition_manual_entries, competition_logs, clans | حفظ رقابت و تاریخچه؛ تعیین تکلیف event/clans و قابلیت‌های ساختاری؛ نگاشت status و approval مستقل | تعداد/مالک/ظرفیت، roster، دعوت و مدیر، وضعیت و نسخه بازبینی |
| DAT-04 (9) بازی | matches, competition_groups, participant_group, group_matches, league_weeks, league_matches, matches_step_dead_line, match_time_conversations, match_result_proposals | انتقال وابسته به participant/group/week؛ بدون تولید دوباره براکت/رتبه | نتیجه، طرفین، winner/score، مرحله، deadline و اعتراض مرتبط |
| DAT-05 (1) جایزه | medals | حفظ مدال و اتصال رقابت/کاربر؛ رتبه در users/meta/games نیز پوشش داده شود | شمارش مدال، رتبه تاریخی موجود و حفظ روابط |
| DAT-06 (9) مالی | orders, orderables, financials, frozen_assets, wallet_transactions, site_earn_log, plans, discount, competition_discount_codes | حفظ کامل سابقه مالی؛ نگاشت واحد و status؛ توقف بازتولید تراکنش و Observer | تطبیق مالی §4؛ شناسه provider و اقلام در انتظار |
| DAT-07 (8) اجتماع | tweets, comments, commentables, likeables, blocks, comment_report, user_reports, bad_words | انتقال محتوا و رابطه با حفظ حریم خصوصی/وضعیت انتشار | نویسنده، parent، report، رابطه بلاک و شمارش |
| DAT-08 (3) پیام | chats, chatables, messages | حفظ UUID، رابطه اعضا، ترتیب و وضعیت خواندن؛ انتقال رسانه جدا | عدم دسترسی غیرعضو؛ اعتبار reply_id/JSON و فایل |
| DAT-09 (3) پشتیبانی | tickets, ticket_messages, complaints | حفظ زنجیره تیکت، طرفین و پیوست؛ وضعیت اعتراض و بازی | رابطه شکایت/رقابت/بازی، دسترسی، تعداد پیام‌ها |
| DAT-10 (11) محتوا | blog_posts, blog_postables, pages, faq, rules, lists, tags, taggables, media, shortlinks, email_feed | حفظ URL یا نگاشت redirect؛ انتقال رسانه و انتشار؛ email_feed تعیین تکلیف | slug، لینک، دسته/تگ و فایل، عدم انتشار ناخواسته |
| DAT-11 (10) مشترک | meta, options, notifications, adminNotifications, activity_log, user_logs, chart_data, views, visits, failed_jobs | meta/options به تفکیک کلید؛ داده اعلان/آمار/لاگ طبق retention؛ failed_jobs به عنوان صف قابل replay منتقل نشود | تطبیق کلیدهای مالی/رتبه، داده و morph اعلان، عدم انتقال اسرار یا job تکراری |
| مجموع | 87 جدول شناخته‌شده | طرحواره واقعی باید تطبیق شود | نگاشت 87/87 در سطح خانواده، نه قرارداد ستون مقصد |

جدول‌ها و کلیدهای فاقد CREATE متناظر (مانند fake_matches، jobs، personal_access_tokens یا داده‌ای که فقط مدل دارد) در inventory جدا از 87 جدول بررسی شوند. نبود migration شاهد نبود جدول در تولید نیست.

## ۳. قرارداد نگاشت و کیفیت

در مرحله 12.08 نگاشت منطقی تک‌تک 87 جدول در پیوست TABLE-MAPPING ثبت شد. قرارداد فیزیکی هر جدول/فیلد در G1 آینده باید حاوی source schema/version، target entity/field، نوع و nullability، قاعده تبدیل، mapping شناسه، وابستگی، طبقه‌بندی حساسیت، حفظ/بایگانی/حذف مصوب، معیار تطبیق، و مسئول تأیید باشد.

- MIG-001…005: تاریخچه migration واقعی و schema drift؛ مقایسه جدول/ستون/نوع/قید قبل از تصمیم مدل. مدل و accessor معادل ستون فرض نشود.
- MIG-006/007: نگاشت PK عددی/UUID و morph alias/FQCN؛ بررسی یکتایی و همه ارجاعات، reply_id و matchable. رکورد نامعتبر قرنطینه با دلیل و شمارش، نه حذف خاموش.
- MIG-008: واحد پول (ریال/تومان)، scale و rounding مصوب، مقادیر رشته/float/decimal؛ مبلغ اصلی و تبدیل ثبت شوند.
- MIG-009/010: soft delete، cascade، FK و داده یتیم؛ حفظ تاریخچه مالی، عدم پاکسازی خودکار پیش از تأیید.
- MIG-011: نگاشت enum رقابت، approval، proposal و نتیجه؛ حالت ناشناخته به حالت معتبر حدس زده نشود.
- MIG-012/013: فایل خصوصی، اعتبارنامه و migration زمان‌بندی‌شده؛ کپی پیش از حذف، کنترل checksum، توقف خودکار اجرای فرمان‌های قدیمی در برنامه cutover مصوب.

گزارش کیفیت پیشنهادی برای هر batch: source_count، target_count، transformed_count، rejected_count، duplicate_count، orphan_count، checksum/version و زمان snapshot. معیار شمارش: source_count = target_count (معادل رکورد منبع، قبل از ادغام) + excluded_count مصوب + rejected_count؛ در ادغام/تفکیک رابطه نگاشت باید توضیح دهد. مقادیر پولی و رکوردهای reject مالی/هویتی حل‌نشده مانع تأیید هستند.

## ۴. تطبیق مالی مستقل

منبع حقیقت فعلی چندگانه است: users.wallet، giftWallet در meta، wallet_transactions، frozen_assets، orders/orderables، financials و site_earn_log. جمع تراکنش‌ها الزاماً برابر مانده فعلی نیست؛ نقص‌های ثبت در FINANCIAL-FLOWS §12 و RISK-021 ثبت شده‌اند. بازسازی کورکورانه مانده از یک جدول ممنوع است.

| کنترل | روش پیشنهادی |
|---|---|
| مانده | snapshot کیف پول اصلی و هدیه به تفکیک کاربر و تطبیق با ledger، اختلاف تاریخی جداگانه با تایید مالی |
| سفارش | شمارش و مجموع بر حسب status/نوع/driver، تفکیک سهم wallet/gateway/gift و تخفیف؛ تطبیق wallet_used/wallet_share |
| دارایی مسدود | نوع و status، AS_ENTER/AS_AWARD/CANCELLATION_PRICE و درخواست برداشت؛ مبلغ/مالک/هدف |
| درآمد و جایزه | مجموع SiteEarn و ردیف Financial، جایزه پرداخت‌شده/پرداخت‌نشده و برگشت |
| برداشت | درخواست باز، تأیید و رسید واقعی بانکی در صورت دسترسی مجاز؛ وضعیت DB به تنهایی رسید نیست |
| تراکنش در جریان | فهرست سفارش/برداشت و callback در انتظار؛ سیاست پایان/توقف یا هدایت کنترل‌شده؛ کلید idempotency و مالک عملیات |

تفاوت تاریخی منبع باید مستند و با مسئول مالی تعیین تکلیف شود؛ داده مقصد نباید اختلاف اضافه ایجاد کند. معیار دروازه انتشار: اختلاف جدید مالی صفر و هیچ اختلاف حل‌نشده‌ای در مانده‌های قابل استفاده/تعهدات در جریان باقی نماند؛ تأیید کتبی مسئول مالی. هیچ مبلغ واقعی در این سند محاسبه نشده است.

## ۵. انتقال فایل

دیسک‌های public/private/local/assets و S3 تعریف‌شده، اما محل واقعی ذخیره نامعلوم است. فهرست فایل با شناسه مالک و نوع ارتباط، source path/disk، اندازه، hash، target path/disk، وضعیت کپی و کنترل دسترسی تهیه شود. رسانه‌های چت با JSON original/preview و فایل‌های یتیم جدا بررسی شوند. پیوست تیکت و مدارک هویتی نیازمند تصمیم طبقه‌بندی خصوصی هستند؛ نگاشت URL عمومی نباید مجوز دسترسی را تضعیف کند. فایل عمومی محتوایی با مسیر قدیم یا redirect مصوب و محتوای خصوصی فقط از مسیر مجاز. انتقال به صورت copy، بررسی hash/اندازه و اتصال رکورد و آزمون مالک/غیرمالک، سپس تصمیم حذف نسخه مبدأ پس از پنجره بازگشت. migration قدیمی انتقال چت down ندارد؛ rollback آن با نسخه پشتیبان مستقل تعریف می‌شود، نه اجرای down.

## ۶. پشتیبان‌گیری و بازیابی

| دارایی | پوشش پیشنهادی |
|---|---|
| DB | snapshot سازگار، metadata schema و log تغییرات در صورت نیاز و قابلیت موتور؛ رمزنگاری و کنترل دسترسی |
| رسانه | public/private و object storage فعال؛ manifest هم‌زمان با DB یا watermark مشخص |
| پیکربندی | نسخه کد، build artifact، config غیرمحرمانه و نسخه مرجع اسرار در vault مجاز؛ عدم کپی secret به سند |
| آزمون restore | بازگردانی در محیط ایزوله، کنترل integrity، ورود آزمایشی، شمارش و reconciliation مالی/فایل؛ ثبت مدت و نتیجه |
| نگهداری | دوره، تعداد نسخه، محل مستقل و سیاست حذف طبق RPO/RTO و نیاز کسب‌وکار مصوب |

RPO (حداکثر از دست رفتن داده قابل قبول) و RTO (حداکثر زمان بازیابی قابل قبول) هنوز تعیین نشده؛ هیچ ادعایی درباره backup موجود یا توان بازیابی تولید نمی‌شود.

## ۷. مراحل پیشنهادی cutover و دروازه‌ها

| گام | فعالیت پیشنهادی | معیار عبور |
|---|---|---|
| G0 | دریافت مجوز read-only، schema و آمار پالایش‌شده، مالک تصمیم، دامنه انتقال | منبع/نسخه و محدوده تأیید |
| G1 | تعریف مدل مقصد و mapping، سیاست حفظ/حذف و واحد پول، قرارداد API/URL | نگاشت تصویب شده و پوشش کامل منابع |
| G2 | restore snapshot در محیط ایزوله، اجرای آزمایشی import بدون provider واقعی | backup قابل بازیابی، داده‌های محرمانه محافظت شده |
| G3 | rehearsal و تطبیق DB/فایل/مالی/رقابت؛ سنجش مدت و بار | اختلاف حیاتی حل شده، smoke و آزمون دسترسی پاس |
| G4 | برنامه توقف نوشتن یا delta sync، watermark و صف/callback در جریان؛ اطلاع‌رسانی | زمان توقف و مسئول go/no-go و rollback مصوب |
| G5 | snapshot نهایی، انتقال/تطبیق دلتا، جلوگیری از دو نویسنده و اجرای دو scheduler | توازن و وضعیت‌های حیاتی و فایل تأیید |
| G6 | انتشار کنترل‌شده و smoke test؛ مشاهده خطا/queue/provider | تأیید مسئول فنی، مالی و مالک محصول |
| G7 | پایش پس از انتشار و نگهداری منبع read-only تا پایان پنجره بازگشت | دوره تثبیت و sign-off؛ پاکسازی فقط پس از مجوز |

انتخاب توقف نوشتن در پنجره مصوب در برابر pre-copy + delta نهایی به حجم و SLA وابسته است؛ پیش‌کپی فقط با اثبات مرز سازگار و freeze نهایی نامزد ترجیحی است. اجرای هم‌زمان دو نسخه نویسنده خصوصاً در مالی/رقابت پذیرفته نیست مگر قرارداد یکپارچگی و reconciliation مصوب داشته باشد. هیچ زمان توقف یا حجم فرض نشده است.

## ۸. طرح بازگشت (Rollback)

- قبل از تغییر مسیر ترافیک: توقف فرآیند مقصد و حفظ منبع؛ علت و snapshot ثبت شود.
- پس از تغییر مسیر ولی قبل از پذیرش نوشتن جدید: بازگشت ترافیک فقط بعد از بررسی سازگاری و وضعیت queue/callback.
- بعد از ثبت نوشتن در مقصد: بازگشت ساده DB قدیم ممکن است داده مالی/نتیجه جدید را از بین ببرد. freeze هر دو نویسنده، استخراج delta و تطبیق، تصمیم مسئول مالی و فنی؛ مسیر بازگشت یا forward-fix بر اساس قرارداد مصوب.
- محرک no-go پیشنهادی: اختلاف مالی حل‌نشده، از دست رفتن داده/فایل حیاتی، شکست مجوز/ورود یا گردش رقابت، عدم توان restore، یا خطای بحرانی در smoke. آستانه‌های عددی و زمان تصمیم باز است.
- از اجرای rollback مستقیم migration قدیم و بازپخش خودکار queue/provider جلوگیری شود.

## ۹. مسئولیت و شواهد
نقش‌های پیشنهادی: مالک محصول (دامنه و پذیرش)، DBA/فنی (schema/mapping)، مالی (مانده/تعهد)، امنیت (دسترسی و حفاظت)، عملیات (backup/restore/cutover). انتساب واقعی انجام نشده است. خروجی لازم: گزارش source schema، mapping نسخه‌دار، quality report، manifest فایل، صورت‌جلسه تطبیق مالی، نتیجه rehearsal/restore، runbook و sign-off. این مرحله تنها طرح و معیارها را ثبت می‌کند. هیچ backup، restore، query تولید، import یا migration اجرا نشده است.


## ۱۰. تکمیل طرح در مرحله 12.08

این نسخه ادامه سند مرحله 11 است و شناسه AT-RW-MIG-011 و 13 شناسه MIG قبلی را حفظ می‌کند. مبنای مقصد: [ARCHITECTURE.md](ARCHITECTURE.md)، [DATA-CONTRACTS.md](architecture/DATA-CONTRACTS.md) به ویژه CT-014، [ROADMAP.md](ROADMAP.md)، [BACKLOG.md](BACKLOG.md)، [WBS.md](WBS.md). معماری Laravel 13 و MySQL، یکپارچه ماژولار و 13 حوزه BC؛ schema فیزیکی مقصد هنوز طراحی/تصویب اجرایی نشده. نسخه جدید از migrationهای جدید مقصد استفاده می‌کند و تاریخچه 117 migration قدیمی را به صورت کور اجرا نمی‌کند. هیچ تغییری در مدل یا جدول واقعی اعمال نشده است.

| پیوست | خروجی 12.08 |
|---|---|
| [TABLE-MAPPING.md](migration/TABLE-MAPPING.md) | 87 شناسه TM، 11 DAT، مالک BC، موجودیت منطقی مقصد، داده/تبدیل ضروری، معیار پذیرش و شاهد خط فرهنگ داده؛ inventory جداگانه خارج از 87 |
| [FINANCIAL-RECONCILIATION.md](migration/FINANCIAL-RECONCILIATION.md) | 12 کنترل FC؛ opening balance، ledger و hold، تطبیق مستقل مانده اصلی/هدیه/سفارش/درآمد/برداشت و pending |
| [QUALITY-AND-FILES.md](migration/QUALITY-AND-FILES.md) | 9 بسته شاهد EV، 16 کنترل QC، lineage، dry-run/rehearsal، manifest فایل و امنیت |
| [CUTOVER-ROLLBACK.md](migration/CUTOVER-ROLLBACK.md) | 8 گیت G0…G7، 5 حالت RB، تداوم قابلیت‌های منتقل‌شده به R2، freeze/delta و مالکیت واحد نوشتن |
| [CONTROL-TRACEABILITY.md](migration/CONTROL-TRACEABILITY.md) | 13 MIG و 19 MG متناظر با WBS و معیارهای پذیرش؛ ردیابی موارد باز |

### ۱۰.۱ شرط‌های تصمیم اجرایی

- RG-04 پس از G0…G5 و قبل از go-live تکمیل می‌شود؛ شروع G5 نیازمند مجوز G4 و شواهد G0…G3 است. عبارت MG-017 در Backlog درباره «پس از RG-04» نیازمند تفسیر/تأیید در 12.09 است؛ اینجا برای جلوگیری از حلقه، مجوز G4 شرط شروع و تکمیل RG-04 شرط G6 در نظر گرفته شد. اسناد Backlog و ROADMAP تغییر نکردند.
- انتقال کامل فقط پس از تطبیق واقعی ساختار و همه فیلدهای منبع، مصوب شدن mapping/retention و قواعد مالی/رقابت، و اجرای rehearsal مجاز امکان‌پذیر است. پیش‌کپی با delta و freeze نهایی پیشنهاد مشروط است، نه انتخاب نهایی CDC/ابزار یا زمان توقف.
- R1 عملیاتی شامل همه داده‌های ضروری حتی سابقه قابلیت‌های R2 است. FR-009/032/047/051/114/116 و شرط بانکی FR-226/227 از ROADMAP محفوظ‌اند. اگر مسیر تداوم امن برای داده/کاربر فعال قابل تأیید نیست، cutover متوقف و دامنه/برآورد بازنگری شود.
- هیچ نقص حیاتی در حفظ داده، مجوز، توازن مالی، تعهدات یا restore قابل عبور نیست. QC/FC و گیت‌ها در این مرحله NOT-RUN هستند؛ معیار عددی SLA، RPO/RTO، throughput، downtime و lag باید با شواهد تعیین شوند. هیچ مدت یا ظرفیت تولید فرض نشده.
- نگهداری legacy read-only پس از cutover، جلوگیری از دو نویسنده، ثبت مرز اولین write مقصد و امکان تطبیق دلتا؛ پس از write مقصد بازگشت نیاز به تصمیم و شواهد مستقل دارد.

### ۱۰.۲ برآورد و مرز کار

19 کار MG از BACKLOG/WBS بدون تغییر: O=316، M=632، P=1523، E=727.8 نفرساعت؛ ذخیره 182 ساعت؛ برنامه 909.8 نفرساعت (حدود 113.7 نفرروز 8h). این مقدار effort مشروط کل مهاجرت R1 است، نه مدت توقف یا زمان پردازش انتقال. TX-015 مالک restore مستقل، TX-008 artifact deployment، MG-014 dry-run و MG-018 cutover داده، TX-021 تغییرات migration R2. از شمارش دوباره پرهیز شود. نبود شواهد واقعی باعث می‌شود WBS تغییر عددی نکند؛ بعد از G0/G1/G3 بر اساس schema/حجم/کیفیت/تعداد تمرین و قرارداد rollback بازنگری شود.

### ۱۰.۳ وضعیت خروج 12.08

طرح و کنترل ساختاری مستند تکمیل، اما قرارداد فیزیکی ستون مقصد و داده production هنوز نامعلوم؛ GAP-015، همه MIG-001…013، 46 DEC، 254 Q، 50 RISK و 16 GAP باز می‌مانند. هیچ دسترسی به DB تولید، query، backup، restore، import، تست، انتقال فایل، تغییر DNS یا deploy واقعی انجام نشده است. هیچ فایل اجرایی، WBS، SRS، ROADMAP، BACKLOG یا OPEN-QUESTIONS تغییر نکرده؛ تنها همین سند و پیوست‌های migration و گزارش مرحله در شاخه docs/rewrite-analysis. مرحله بعد **12.09 — FINAL-REVIEW.md**: بازبینی یکپارچگی و پوشش اسناد، ثبت تضاد/شکاف‌های باقی‌مانده و آمادگی پروپوزال مستقل کارفرما.

| نسخه | تاریخ | تغییر |
|---|---|---|
| 0.1.0 | 2026-12-04 | طرح اولیه مرحله 11 |
| 0.2.0 | 2026-12-04 | تکمیل نگاشت منطقی، پروتکل مالی و فایل، گیت/rollback و اتصال به WBS؛ اجرا و تصویب باز |
