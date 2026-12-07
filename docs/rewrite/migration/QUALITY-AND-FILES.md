# طرح کیفیت داده، اجرای آزمایشی و انتقال فایل

شناسه AT-RW-MIG-QA-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [MIGRATION-PLAN.md](../MIGRATION-PLAN.md)، [TABLE-MAPPING.md](TABLE-MAPPING.md)، [FINANCIAL-RECONCILIATION.md](FINANCIAL-RECONCILIATION.md)، [FILE-STORAGE.md](../FILE-STORAGE.md)، [NON-FUNCTIONAL-REQUIREMENTS.md](../NON-FUNCTIONAL-REQUIREMENTS.md)، [DATA-CONTRACTS.md](../architecture/DATA-CONTRACTS.md).
تمام اقدامات آینده و مشروط به مجوز؛ وضعیت همه کنترل‌ها NOT-RUN. مالک MG-001…015؛ TX-015 آزمون مستقل restore، TX-010/011/014 آزمون امنیت، مالی/رقابت و سازگاری برنامه؛ عدم دوباره‌شماری. DEC-040/041/043 و Q-239/242…245/248 باز.

## ۱. بسته شاهد G0 و قرارداد G1

| شاهد | جزئیات لازم | حفاظت/مسئول پیشنهادی |
|---|---|---|
| EV-001 | نسخه commit و محیط، DB engine/version، timezone، collation، تنظیمات ضروری پالایش‌شده، فهرست migrationهای اجراشده | DBA/عملیات؛ بدون کلید/connection string |
| EV-002 | schema واقعی همه جداول و ستون‌ها، نوع، default/null، PK/unique/FK/index، views/triggers در صورت وجود و drift نسبت به 117 migration | DBA؛ ساختار بدون داده شخصی |
| EV-003 | شمارش دقیق/تقریبی با روش مشخص، حجم DB و فایل، نرخ تغییر، null/duplicate/orphan و وضعیت‌های نامعتبر به صورت تجمیعی | DBA؛ اجرا فقط مجاز و با محدودیت بار |
| EV-004 | فهرست morph aliases/FQCN، کلیدهای meta/options/JSON، انواع شناسه و enum واقعی، وابستگی‌های بین جدول | فنی/DBA؛ مقادیر حساس فقط در محل محدود |
| EV-005 | سیاست طبقه‌بندی، retention، account linking/recovery، نقش مؤثر، مالک داده و استثناها؛ provider و قرارداد API/URL | محصول/امنیت/مالی؛ تأیید مالک |
| EV-006 | manifest فایل‌ها و disk فعال، symlink/CDN/bucket در صورت وجود؛ شمارش/حجم/فایل یتیم و وضعیت migration چت | عملیات؛ عدم نشر path خصوصی یا URL امضاشده |
| EV-007 | وضعیت رقابت فعال، سفارش/برداشت/hold و callback pending، اشتراک فعال و ledger baseline | مالی/محصول؛ آمار و شاهد محدود |
| EV-008 | مدل مقصد و mapping ستون/کلید با version/hash، سیاست disposition، identity map و آزمون‌های AC/NFR مرتبط | فنی/DBA؛ G1 مصوب |
| EV-009 | backup سازگار DB/فایل، artifact و config مرجع، restore proof و RPO/RTO هدف | عملیات/امنیت؛ رمزنگاری و محل مستقل |

نمونه داده فقط در محیط ایزوله مجاز و حداقلی؛ اگر نیاز به نمونه واقعی است، کنترل masking و حفظ روابط، uniqueness و معنای مالی ضروری است. داده خام، secrets، credential، شماره تماس/بانک و فایل واقعی در مستندات GitHub ممنوع. تحلیل ایستا و شمارش 87 جدول شاهد EV-002 واقعی نیستند.

## ۲. روش مهاجرت تکرارپذیر و ترتیب پیشنهادی

- مقصد schema جدید نسخه‌دار؛ import با ابزار اختصاصی مجاز (طرح، نه کد) و اتصال read-only به snapshot منبع. import mode جدا از گردش application: عدم dispatch event/observer دارای اثر تجاری، اعلان، ایمیل، SMS، پرداخت، رتبه، جایزه، تمدید و schedule. کنترل قیود و validation لازم همچنان برقرار؛ bypass کلی policy یا DB constraints دائمی مجاز نیست.
- برای هر run، run_id، schema hash، mapping version، snapshot_id/watermark، batch range، checksum و owner ثبت شود. کلید lineage شامل source namespace/table/type/PK و target entity/id؛ برای pivot بدون PK واقعی ترکیب یکتای مصوب؛ برای merge/split جدول پیوند چندگانه. تکرار روی همان snapshot و mapping نباید رکورد یا اثر مضاعف بسازد؛ اگر mapping یا snapshot عوض شد delta/rebuild مصوب و تاریخچه run مستقل.
- مرحله staging امن: raw snapshot غیرقابل‌تغییر، normalize/validate، identity map، import domain، verify، quarantine. رکورد ناقص با reason و severity، منبع و رابطه موردنیاز، owner و resolution؛ نه drop خاموش. تراکنش کوتاه/بچ با checkpoint اتمیک و امکان resume؛ rollback batch بدون حذف شواهد.
- ترتیب واقعی بعد از schema/FK و morph تعیین شود. پیشنهاد wave: (1) جغرافیا/کاتالوگ/دسته و role catalog؛ (2) حساب/هویت/guest/grant و رابطه بازی؛ (3) رقابت/revision/entry/invite/delegation؛ (4) گروه/هفته/بازی/نتیجه/مهلت؛ (5) رتبه/مدال و مالی به ترتیب وابستگی واقعی، plan/discount reference ممکن است در wave 1 لازم باشد؛ (6) اجتماع/محتوا/رسانه/چت/تیکت/شکایت و relation؛ (7) meta/options به مالک موضوعی در wave مربوط، اعلان/تاریخچه/audit و projection. ارجاعات چرخه‌ای با تخصیص ID اولیه و تکمیل رابطه در pass دوم طبق قرارداد، نه خاموش کردن بی‌قید FK. ترتیب فیزیکی مالی و داده مرجع پس از تصویب G1.
- cache/session/token/OTP/failed jobs و queue قدیمی به صورت فعال منتقل نشوند؛ نشست جدید و مسیر بازیابی/اتصال حساب قدیمی طراحی شود. داده تاریخی موقت فقط با retention و مجوز؛ فایل آزمایشی یا orphan خودکار پاک نشود. R2 scope داده را محدود نمی‌کند؛ رکورد قدیمی به archive/read-only یا مسیر تداوم مصوب، نه داده غیرقابل‌دسترسی بی‌دلیل.
- G2 dry-run، G3 rehearsal، G5 final/delta همگی همان نسخه ابزار/نگاشت آزموده‌شده یا نسخه جدید دارای rehearsal. ثبت تفاوت هر run، مدت و حجم/throughput واقعی، خطای تکرارپذیری و ظرفیت. هیچ batch size یا تعداد worker از قبل فرض نشده.

## ۳. کاتالوگ کنترل کیفیت و پذیرش (16 کنترل)

| شناسه | کنترل | معیار پیشنهادی و شاهد | دروازه |
|---|---|---|---|
| QC-001 | پوشش schema | همه جدول/ستون/کلید واقعی disposition، 87 TM اولیه و موارد تازه، no silent omission | G0/G1 |
| QC-002 | lineage و identity map | هر رکورد منبع در یک وضعیت نهایی مشخص، mapping unique در namespace، merge/split با دلیل | G1/G2/G3/G5 |
| QC-003 | شمارش | شمارش معادل رکورد منبع، migrated/archived/excluded-approved/quarantined بدون هم‌پوشانی؛ مخرج merge/split توضیح داده شود | G2/G3/G5 |
| QC-004 | قیود | FK/typed morph/unique و orphan، null/PK و مقادیر نامعتبر؛ هیچ ارجاع حیاتی حل‌نشده | G2/G3/G5 |
| QC-005 | تبدیل فیلد | type/scale/range/default/enum/JSON/UTC طبق mapping مصوب؛ ناشناخته quarantine | G2/G3/G5 |
| QC-006 | مجوز و هویت | ماتریس نقش/تفویض/بان، حساب قدیم/حساب بازیابی، منع ارتقا و OTP/token قدیم | G3/G6 |
| QC-007 | رقابت | roster/capacity، قالب/براکت/مرحله، proposal/deadline، result/placement/approval و اعتراض؛ بدون قرعه یا نتیجه جدید | G3/G5/G6 |
| QC-008 | مالی | FC-001…012 و امضای مالی؛ هیچ اختلاف جدید و تعهد حل‌نشده | G3/G5/G6/G7 |
| QC-009 | محتوای اجتماعی | رابطه پست/نظر/repost/بلاک و visibility، حفظ داده R2 و گزارش‌ها | G3/G5 |
| QC-010 | چت/تیکت | عضویت، ترتیب/receipt/reply، مالک پرونده و پیوست خصوصی؛ non-member denied | G3/G5/G6 |
| QC-011 | فایل و لینک | manifest، اندازه/hash، مالک/مرجع، دسترسی عمومی/خصوصی و redirect مجاز | G2/G3/G5/G6 |
| QC-012 | عدم side effect | هیچ ارسال پیام/پرداخت/رتبه/جایزه/تمدید یا event تجاری جدید در import؛ شاهد adapter و outbox | G2/G3/G5 |
| QC-013 | idempotency/resume | دو اجرای همان snapshot یا restart پس از failure، lineage و aggregate hash بدون اثر اضافه | G2/G3 |
| QC-014 | restore و rollback | DB+فایل و metadata سازگار، restore مستقل، اندازه‌گیری RTO/RPO واقعی در rehearsal و دلتا پس از write | G2/G3/G4 |
| QC-015 | زمان/بار/دلتا | سنجش مدت و throughput، ظرفیت staging، حداکثر lag و reconciliation بر اساس پنجره مصوب | G3/G4/G5 |
| QC-016 | پذیرش و نظارت | smoke سفرهای R1، queue/provider، error/alert و تطبیق پس از cutover، sign-off مالکان | G6/G7 |

QC-003: N_source = N_migrated_equivalent + N_archived_equivalent + N_excluded_approved + N_quarantined، به شرط طبقه‌بندی بدون هم‌پوشانی. duplicate/orphan شاخص کیفیت‌اند، نه الزاماً جمع جداگانه؛ merge/split با lineage توضیح داده شود، نه برابری ساده target row count. اختلاف مجاز غیرحیاتی تنها پس از تصویب استثنا و اثر؛ شمارش هدف در نبود داده نامعلوم. گزارش run شامل counts، hash الگوریتم/encoding/sort ثابت برای محتوای canonical، زمان، scope و نسخه، خطاها، disposition و امضای مسئول. hash منبع raw و مقصد transform شده لزوماً برابر نیستند؛ projection معادل مصوب برای مقایسه داده تبدیل‌شده. هر QC با PASS/FAIL/BLOCKED/NOT-RUN و شواهد محدود ثبت شود.

## ۴. پروتکل فایل و رسانه

[FILE-STORAGE.md](../FILE-STORAGE.md) AS-IS: رسانه عمومی، تیکت روی public، چت جدید private و دریافت با chat.media، فایل خصوصی کاربر با مالک/مدیر؛ migration 2026-11-14 فایل عمومی چت را پس از کپی حذف می‌کند و down بازگردانی ندارد. وضعیت اجرای واقعی، S3/CDN و فایل یتیم اثبات نشده است.

| نوع | مقصد پیشنهادی | معیار |
|---|---|---|
| رسانه عمومی بازی/رقابت/وبلاگ/صفحه | public asset با URL/alias مصوب و visibility مطابق entity | checksum original/crop و دسترسی محتوای منتشر |
| تیکت/شکایت | private asset با case policy | مالک/اپراتور مجاز؛ URL عمومی قدیمی نباید دسترسی خصوصی بدهد |
| چت | private asset با عضویت واقعی | original/preview و message UUID، غیرعضو رد |
| مدارک/فایل کاربر | private restricted، دانلود با policy و audit | فقط مالک/بازبین مجاز؛ عدم افشای مسیر |
| trash/test upload و orphan | quarantine یا archive محدود؛ حذف تنها پس از تصویب | نبود reference و دلیل و retention؛ هیچ publish خودکار |

Manifest پیشنهادی: file_id/source disk/object key در سامانه محدود، entity_type/id و مالک/عضویت، visibility، bytes، sha256، نسخه snapshot/watermark، مقصد immutable key، status (found/copied/verified/missing/quarantined)، policy و کنترل reference، original/preview relation، خطا و مسئول. برای مسیرهای حساس فقط reference غیرقابل‌حدس در گزارش منتشر شود؛ signed URL/token و path خصوصی در سند قرار نگیرد.

ترتیب: کشف مرجع DB و فایل (هر دو سمت public/private قدیم) → snapshot/copy به مقصد ایزوله → hash/size read-back → بازنویسی رابطه و URL با ID map و policy → کنترل مالک/غیرمالک → ثبت manifest → حفظ منبع در پنجره بازگشت → حذف/بایگانی فقط با مجوز و retention. symlink/path traversal و collision نام کنترل شود؛ rename یا overwrite کور ممنوع. در صورت فقدان فایل لازم، recover از backup مجاز یا quarantine با no-go حسب اهمیت؛ placeholder مجاز تنها با تصمیم محصول. رسانه تغییرکرده بعد از snapshot با delta manifest و watermark؛ DB و فایل با مرز زمانی سازگار. عدم اجرای down migration قدیمی.

## ۵. آزمون‌های اجرای آزمایشی و گزارش

G2: restore واقعی فقط بعد از تأیید جداسازی محیط؛ بدون کلید تولید، provider fake/sandbox و deny egress حساس؛ import روی snapshot مجاز و تکرار/وقفه مصنوعی، کنترل QC-001…005/011…014. G3: rehearsal کامل با داده پالایش‌شده نماینده یا snapshot محدود مجاز، تمام QC قابل اعمال و FC؛ ثبت مدت، حجم، failure/restart و recovery؛ بررسی قابلیت تداوم FRهای R2. G5: نهایی‌سازی با watermark و backup، QC/FC نهایی و no-go در مغایرت حیاتی. G6/G7: smoke و مقایسه بعد از تغییر مسیر و write مجاز، بدون تراکنش واقعی مگر مجوز مستقل.

مدرک پیشنهادی: run manifest، mapping approval، source/target counts و گزارش استثنا، FC statement، file manifest، test/evidence IDs، restore/rollback timing، go/no-go و sign-off. تمام 9 EV و 16 QC در این مرحله صرفاً قالب/معیار هستند؛ هیچ شاهد واقعی جمع نشده، هیچ query یا تست یا backup/restore اجرا نشده است.
