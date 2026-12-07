# پروتکل تطبیق مالی مستقل و انتقال تعهدات

شناسه AT-RW-MIG-FIN-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md)، [DATA-MODEL.md](../DATA-MODEL.md)، [ARCHITECTURE.md](../ARCHITECTURE.md) §9، [DATA-CONTRACTS.md](../architecture/DATA-CONTRACTS.md) CT-003/004/006/014، [DECISIONS.md](../DECISIONS.md)، [TABLE-MAPPING.md](TABLE-MAPPING.md).
مالک کار آینده MG-008/015/017 و W-MG متناظر؛ TX-011 آزمون یکپارچگی مستقل از تطبیق داده قدیمی. وضعیت: پروتکل پیشنهادی، بدون داده واقعی، محاسبه مانده یا تأیید مالی. DEC-024…030، Q-240/241، RISK-043/044/045، MIG-008/009/011 همچنان باز.

## ۱. مرجع شواهد و منابع حقیقت

| منبع AS-IS | معنای مشاهده‌شده | خطر مهاجرت و تصمیم لازم |
|---|---|---|
| users.wallet | مانده اصلی مستقیم، unsignedBigInteger | snapshot مقدار خام؛ مانده opening پس از تأیید، نه حاصل جمع کور تراکنش‌ها |
| meta.giftWallet | value متن، در accessor به float خوانده می‌شود | تفکیک هدیه، precision و مقادیر نامعتبر؛ عدم تبدیل به قابل برداشت |
| wallet_transactions | CREDIT=0/DEBIT=1، decimal(15,2)، data شامل walletBalance | جهت و واحد مصوب؛ تاریخچه به عنوان شاهد؛ عدم replay |
| orders | real_amount و payed متفاوت، status 0/1/2/3 (ناموفق/در انتظار/تأیید/بازپرداخت طبق سند)، driver و payment_id | وضعیت خام و معنای business جدا؛ مبلغ موفق صرفاً از status یا عنوان گزارش استنتاج نشود |
| orders.wallet_used / wallet_share | کد نوشتن wallet_used در برابر migration wallet_share؛ شمارنده‌ها نیز متفاوت | وجود و معنای هر ستون و داده واقعی؛ عدم جمع یا جایگزینی خودکار دو ستون |
| orders.gift_withdraw | سهم هدیه؛ در پرداخت کامل کیف ممکن است در payed هم منعکس شده باشد | تفکیک منبع وجه و جلوگیری از دوباره‌شماری |
| orderables / payed_for | دو شکل رابطه محصول | resolve نوع/شناسه، تطبیق fulfillment موجود مستقل از receipt |
| frozen_assets | نوع/status/amount رشته؛ ورودی، جایزه، لغو، برداشت و تخفیف | تفسیر hold فعال/آزاد/مصرف‌شده از شواهد، نه حدس بر اساس وجود ردیف |
| financials | ردیف morph از Observerها؛ actor جاری در بعضی انواع، نه لزوماً مالک | تاریخچه کمکی؛ مالک از رکورد مرجع؛ عدم جمع مجدد ledger |
| site_earn_log | float، کمیسیون رقابت آخرین ردیف را update می‌کند | درآمد تاریخی با lineage؛ درآمد خالص از مجموع payed استنتاج نشود |
| plans / discount / competition_discount_codes / options | مبلغ/مدت/سقف/مصرف و تنظیمات؛ اختلاف schema تخفیف | snapshot حق فعال، مقدار مصرف و قواعد؛ عدم تمدید یا مصرف دوباره |
| Provider و اسناد بانکی | داده واقعی در دسترس تحلیل نبوده | تطبیق read-only مجاز receipt/settlement؛ status DB جای رسید واقعی نیست |

مطابق FINANCIAL-FLOWS §12، رفتار accessor Order ممکن است pending را هنگام خواندن failed کند و User::isVIP نیز write داشته باشد. استخراج فقط از snapshot/raw query ایزوله و مجاز؛ نه از اجرای accessor/Observer یا endpoint عملیاتی. هیچ credential، شماره کامل کارت/بانک، payload پرداخت یا داده فردی در GitHub ثبت نشود.

## ۲. مدل حسابداری مقصد و قرارداد تبدیل

- مدل پیشنهادی: حساب‌های مستقل اصلی/هدیه/تعهد یا projection و hold، journal متوازن و append-only، order/attempt/receipt و تاریخچه legacy با lineage. طرح دفتر در ARCHITECTURE پیشنهاد است و واحد حسابداری و chart of accounts نیاز به تأیید مالی دارد.
- هر مقدار خام همراه source field، نوع و واحد منبع، مقدار اصلی در مخزن داده محدود، نسخه تبدیل، rounding rule و مبلغ canonical نگهداری شود. decimal/string با parser دقیق و range check؛ NaN، متن نامعتبر، مقدار منفی غیرمجاز، overflow و scale ناشناخته quarantine. از float برای محاسبه جدید استفاده نشود. «تومان» نمایش رایج AS-IS است، واحد همه ستون‌ها اثبات نشده؛ تبدیل ریال/تومان بدون تصمیم DEC-024 ممنوع.
- یک opening batch مصوب در یک مرز زمانی و مرجع snapshot. برای هر حساب، مانده افتتاحیه و طرف مقابل حسابداری انتقال با chart مصوب ثبت شود؛ تاریخچه قدیمی به صورت read-only/legacy reference یا journal تاریخی طبق تصمیم، اما **نباید هم opening و هم replay تاریخچه اثر پولی مضاعف بگذارند**.
- hold مستقل از available balance است؛ تعیین اینکه در منبع وجه قبلاً کسر شده یا در مانده لحاظ شده ضروری است. مبلغ مسدود را کورکورانه از wallet کم یا به آن اضافه نکنید. hold بدون مالک/هدف/وضعیت معتبر مانع پذیرش تعهد متاثر.
- هر entry و receipt دارای business key scoped و source lineage یکتا. correction/reversal با پیوند رکورد اصلی، نه overwrite یا حذف تاریخچه. پرداخت و رتبه و جایزه صرفاً import وضعیت و شواهد، نه فراخوانی use case ایجاد/توزیع.

## ۳. کاتالوگ تطبیق پیشنهادی (12 کنترل)

| شناسه | کنترل | مخرج و روش | شرط عبور |
|---|---|---|---|
| FC-001 | اعتبار واحد و تبدیل | هر فیلد پولی در TM، raw و canonical، تعداد نامعتبر و rounding delta | همه واحد/precision/rounding مصوب؛ هیچ مقدار حیاتی نامعتبر حل‌نشده |
| FC-002 | حساب اصلی | هر user ID نگاشت‌شده؛ مانده خام، opening و projection، status/soft-delete | اختلاف جدید برای هر حساب صفر؛ اختلاف تاریخی مستند و تأیید مالی |
| FC-003 | هدیه | هر meta giftWallet؛ نبود/تکرار/نوع کلید، مالک و قابلیت مصرف/برداشت | تطبیق مستقل هدیه؛ عدم ادغام با اصلی یا اعطای حق برداشت ناخواسته |
| FC-004 | سابقه تراکنش | user و نوع CREDIT/DEBIT، تعداد و مجموع canonical، linkage و walletBalance تاریخی | تاریخچه و جهت محفوظ؛ discrepancy تاریخی جدا؛ بدون replay |
| FC-005 | سفارش و تخصیص | status/driver/product، real_amount/payed، gift/used/share و orderables؛ قرارداد هر روش | هر order دارای mapping/تخصیص معتبر؛ مجموع‌ها مطابق معنای مصوب، نه فرمول واحد برای همه driverها |
| FC-006 | receipt/fulfillment | provider + شناسه مرجع، amount/currency، سفارش و محصول؛ وضعیت واقعی verify مجاز | receipt یکتا در scope مصوب؛ paid-but-unfulfilled جدا؛ عدم تحویل مجدد |
| FC-007 | hold | مالک/هدف/رقابت/type/status؛ ورودی، جایزه، وثیقه، برداشت/تخفیف | تعهد باز و آزادشده قابل تطبیق؛ نه آزادسازی/پرداخت دوباره |
| FC-008 | برداشت | درخواست باز/رد/لغو/تسویه و evidence واقعی بانک؛ مسیر قدیمی as_wallet | هر درخواست مالک و تصمیم روشن؛ status تأیید به تنهایی سند انتقال نیست |
| FC-009 | جایزه و بازپرداخت | نتیجه/placement و award intent، refund/cancel/withdraw؛ سهم منابع و وضعیت | پرداخت‌شده دوباره پرداخت نشود؛ تعهد حل‌نشده مانع cutover |
| FC-010 | درآمد | site_earn_log به تفکیک type و دوره، financials و order refs | حفظ مخرج و معنا؛ عدم شمارش سفارش به عنوان درآمد خالص یا جمع منابع هم‌پوشان |
| FC-011 | اشتراک و تخفیف | plan version/مدت، VIP/meta و حق فعال در snapshot، مصرف/باقیمانده کد | عدم تمدید/مصرف خودکار، حقوق فعال یا مسیر تداوم مصوب |
| FC-012 | توازن و دلتا | هر journal در واحد مصوب، حساب‌ها و holds و receipts، snapshot و delta تا cutover | توازن هر entry و عدم اختلاف جدید، اختلاف قابل‌استفاده/تعهد حل‌نشده صفر، sign-off مالی |

در FC-002/003: delta_new = target_opening - approved_source_balance (در واحد canonical و snapshot یکسان)، برای هر حساب صفر. اختلاف historical = approved_source_balance - reconstructed_legacy_balance فقط وقتی بازسازی legacy با شواهد ممکن است؛ مقدار نامعلوم به صفر فرض نشود. مجموع گروهی نیز کنترل شود، اما تهاتر اختلاف دو حساب مجاز نیست. در FC-012، مجموع debit و credit هر journal متوازن در واحد مصوب؛ اگر sign convention دیگری تصویب شود معادل آن. آزمون توازن به تنهایی صحت مانده، وضعیت پرداخت یا تحقق جایزه را اثبات نمی‌کند.

## ۴. تعیین تکلیف گردش در جریان

| حالت | رفتار پیشنهادی پیش از انتقال | رفتار مقصد و معیار |
|---|---|---|
| سفارش pending بدون receipt معتبر | freeze ایجاد سفارش جدید؛ ثبت attempt/expiry و سهم رزروشده | نگهداری pending یا انقضا/بازگشت طبق تصمیم مالی؛ نه فرض پرداخت یا refund |
| پرداخت بیرونی موفق، ثبت محلی نامعلوم | استعلام read-only مجاز و ثبت receipt و نتیجه reconcile | exception/paid-but-unfulfilled با یک مالک؛ تصمیم fulfil/refund پس از تأیید |
| پرداخت تایید و محصول تحویل شده | ثبت شواهد سفارش و محصول/entry/entitlement | وارد کردن تاریخچه/وضعیت، عدم dispatch fulfillment |
| callback دیررس یا تکراری | قرارداد ingress و ledger of received messages، کلید provider/ref؛ مسیر قابل بازیابی | verify و dedup تحت یک writer مصوب؛ هیچ ack موفق پیش از ثبت پایدار |
| hold و جایزه در انتظار | تطبیق مانده و وضعیت مسابقه/نتیجه و سوابق release/capture | انتقال obligation و کلید یکتا؛ اثر جدید تنها از تصمیم واقعی پس از cutover |
| برداشت در جریان | بررسی درخواست و evidence بانکی مجاز؛ توقف تایید جدید هنگام freeze | یک مالک ادامه؛ نتیجه نامعلوم exception، نه دوباره ارسال دستور بانک |
| بازپرداخت در جریان | بررسی درخواست و receipt خروجی و منبع اصلی وجه | انتقال intent/receipt و reconciliation؛ عدم بازپرداخت کل payed بدون قرارداد سهم |
| VIP/تخفیف | snapshot حق/انقضا و رزرو/مصرف کد | حفظ entitlement؛ زمان انقضا بر اساس UTC و قواعد مصوب؛ عدم تمدید خودکار |

هیچ پاسخ موفقیت callback یا انتقال به مشتری در زمان freeze بدون ثبت معتبر داده نشود. اگر صف قابل اعتماد و قرارداد provider برای buffering موجود نباشد، cutover تا تعیین تکلیف pending و رفتار retry به تعویق افتد. URL callback قدیم/جدید با قرارداد DEC-025/037، endpoint امن و مسیر بازگشت مصوب؛ دو writer و replay blind ممنوع.

## ۵. گزارش شواهد و تصمیم

رکورد گزارش کنترل FC: run_id، schema/mapping/version، snapshot/watermark، scope و canonical unit، source_count/value، target_count/value، historical discrepancy و new discrepancy جدا، excluded/quarantined، reference به شواهد محدود، وضعیت PASS/FAIL/BLOCKED/NOT-RUN، مالک و امضا/زمان. هیچ نمونه مبلغ واقعی در این سند نیست. در صورت وجود اختلاف تاریخی مستند، مسئول مالی باید مقدار تاییدشده و دلیل/مسیر اصلاح یا محدودسازی را تصویب کند؛ اختلاف قابل استفاده یا تعهد حل‌نشده و هر اختلاف جدید no-go. فنی/DBA صحت تبدیل، QA تکرارپذیری، عملیات snapshot/delta و مسئول مالی مانده/تعهد را جداگانه تایید کنند.

G3 تطبیق rehearsal، G5 تطبیق نهایی، G6 smoke مالی بدون تراکنش واقعی مگر مجوز مستقل، G7 تطبیق پس از انتشار و بررسی دلتا در صورت rollback. FC-001…012 اکنون همگی NOT-RUN. برآورد MG-008/015/017 فقط برنامه WBS و تا شواهد داده/provider قابل بازنگری است.
