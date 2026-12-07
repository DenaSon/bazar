# ردیابی ریسک‌ها و کارهای مهاجرت به کنترل‌ها و WBS

شناسه AT-RW-MIG-TRACE-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [DATA-MODEL.md](../DATA-MODEL.md)، [BACKLOG.md](../BACKLOG.md)، [CROSS-CUTTING.md](../backlog/CROSS-CUTTING.md)، [DISCOVERY-MIGRATION.md](../wbs/DISCOVERY-MIGRATION.md)، [WBS.md](../WBS.md). همه پیوندها نامزد کنترل و نه اثبات حل ریسک یا تکمیل وظیفه. معیارهای QC/EV/FC در پیوست‌های migration و G/RB در CUTOVER-ROLLBACK هستند.

## ۱. 13 ریسک مهاجرت

| MIG | شاهد منبع | حوزه/جدول | کار MG/TX | کنترل | گیت | وضعیت |
|---|---|---|---|---|---|---|
| MIG-001 | VIP migration شرط users ولی ALTER user؛ مدل User روی users | TM-001 و مورد user خارج مخرج | MG-001/002/003 | QC-001/005/006 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-002 | 2025-05-24 morphs(reportable) و 2026-09-10 ایجاد همان reportable_type/id | comment_report | MG-001/002/009 | QC-001/004/005 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-003 | matches_step_dead_line: hasTable(table_matches_step_dead_line) ولی CREATE(matches_step_dead_line) | matches_step_dead_line | MG-001/002/006 | QC-001/005/007/013 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-004 | FakeMatch و ALTER شرطی fake_matches؛ Announcement/ComplaintCategory/Checkout و چند pivot/ستون فاقد CREATE متناظر | fake_matches و مدل‌های فاقد CREATE | MG-001/002/005/006/013 | QC-001/002/007 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-005 | مدل Competition دارای plans/tags، Order دارای wallet_used و User دارای country در fillable؛ تعریف‌های متناظر در migration دیده نشد | competitions, orders, users و schema drift | MG-001/002/003/005/008 | QC-001/005/008؛ FC-005 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-006 | UUID در participant، matches، messages، cards، identity و chats در کنار PK عددی؛ matchable متفاوت؛ reply_id عددی در messages | participants, matches, messages, cards, identity, chats | MG-002/003/005/006/010/011 | QC-002/004/010 | G1/G2/G3/G5 | باز؛ شاهد لازم |
| MIG-007 | morphMap alias و FQCN گزارش؛ روابط polymorphic و meta با value چندمعنا | morph map و meta/options | MG-002/003…013 | QC-002/004/005 | G1/G2/G3/G5 | باز؛ شاهد لازم |
| MIG-008 | wallet عدد صحیح، giftWallet متن/float، entry_price و frozen amount رشته، درآمد/تخفیف float و تراکنش decimal | wallet/gift, order, hold, revenue/discount | MG-008/015/017 | FC-001…012؛ QC-008 | G1/G3/G5/G7 | باز؛ شاهد لازم |
| MIG-009 | cascade حذف user/competition روی سفارش، تراکنش، دارایی، لاگ و رقابت؛ User soft delete | cascade و soft delete | MG-002/003/005/008/013 | QC-002/003/004/008 | G1/G3/G5 | باز؛ شاهد لازم |
| MIG-010 | FKهای برخی migrationها به صورت زنجیره references/on روی unsignedBigInteger؛ نبود FK صریح در برخی روابط؛ typo unsigedInteger در medals | FK و typo medals | MG-001/002/007/015 | QC-001/004/005/007 | G0/G1/G3 | باز؛ شاهد لازم |
| MIG-011 | score/winner رشته، proposal score عددی؛ status مسابقه default 0 در migration در برابر enum 1 تا 6؛ approval مستقل | match/status/score/winner و approval | MG-005/006/007/015 | QC-005/007؛ FC-009 | G1/G3/G5 | باز؛ شاهد لازم |
| MIG-012 | مدارک و بانک و رمز و رسانه خصوصی؛ migration چت حذف منبع پس از کپی؛ hidden مدل User به‌تنهایی فقط remember_token را اعلام می‌کند | private files/credentials و migration چت | MG-003/010/011/012/014/015 | QC-006/010/011/014 | G1/G2/G3/G5 | باز؛ شاهد لازم |
| MIG-013 | migration زمان‌بندی‌شده در Console/Kernel؛ تغییر داده approval، درج دسته، SQL خام و انتقال فایل | scheduler/migrate و side effects | MG-014…019؛ TX-008/015 | QC-012/013/014/015/016؛ FC-012 | G2…G7 | باز؛ شاهد لازم |

## ۲. 19 وظیفه و تخمین پایه بدون تغییر

| MG | گیت منبع | نقش | خروجی/کنترل مستند در 12.08 | O | M | P | E | وضعیت |
|---|---|---|---|---:|---:|---:|---:|---|
| MG-001 | G0 | DISC/DBA | EV-001…007؛ QC-001 | 8 | 16 | 39 | 18.5 | تخمین بدون شاهد جدید؛ باز |
| MG-002 | G1 | DBA/BE | EV-008؛ QC-001…005/012/013 | 20 | 40 | 96 | 46.0 | تخمین بدون شاهد جدید؛ باز |
| MG-003 | G1/G2 | DBA/BE | DAT-01؛ QC-006/011؛ FC-002/003 | 18 | 36 | 87 | 41.5 | تخمین بدون شاهد جدید؛ باز |
| MG-004 | G1/G2 | DBA/BE | DAT-02؛ QC-004/005 | 8 | 16 | 39 | 18.5 | تخمین بدون شاهد جدید؛ باز |
| MG-005 | G1/G2 | DBA/BE | DAT-03؛ QC-007 | 20 | 40 | 96 | 46.0 | تخمین بدون شاهد جدید؛ باز |
| MG-006 | G1/G2 | DBA/BE | DAT-04؛ QC-007 | 20 | 40 | 96 | 46.0 | تخمین بدون شاهد جدید؛ باز |
| MG-007 | G1/G2 | DBA/BE | DAT-05؛ QC-007؛ FC-009 | 12 | 24 | 58 | 27.7 | تخمین بدون شاهد جدید؛ باز |
| MG-008 | G1/G2 | DBA/BE/FIN | DAT-06؛ FC-001…012 | 32 | 64 | 154 | 73.7 | تخمین بدون شاهد جدید؛ باز |
| MG-009 | G1/G2 | DBA/BE | DAT-07؛ QC-009 | 14 | 28 | 68 | 32.3 | تخمین بدون شاهد جدید؛ باز |
| MG-010 | G1/G2 | DBA/BE | DAT-08؛ QC-010/011 | 16 | 32 | 77 | 36.8 | تخمین بدون شاهد جدید؛ باز |
| MG-011 | G1/G2 | DBA/BE | DAT-09؛ QC-010/011 | 12 | 24 | 58 | 27.7 | تخمین بدون شاهد جدید؛ باز |
| MG-012 | G1/G2 | DBA/BE | DAT-10؛ QC-009/011 | 16 | 32 | 77 | 36.8 | تخمین بدون شاهد جدید؛ باز |
| MG-013 | G1/G2 | DBA/BE | DAT-11؛ QC-005/012؛ FC-003/011 | 16 | 32 | 77 | 36.8 | تخمین بدون شاهد جدید؛ باز |
| MG-014 | G2 | DBA/OPS | EV-009؛ QC-002…005/011…014 | 16 | 32 | 77 | 36.8 | تخمین بدون شاهد جدید؛ باز |
| MG-015 | G3 | DBA/FIN/QA | QC-001…016 حسب دامنه؛ FC-001…012 | 28 | 56 | 135 | 64.5 | تخمین بدون شاهد جدید؛ باز |
| MG-016 | G4 | PM/OPS/DBA | CUTOVER §1…3؛ QC-014/015 | 16 | 32 | 77 | 36.8 | تخمین بدون شاهد جدید؛ باز |
| MG-017 | G5 | DBA/OPS/FIN | QC/FC نهایی؛ G5 | 20 | 40 | 96 | 46.0 | تخمین بدون شاهد جدید؛ باز |
| MG-018 | G6 | OPS/QA/PM | QC-006…008/010/011/016؛ G6 | 12 | 24 | 58 | 27.7 | تخمین بدون شاهد جدید؛ باز |
| MG-019 | G7 | OPS/DBA/PM | QC-008/014/016؛ RB-01…05؛ G7 | 12 | 24 | 58 | 27.7 | تخمین بدون شاهد جدید؛ باز |

مجموع دقیق WBS: O=316، M=632، P=1523، E=727.8 نفرساعت؛ ذخیره 182 ساعت؛ برنامه 909.8 نفرساعت. 19 MG در R1؛ TX-021 برای migration تغییرات R2. این سند هزینه یا زمان جدید تعیین نمی‌کند؛ 87 نگاشت منطقی جایگزین schema و داده واقعی نیست. پس از G0/G1/G3، تعداد جداول/ستون‌ها و حجم/کیفیت/سرعت انتقال واقعی، تعداد rehearsal و نیاز reverse mapping تعیین و WBS نسخه‌دار بازنگری شود. زمان توقف، زمان پردازش ماشینی و انتظار مجوز از نفرساعت مستقل‌اند. اجرای واقعی مستلزم مجوز است.

## ۳. تصمیم‌ها و پرسش‌های اصلی باز

| مرجع | شاهد/تصمیم لازم | گیت |
|---|---|---|
| DEC-001/040، Q-231/232/239/242، GAP-015 | schema واقعی و منابع خارج از CREATE، نسخه محیط و حجم؛ mapping فیلد | G0/G1 |
| DEC-024…030، Q-240/241، GAP-005 | واحد پول و منبع حقیقت، مانده/hold/receipt، pending و provider | G1/G3/G5 |
| DEC-034/041، Q-243/244، MIG-012 | مالکیت فایل، retention، manifest، حفاظت credential | G0…G3/G5 |
| DEC-042/043/044، Q-233…235/245/248/249، GAP-016 | آزمون restore، RPO/RTO/SLA و پنجره توقف، مالک go/no-go و محیط ایزوله | G0/G3…G7 |
| DEC-005…009/012/014/015/018/031/035/037، Q-241، GAP-003/004/008 | تداوم R1، حساب‌های قدیمی، داده R2، دعوت/آرشیو/رقابت دستی و provider | G1/G3/G4 |
| DEC-010/038/043، RISK-044/045/046 | توقف writer/scheduler، side effect و callback، delta بعد از write | G2…G7 |
| RISK-041/042/043/047/048 | ظرفیت، backup، drift، اسرار/فایل و قرارداد auth | G0…G7 حسب دامنه |

تمام 46 DEC، 254 Q، 50 RISK و 16 GAP همچنان باز؛ این جدول فقط موارد مرتبط را برجسته می‌کند. هیچ ID جدید در OPEN-QUESTIONS ایجاد نشده، زیرا موارد در پرسش‌های فعلی پوشش دارند.

## ۴. بازنگری WBS

MG-001…013 طراحی/نگاشت و ساخت ابزار آینده، MG-014…019 rehearsal و cutover مشروط. ترتیب فیزیکی پس از schema تعیین می‌شود. در مدل محافظه‌کارانه WBS، MG-002 بعد از تکمیل داستان‌های R1 فرض شده؛ طراحی اولیه mapping می‌تواند پس از مدل‌های قرارداد و G0 پیش‌تر شروع شود، ولی اجرای کامل به schema نهایی وابسته است. در 12.09 یا بازنگری تخمین، تفکیک design و final mapping و تفسیر RG-04/G5 را تأیید و schedule اصلاح کنید؛ این مرحله هیچ زمان/دامنه یا Backlog/WBS را تغییر نداده است. هیچ query، backup، import یا آزمون اجرا نشده.
