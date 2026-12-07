# دفتر تصمیم‌های معماری (ADR)

شناسه AT-RW-ARCH-ADR-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [ARCHITECTURE.md](../ARCHITECTURE.md)، [DECISIONS.md](../DECISIONS.md)، [SRS.md](../SRS.md).
ADR-001…018 تصمیم‌های معماری پیشنهادی مستقل از DEC-001…046 هستند. وضعیت همه «پیشنهاد/در انتظار تصویب طراحی» است؛ فقط اولویت فناوری اعلام‌شده توسط کاربر ورودی صریح است. هیچ ADR به معنی بسته‌شدن DEC یا Q/RISK/GAP یا تصویب کارفرما نیست. گزینه‌های کنارگذاشته‌شده صرفاً در این طرح نامزد اولویت پایین‌ترند، نه ممنوعیت دائمی.

| ADR | موضوع | انتخاب پیشنهادی | وضعیت |
|---|---|---|---|
| [ADR-001](#adr-001) | معماری کلان | Modular Monolith با یک MySQL منطقی و processهای web/worker/realtime جدا | پیشنهاد تحلیلگر |
| [ADR-002](#adr-002) | پشته سرور | Laravel 13.x و PHP 8.4.x نامزد | اولویت کاربر؛ جزئیات پیشنهاد |
| [ADR-003](#adr-003) | رابط و build | Blade + Livewire 4 + Tailwind 4 + daisyUI 5 + Blade kit + Vite؛ Alpine محدود | اولویت کاربر؛ جزئیات پیشنهاد |
| [ADR-004](#adr-004) | مرز دامنه و لایه‌بندی | 13 حوزه مالکیت، Laravel Actions/DTO/Policies/Eloquent؛ Domain برای منطق پیچیده | پیشنهاد تحلیلگر |
| [ADR-005](#adr-005) | هویت و مجوز | Fortify + session/OTP امن؛ Policies و deny-by-default؛ role + scope/state | پیشنهاد تحلیلگر |
| [ADR-006](#adr-006) | API و کلاینت | versioned REST/JSON Resource، Sanctum نامزد برای token، OpenAPI | پیشنهاد تحلیلگر |
| [ADR-007](#adr-007) | داده و مالکیت | MySQL 8.4 LTS/InnoDB، قیود/تراکنش، owner-only write و projection | اولویت کاربر؛ جزئیات پیشنهاد |
| [ADR-008](#adr-008) | موتور رقابت | Strategy + state machines + versioned result/rules/draw | پیشنهاد تحلیلگر |
| [ADR-009](#adr-009) | دفتر مالی و پرداخت | Ledger متوازن append-only، hold و order/attempt جدا، idempotency و reconciliation | پیشنهاد تحلیلگر |
| [ADR-010](#adr-010) | رخداد و صف | Transactional outbox + Redis queue/Horizon، consumer idempotency، scheduler lock | پیشنهاد تحلیلگر |
| [ADR-011](#adr-011) | ارتباط بلادرنگ | Reverb/Echo + scoped channels، refetch و Web Push جدا | پیشنهاد تحلیلگر |
| [ADR-012](#adr-012) | فایل و رسانه | Laravel Filesystem، private by default برای حساس، public assets جدا | پیشنهاد تحلیلگر |
| [ADR-013](#adr-013) | اتصال بیرونی | Adapter ports با contract tests و provider مصوب | پیشنهاد تحلیلگر |
| [ADR-014](#adr-014) | زیرساخت و مقیاس | Linux/Nginx/PHP-FPM، Redis و storage مستقل؛ VPS/managed پس از baseline | پیشنهاد تحلیلگر |
| [ADR-015](#adr-015) | CI/CD و استقرار | GitHub Actions، artifact immutable، staging و approval production؛ expand/contract | اولویت CI/CD کاربر؛ ابزار پیشنهاد |
| [ADR-016](#adr-016) | کیفیت، پایش و امنیت انتشار | تست واحد/Feature/Integration MySQL/E2E، Pint، static analysis، audit و SLO | پیشنهاد تحلیلگر |
| [ADR-017](#adr-017) | مهاجرت و بازگشت | G0…G7، snapshot/import بدون side effect، reconciliation و rollback کنترل‌شده | پیشنهاد تحلیلگر |
| [ADR-018](#adr-018) | کنترل دامنه و توسعه آینده | حفظ FR/CAP/AC و BC؛ تغییر با DEC/ADR؛ feature flag فقط برای قابلیت مصوب | پیشنهاد تحلیلگر |

## ADR-001

**معماری کلان** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Modular Monolith با یک MySQL منطقی و processهای web/worker/realtime جدا.
- گزینه‌های بررسی‌شده/کم‌اولویت: یکپارچه سنتی؛ microservices از ابتدا.
- دلیل: هماهنگی مالی/رقابت و تیم توسعه، کاهش پیچیدگی توزیع.
- پیامد و محدودیت: مرز مالکیت نیاز به تست معماری و بازبینی دارد؛ استقرار کد واحد.
- شرط بازنگری: شواهد بار/تیم/هزینه استخراج سرویس؛ ADR بازبینی شود.
- DEC مرتبط: [DEC-001](../DECISIONS.md#dec-001)، [DEC-003](../DECISIONS.md#dec-003)، [DEC-024](../DECISIONS.md#dec-024)، [DEC-042](../DECISIONS.md#dec-042)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-002

**پشته سرور** — اولویت کاربر؛ جزئیات پیشنهاد؛ تأیید نهایی: باز.

- انتخاب: Laravel 13.x و PHP 8.4.x نامزد.
- گزینه‌های بررسی‌شده/کم‌اولویت: تداوم Laravel 8؛ PHP 8.3/8.5 گزینه سازگار در بررسی.
- دلیل: اولویت کاربر، ecosystem مشترک و قابلیت نگهداری.
- پیامد و محدودیت: نسخه PHP و extensions و package resolution نیاز به آزمون دارد.
- شرط بازنگری: ناسازگاری host/پکیج یا وضعیت پشتیبانی نسخه.
- DEC مرتبط: [DEC-001](../DECISIONS.md#dec-001)، [DEC-044](../DECISIONS.md#dec-044)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-003

**رابط و build** — اولویت کاربر؛ جزئیات پیشنهاد؛ تأیید نهایی: باز.

- انتخاب: Blade + Livewire 4 + Tailwind 4 + daisyUI 5 + Blade kit + Vite؛ Alpine محدود.
- گزینه‌های بررسی‌شده/کم‌اولویت: SPA عمومی React/Vue؛ Flux UI اجباری؛ Mix.
- دلیل: اولویت کاربر، SSR و فرم‌های واکنشی، ابزار کمتر.
- پیامد و محدودیت: widget براکت/چت JS محلی؛ نیاز به سنجش payload و دسترس‌پذیری؛ kit رسمی Flux دارد.
- شرط بازنگری: نتیجه UX/performance یا ناسازگاری پکیج؛ بررسی کیت خاص کاربر.
- DEC مرتبط: [DEC-012](../DECISIONS.md#dec-012)، [DEC-014](../DECISIONS.md#dec-014)، [DEC-033](../DECISIONS.md#dec-033)، [DEC-036](../DECISIONS.md#dec-036)، [DEC-044](../DECISIONS.md#dec-044)، [DEC-045](../DECISIONS.md#dec-045)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-004

**مرز دامنه و لایه‌بندی** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: 13 حوزه مالکیت، Laravel Actions/DTO/Policies/Eloquent؛ Domain برای منطق پیچیده.
- گزینه‌های بررسی‌شده/کم‌اولویت: god service، repository اجباری برای همه CRUD، Observer حامل قواعد حساس.
- دلیل: قابل آزمون، جلوگیری از coupling و write بدون مالک.
- پیامد و محدودیت: قرارداد بین حوزه‌ها، import rules و discipline.
- شرط بازنگری: تغییر دامنه مصوب یا coupling قابل اندازه‌گیری.
- DEC مرتبط: [DEC-002](../DECISIONS.md#dec-002)، [DEC-005](../DECISIONS.md#dec-005)، [DEC-017](../DECISIONS.md#dec-017)، [DEC-019](../DECISIONS.md#dec-019)، [DEC-024](../DECISIONS.md#dec-024)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-005

**هویت و مجوز** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Fortify + session/OTP امن؛ Policies و deny-by-default؛ role + scope/state.
- گزینه‌های بررسی‌شده/کم‌اولویت: کپی گذرواژه مشترک، bypass و ACL fail-open.
- دلیل: SEC-001/002/005/008/009؛ منطق مشترک همه ورودی‌ها.
- پیامد و محدودیت: قرارداد نقش/OTP/2FA و مهاجرت credential باید مصوب شود.
- شرط بازنگری: تغییر سیاست محصول یا نتیجه security review.
- DEC مرتبط: [DEC-005](../DECISIONS.md#dec-005)، [DEC-006](../DECISIONS.md#dec-006)، [DEC-007](../DECISIONS.md#dec-007)، [DEC-009](../DECISIONS.md#dec-009)، [DEC-011](../DECISIONS.md#dec-011)، [DEC-012](../DECISIONS.md#dec-012).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-006

**API و کلاینت** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: versioned REST/JSON Resource، Sanctum نامزد برای token، OpenAPI.
- گزینه‌های بررسی‌شده/کم‌اولویت: بازگرداندن مدل خام، قرارداد مبهم JWT/Sanctum؛ expose همه ابزارها.
- دلیل: امنیت و سازگاری چند کلاینت، use case مشترک.
- پیامد و محدودیت: inventory کلاینت و legacy token و کاتالوگ عملیات باز.
- شرط بازنگری: نیاز قطعی JWT یا app third-party؛ DEC-008.
- DEC مرتبط: [DEC-002](../DECISIONS.md#dec-002)، [DEC-004](../DECISIONS.md#dec-004)، [DEC-008](../DECISIONS.md#dec-008)، [DEC-011](../DECISIONS.md#dec-011)، [DEC-037](../DECISIONS.md#dec-037)، [DEC-044](../DECISIONS.md#dec-044).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-007

**داده و مالکیت** — اولویت کاربر؛ جزئیات پیشنهاد؛ تأیید نهایی: باز.

- انتخاب: MySQL 8.4 LTS/InnoDB، قیود/تراکنش، owner-only write و projection.
- گزینه‌های بررسی‌شده/کم‌اولویت: DB per module از ابتدا؛ meta چندمنظوره برای پول/state.
- دلیل: اولویت MySQL، یکپارچگی و مهاجرت.
- پیامد و محدودیت: schema واقعی و ID/morph/precision نامعلوم؛ index بر اساس query.
- شرط بازنگری: baseline DB یا الزام isolation/قانونی.
- DEC مرتبط: [DEC-024](../DECISIONS.md#dec-024)، [DEC-040](../DECISIONS.md#dec-040)، [DEC-041](../DECISIONS.md#dec-041)، [DEC-042](../DECISIONS.md#dec-042)، [DEC-043](../DECISIONS.md#dec-043)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-008

**موتور رقابت** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Strategy + state machines + versioned result/rules/draw.
- گزینه‌های بررسی‌شده/کم‌اولویت: شرط‌های پراکنده UI و side-effect accessor؛ کپی فرمول‌ها.
- دلیل: قالب‌های متفاوت و توسعه مستقل، تست deterministic.
- پیامد و محدودیت: قواعد قالب/تساوی/بن و رتبه نیازمند تصمیم محصول.
- شرط بازنگری: تعریف جدید تیم/ایونت/فرمت و تغییر قواعد.
- DEC مرتبط: [DEC-015](../DECISIONS.md#dec-015)، [DEC-016](../DECISIONS.md#dec-016)، [DEC-017](../DECISIONS.md#dec-017)، [DEC-018](../DECISIONS.md#dec-018)، [DEC-019](../DECISIONS.md#dec-019)، [DEC-020](../DECISIONS.md#dec-020)، [DEC-021](../DECISIONS.md#dec-021)، [DEC-022](../DECISIONS.md#dec-022)، [DEC-023](../DECISIONS.md#dec-023).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-009

**دفتر مالی و پرداخت** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Ledger متوازن append-only، hold و order/attempt جدا، idempotency و reconciliation.
- گزینه‌های بررسی‌شده/کم‌اولویت: مانده مستقیم بدون تاریخچه؛ تأیید صرف callback؛ float.
- دلیل: NFR-006 و شواهد RISK-016…023، سازگاری با MySQL.
- پیامد و محدودیت: opening balance، واحد، بازپرداخت و provider/تسویه مصوب نیست.
- شرط بازنگری: قرارداد مالی، نتیجه تطبیق داده قدیمی یا feasibility provider.
- DEC مرتبط: [DEC-024](../DECISIONS.md#dec-024)، [DEC-025](../DECISIONS.md#dec-025)، [DEC-026](../DECISIONS.md#dec-026)، [DEC-027](../DECISIONS.md#dec-027)، [DEC-028](../DECISIONS.md#dec-028)، [DEC-029](../DECISIONS.md#dec-029)، [DEC-030](../DECISIONS.md#dec-030).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-010

**رخداد و صف** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Transactional outbox + Redis queue/Horizon، consumer idempotency، scheduler lock.
- گزینه‌های بررسی‌شده/کم‌اولویت: sync برای همه اثرها؛ exactly-once فرضی؛ migration هر دقیقه.
- دلیل: شکست و تکرار قابل پیگیری و تفکیک workload.
- پیامد و محدودیت: نیاز persistence/monitoring، ترتیب aggregate و reconciliation.
- شرط بازنگری: حجم و قابلیت host یا queue provider جایگزین.
- DEC مرتبط: [DEC-010](../DECISIONS.md#dec-010)، [DEC-025](../DECISIONS.md#dec-025)، [DEC-035](../DECISIONS.md#dec-035)، [DEC-038](../DECISIONS.md#dec-038)، [DEC-042](../DECISIONS.md#dec-042).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-011

**ارتباط بلادرنگ** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Reverb/Echo + scoped channels، refetch و Web Push جدا.
- گزینه‌های بررسی‌شده/کم‌اولویت: polling شدید؛ کانال عمومی برای داده خصوصی.
- دلیل: چت/براکت/اعلان live، سازگاری Laravel.
- پیامد و محدودیت: WSS، reconnect، capacity؛ Web Push permission و scope مصوب.
- شرط بازنگری: شاهد بار یا محدودیت host، سرویس managed جایگزین.
- DEC مرتبط: [DEC-012](../DECISIONS.md#dec-012)، [DEC-031](../DECISIONS.md#dec-031)، [DEC-035](../DECISIONS.md#dec-035)، [DEC-036](../DECISIONS.md#dec-036)، [DEC-037](../DECISIONS.md#dec-037)، [DEC-042](../DECISIONS.md#dec-042).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-012

**فایل و رسانه** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Laravel Filesystem، private by default برای حساس، public assets جدا.
- گزینه‌های بررسی‌شده/کم‌اولویت: مسیر عمومی مدارک و پیوست حساس؛ ذخیره local موقت در web.
- دلیل: مالکیت و امنیت، انتقال checksum.
- پیامد و محدودیت: سرویس/حجم/retention و access واقعی باز.
- شرط بازنگری: storage provider و سیاست داده.
- DEC مرتبط: [DEC-013](../DECISIONS.md#dec-013)، [DEC-023](../DECISIONS.md#dec-023)، [DEC-033](../DECISIONS.md#dec-033)، [DEC-034](../DECISIONS.md#dec-034)، [DEC-040](../DECISIONS.md#dec-040)، [DEC-041](../DECISIONS.md#dec-041).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-013

**اتصال بیرونی** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Adapter ports با contract tests و provider مصوب.
- گزینه‌های بررسی‌شده/کم‌اولویت: وابستگی مستقیم دامنه به driver یا الزام تمام 21 driver.
- دلیل: مدیریت failure و تغییر provider.
- پیامد و محدودیت: نیاز sandbox، قرارداد merchant، قیمت/قابلیت احراز و SMS.
- شرط بازنگری: تغییر ارائه‌دهنده یا محدودیت قانونی/تجاری.
- DEC مرتبط: [DEC-007](../DECISIONS.md#dec-007)، [DEC-025](../DECISIONS.md#dec-025)، [DEC-027](../DECISIONS.md#dec-027)، [DEC-030](../DECISIONS.md#dec-030)، [DEC-035](../DECISIONS.md#dec-035)، [DEC-037](../DECISIONS.md#dec-037).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-014

**زیرساخت و مقیاس** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: Linux/Nginx/PHP-FPM، Redis و storage مستقل؛ VPS/managed پس از baseline.
- گزینه‌های بررسی‌شده/کم‌اولویت: Kubernetes/Octane/cluster از ابتدا؛ local state در چند instance.
- دلیل: پیچیدگی عملیاتی کمتر و scale process.
- پیامد و محدودیت: تک‌میزبان SPOF، HA و SLA هنوز باز.
- شرط بازنگری: بار واقعی، RPO/RTO، budget، قابلیت host.
- DEC مرتبط: [DEC-001](../DECISIONS.md#dec-001)، [DEC-034](../DECISIONS.md#dec-034)، [DEC-037](../DECISIONS.md#dec-037)، [DEC-038](../DECISIONS.md#dec-038)، [DEC-042](../DECISIONS.md#dec-042)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-015

**CI/CD و استقرار** — اولویت CI/CD کاربر؛ ابزار پیشنهاد؛ تأیید نهایی: باز.

- انتخاب: GitHub Actions، artifact immutable، staging و approval production؛ expand/contract.
- گزینه‌های بررسی‌شده/کم‌اولویت: deploy مستقیم شاخه docs یا migration خودکار دوره‌ای؛ build جدا در prod.
- دلیل: reproducibility، ردیابی release و rollback.
- پیامد و محدودیت: plan محیط private، credentials، topology و branch policy باز.
- شرط بازنگری: تغییر repository/hosting یا قابلیت approval.
- DEC مرتبط: [DEC-010](../DECISIONS.md#dec-010)، [DEC-043](../DECISIONS.md#dec-043)، [DEC-044](../DECISIONS.md#dec-044)، [DEC-046](../DECISIONS.md#dec-046).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-016

**کیفیت، پایش و امنیت انتشار** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: تست واحد/Feature/Integration MySQL/E2E، Pint، static analysis، audit و SLO.
- گزینه‌های بررسی‌شده/کم‌اولویت: تست صرف SQLite یا فرض رفتار از تحلیل ایستا؛ telemetry حساس.
- دلیل: پذیرش قابل اندازه‌گیری و عدم انتقال نقص.
- پیامد و محدودیت: هدف عددی، runner/ابزار و معیار مصوب باز.
- شرط بازنگری: نتیجه baseline، امنیت و بار.
- DEC مرتبط: [DEC-001](../DECISIONS.md#dec-001)، [DEC-002](../DECISIONS.md#dec-002)، [DEC-010](../DECISIONS.md#dec-010)، [DEC-032](../DECISIONS.md#dec-032)، [DEC-039](../DECISIONS.md#dec-039)، [DEC-041](../DECISIONS.md#dec-041)، [DEC-042](../DECISIONS.md#dec-042)، [DEC-044](../DECISIONS.md#dec-044)، [DEC-045](../DECISIONS.md#dec-045).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-017

**مهاجرت و بازگشت** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: G0…G7، snapshot/import بدون side effect، reconciliation و rollback کنترل‌شده.
- گزینه‌های بررسی‌شده/کم‌اولویت: کپی مستقیم DB بدون mapping؛ بازپخش queue؛ rollback مخرب.
- دلیل: داده قدیمی و مالی، فایل چت و morph drift.
- پیامد و محدودیت: schema/حجم، پنجره توقف و sign-off باز.
- شرط بازنگری: تمرین واقعی و شرایط cutover.
- DEC مرتبط: [DEC-001](../DECISIONS.md#dec-001)، [DEC-021](../DECISIONS.md#dec-021)، [DEC-024](../DECISIONS.md#dec-024)، [DEC-026](../DECISIONS.md#dec-026)، [DEC-034](../DECISIONS.md#dec-034)، [DEC-040](../DECISIONS.md#dec-040)، [DEC-041](../DECISIONS.md#dec-041)، [DEC-043](../DECISIONS.md#dec-043).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.

## ADR-018

**کنترل دامنه و توسعه آینده** — پیشنهاد تحلیلگر؛ تأیید نهایی: باز.

- انتخاب: حفظ FR/CAP/AC و BC؛ تغییر با DEC/ADR؛ feature flag فقط برای قابلیت مصوب.
- گزینه‌های بررسی‌شده/کم‌اولویت: حذف خاموش قابلیت، برآورد قطعی موارد مبهم؛ scope خودکار از ترلو.
- دلیل: هم‌راستایی SRS، توسعه مرحله‌ای.
- پیامد و محدودیت: DEC-022 مسدود، اولویت MVP در 12.05؛ flag جایگزین policy نیست.
- شرط بازنگری: تأیید کارفرما و تغییر scope.
- DEC مرتبط: [DEC-003](../DECISIONS.md#dec-003)، [DEC-004](../DECISIONS.md#dec-004)، [DEC-014](../DECISIONS.md#dec-014)، [DEC-015](../DECISIONS.md#dec-015)، [DEC-016](../DECISIONS.md#dec-016)، [DEC-022](../DECISIONS.md#dec-022)، [DEC-029](../DECISIONS.md#dec-029)، [DEC-030](../DECISIONS.md#dec-030)، [DEC-031](../DECISIONS.md#dec-031)، [DEC-032](../DECISIONS.md#dec-032)، [DEC-033](../DECISIONS.md#dec-033)، [DEC-045](../DECISIONS.md#dec-045).
- تصویب‌کننده، تاریخ و شواهد آزمون: تعیین‌نشده.


## کنترل تغییر

پس از بررسی نسخه و آزمون وابستگی در محیط مجاز، قراردادهای محصول/مالی و ظرفیت/زیرساخت، نتیجه ADR، تاریخ، مالک تصویب، معیار بازنگری و گزینه ردشده ثبت شود. تغییر اثرگذار به SRS/DEC/TRACEABILITY/ROADMAP/BACKLOG/WBS/MIGRATION-PLAN منتقل شود؛ شناسه قبلی بازشماری نشود. هیچ پیاده‌سازی انجام نشده است.
