# طرح تغییر مسیر، تداوم خدمت و بازگشت (Cutover & Rollback)

شناسه AT-RW-MIG-CUT-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [MIGRATION-PLAN.md](../MIGRATION-PLAN.md)، [ROADMAP.md](../ROADMAP.md) RG-00…07 و §7.1، [DELIVERY-OPERATIONS.md](../architecture/DELIVERY-OPERATIONS.md)، [QUALITY-AND-FILES.md](QUALITY-AND-FILES.md)، [FINANCIAL-RECONCILIATION.md](FINANCIAL-RECONCILIATION.md).
این runbook طراحی پیشنهادی است، نه دستور قابل اجرای تولید. هیچ دسترسی، freeze، تغییر DNS، callback، queue، backup، migration یا استقرار واقعی انجام نشده است. زمان‌ها، مالک‌ها، RPO/RTO، میزان توقف و قرارداد provider باز هستند.

## ۱. گزینه‌ها و معیار انتخاب

| گزینه | نحوه کار | مزیت/قید |
|---|---|---|
| توقف نوشتن و انتقال نهایی | نسخه قدیم نویسنده تا freeze؛ snapshot/delta کنترل‌شده؛ مقصد نویسنده فقط پس از go | ساده‌تر برای حفظ صحت مالی؛ توقف باید در rehearsal اندازه‌گیری و تصویب شود |
| pre-copy + delta نهایی | پیش‌کپی read-only، رهگیری تغییرات و حذف‌ها با مرز سازگار، freeze نهایی و تطبیق | پنجره توقف ممکن است کمتر باشد؛ نیاز به watermark معتبر، پوشش تمام writerها، تغییرات فایل و کنترل lag |
| rollout محدود با مالکیت جدا | کاربران/رقابت‌ها یا دامنه پایلوت مستقل و یک نویسنده برای هر aggregate؛ سیاست جدا برای وجوه مشترک | فقط با طراحی و تصویب خاص؛ دو نویسنده روی حساب/رقابت مشترک ممنوع |

پیشنهاد اولیه: پیش‌کپی و freeze نهایی در صورت امکان و اثبات سازگاری snapshot/delta؛ اگر حجم و پنجره اجازه دهد توقف نوشتن و انتقال کامل ساده‌تر است. CDC یا replication خاص انتخاب نشده؛ updated_at به تنهایی برای ثبت حذف‌ها، تغییرات pivot، write accessor و تغییر فایل‌ها کافی فرض نشود. انتخاب بر اساس اندازه‌گیری G3، قرارداد provider و SLA/RPO/RTO در G4؛ عدم امکان حفظ تعهدات یا پذیرش پنجره توقف = no-go، نه کاهش کنترل.

## ۲. تداوم خدمت در برش R1

| مورد | بررسی پیش از انتشار | شرط |
|---|---|---|
| FR-009 ورود اجتماعی | حساب‌های وابسته و مسیر linking/recovery | ورود موجود با مسیر امن مصوب؛ در صورت عدم امکان، انتقال قابلیت به R1 یا تعویق cutover |
| FR-032 آرشیو گفتگو | وضعیت/عضویت/پیام و رفتار archiveAction | سابقه و دسترسی حفظ؛ عدم تبدیل آرشیو به حذف |
| FR-047 رقابت دستی/آزمایشی | داده/رقابت فعال و وابستگی مالی/رتبه | تعیین مصرف واقعی؛ عدم ایجاد پول/نتیجه جدید؛ مسیر مصوب تداوم |
| FR-051 دعوت ثبت‌نشده | دعوت pending و مالکیت شماره/OTP | حفظ رابطه/حق؛ مسیر امن پذیرش یا انتقال به R1 |
| FR-114 اعلان همگانی و عدم فعالیت | ارسال برنامه‌ریزی‌شده، consent و هزینه | توقف/تعیین مالک؛ اعلان تراکنشی R1 برقرار؛ بدون replay |
| FR-116 تعامل مقاله | نظر/امتیاز/روابط و URL | سابقه و مسیر خواندن مجاز؛ نه حذف داده |
| FR-226/227 بانکی | قرارداد provider و الزام فعالیت مالی | اگر ضروری، gate R1؛ عدم bypass و عدم عرضه مسیر متاثر بدون تأیید |
| FR-231/253 و سایر R2 | داده قدیمی مرتبط با نیازمندی تعریف‌نشده یا توسعه جدید | حفظ شاهد و disposition؛ scope داده مستقل از scope ساخت |

برای رقابت/سفارش/پیام/تیکت/اشتراک فعال، inventory و مالک تصمیم پیش از freeze؛ امکان پایان گردش در قدیم، انتقال وضعیت فعال یا تداوم محدود با یک نویسنده و دسترسی مصوب. هر استثنا با FR/DEC، مالک، deadline، اثر مالی/امنیتی و راه‌حل ثبت شود. تغییر برش انتشار از طریق ROADMAP و WBS نسخه‌دار؛ این سند تغییر دامنه نمی‌دهد.

## ۳. Runbook گیت‌دار

| گام | MG / TX مالک اصلی | فعالیت و شاهد لازم | مجوز عبور / توقف |
|---|---|---|---|
| G0 | MG-001 | EV-001…007، دسترسی read-only و inventory واقعی، تعیین scope و مالکان | DBA/محصول/امنیت؛ بدون مجوز/ساختار معتبر توقف |
| G1 | MG-002…013 | mapping نسخه‌دار، schema/ID/morph، سیاست مالی و retention، مدل فایل، پوشش 87 TM و کشف اضافه، fixture/AC | فنی/مالی/محصول؛ ناشناخته حیاتی یا mapping ناقص توقف |
| G2 | MG-003…014، TX-015 | restore ایزوله، fake provider، import dry-run، checksum، عدم side effect، تکرار/وقفه و بازاجرا | DBA/QA/عملیات؛ restore ناموفق یا محیط غیرایزوله توقف |
| G3 | MG-015، TX-009…014 | rehearsal کامل، QC/FC، عملکرد، مدت انتقال، تداوم حساب/رقابت/وجوه، شواهد امنیت | QA/DBA/مالی/امنیت؛ اختلاف حل‌نشده یا نقص مسدودکننده توقف |
| G4 | MG-016، TX-016 (بخش approval) | انتخاب freeze/delta، زمان توقف مصوب، اطلاع‌رسانی، یک writer، callback plan، معیار و مسئول rollback، backup و پنجره بازگشت | محصول/عملیات/مالی/فنی؛ go برای اجرای G5 فقط با sign-off |
| G5 | MG-017 | freeze و drain/ثبت عملیات جاری، snapshot/watermark نهایی، import/delta و تطبیق، کنترل writer و scheduler | DBA/مالی/عملیات؛ QC/FC نهایی و RG-04 کامل؛ هنوز مقصد برای write عمومی باز نشود |
| G6 | MG-018، TX-008 (artifact) | انتشار artifact آزموده‌شده، smoke/read و کنترل ingress، تأیید writer lease، بازگشایی مرحله‌ای عملیات و monitoring | فنی/مالی/محصول/عملیات؛ go/no-go و ثبت زمان اولین write |
| G7 | MG-019، TX-016 (تثبیت) | تطبیق پس از انتشار، نگهداری legacy read-only، rollback/delta در صورت نیاز، sign-off نهایی و نگهداری منبع | محصول/مالی/عملیات؛ پاکسازی فقط پس از پنجره مصوب و مجوز |

TX-008 staging/release/rollback artifact و MG-018 انتقال ترافیک/مالکیت داده و smoke داده واردشده؛ TX-015 restore مستقل و MG-014 dry-run؛ TX-009…014 پذیرش برنامه و MG-015 تطبیق داده. مرز effort همان BACKLOG/WBS. G5 بعد از مجوز G4 و قبل از go-live RG-04 تکمیل شود؛ عبارت «پس از RG-04» در MG-017 به معنای مجوز شروع cutover در G4 تفسیر می‌شود، نه وابستگی حلقوی به اتمام RG-04. این رفع ابهام در 12.09 باید با مالک برنامه تایید شود؛ Backlog تغییر نکرده است.

### ۳.۱ ترتیب عملیاتی پیشنهادی G4…G6

1. ثبت release ID، snapshot/mapping/schema version، مالک go/no-go و تماس اضطراری؛ pre-copy در صورت تصویب. تست restore، معیارهای QC/FC، ظرفیت و زمان تصمیم مطابق rehearsal.
2. اطلاع‌رسانی پنجره نگهداری مصوب؛ جلوگیری از ثبت سفارش/نتیجه/برداشت/ثبت‌نام و سایر writeهای جدید در scope. کنترل همه ورودی‌ها شامل web/API/Livewire، CLI، provider، worker، scheduler و مسیرهای نگهداری. صرف maintenance صفحه عمومی کافی نیست.
3. ثبت و drain عملیات مجاز در جریان یا انتقال به exception/صف پایدار طبق قرارداد. توقف پذیرش job جدید و worker/scheduler قدیم بعد از drain؛ ثبت job/receipt و وضعیت آخر. migration دوره‌ای legacy (از جمله migrate --force و انتقال چت) در پنجره کنترل‌شده غیرفعال شود؛ هرگز replay خودکار.
4. قفل/فنس نویسنده مبدأ، ثبت snapshot/watermark DB و فایل و backup آخر. verify همه writerها؛ در صورت عدم اطمینان no-go. callback ممکن است بعد از freeze برسد؛ ingress مستقل و ثبت پایدار با dedup/verify یا retry مصوب provider. هیچ ack موفق پیش از durability.
5. import/delta با mapping مصوب، تطبیق 87+ inventory واقعی و QC/FC، شمارش و manifest فایل؛ اگر خطا، توقف و ارزیابی، نه تغییر دستی مانده/نتیجه. destination write عمومی هنوز بسته.
6. deploy artifact آزموده در staging و release production مطابق TX-008؛ smoke read-only یا داده آزمایشی مجاز؛ تأیید auth، مسیر فایل، API، provider routing، health، queue و scheduler readiness. تأیید go در G6.
7. تغییر مسیر ترافیک، تخصیص مالک نوشتن به مقصد فقط پس از ابطال اختیار قدیم؛ فعال‌سازی یک scheduler/worker منطقی و پردازش intent/receipt معلق طبق قرارداد. ثبت اولین write مقصد و watermark جدید. مسیر برگشت پس از این لحظه نیازمند reconciliation دلتاست.
8. پایش و تطبیق در پنجره تثبیت مصوب؛ در صورت نقض معیار حیاتی توقف و تصمیم rollback/forward-fix. حفظ legacy read-only یا محیط محدود جداگانه و شواهد. پایان G7 با امضای مالک، پاکسازی طبق retention و مجوز.

## ۴. ماتریس بازگشت

| وضعیت | گزینه | شرط ایمنی |
|---|---|---|
| RB-01 قبل از freeze | توقف فرایند مقصد | منبع بدون تغییر؛ ثبت دلیل و نسخه |
| RB-02 freeze انجام شده، بدون write مقصد | توقف import و بازگشایی منبع بعد از تطبیق queue/callback و writer fence | اطمینان از عدم receipt/اثر معلق و مالکیت واحد |
| RB-03 ترافیک تغییر کرده، هنوز write مقصد نداشته | بازگشت routing با بررسی cache/DNS/session/provider و log | اثبات عدم write؛ کنترل همه callback/queue در جریان |
| RB-04 بعد از write مقصد | freeze هر دو، حفظ snapshot مقصد، استخراج delta شامل insert/update/delete و فایل/receipt/نتیجه جدید؛ تعیین مسیر reverse mapping یا forward-fix | تأیید مالی/فنی/محصول؛ از دست رفتن داده/پرداخت مجاز نیست؛ عدم برگشت ساده DB قدیم |
| RB-05 تغییر schema R2 یا rollback کد | بازگشت artifact فقط با schema و queue payload سازگار، یا طرح داده خاص | expand/contract و rehearsal؛ عدم اجرای destructive down خودکار |

محرک پیشنهادی no-go/stop: اختلاف مالی جدید یا تعهد حل‌نشده، از دست رفتن داده/فایل حیاتی، مجوز غیرمجاز، عدم restore، دو نویسنده یا duplicate side effect، شکست مسیر ورود/مسابقه/پرداخت حیاتی یا نقض آستانه مصوب health/lag. عدد آستانه، مدت تصمیم و مالک واقعی از DEC-042/043/044. پس از write مقصد، forward-fix تنها در صورت تصمیم مجاز و امکان حفظ داده/تعهد؛ rollback نیز تضمین نشده تا rehearsal reverse mapping/delta. نسخه قدیم با migration قدیمی برگشت‌ناپذیر چت از طریق backup مستقل ارزیابی شود، نه down.

## ۵. تحویل R2 و کنترل تغییر

TX-021 مالک migration تغییرات R2 با schema expand/contract و QC/FC حسب دامنه؛ اجرای دوباره انتقال کامل منبع قدیمی فرض نشده. release R2 پس از RG-06/07؛ قرارداد API و queue payload سازگار، تغییرات DB/فایل rehearsal، backup و rollback. در صورت انتقال FRهای مشروط به R1 یا کشف جدول/داده بیشتر، تغییر scope و MG/TX/WBS باید نسخه‌دار و تصویب شود.

## ۶. فرم تصمیم و sign-off پیشنهادی

برای هر گیت: gate ID، run_id، schema/mapping/release hash، snapshot/watermark، evidence EV/QC/FC، استثنا و اثر، تصمیم GO/NO-GO/BLOCKED/NOT-RUN، نام و نقش مسئول مجاز (در محل کنترل‌شده)، تاریخ/زمان و شرط بازنگری. DBA صحت نگاشت، مالی مانده/تعهد، امنیت مجوز/حریم خصوصی، QA معیار آزمون، عملیات backup/restore/writer/routing، محصول تداوم و پذیرش؛ هیچ شخص یا ساعت واقعی تعیین نشده. همه G0…G7 و RB-01…05 اکنون طراحی و NOT-RUN.
