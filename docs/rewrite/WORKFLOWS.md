# گردش‌های کاری و منطق کسب‌وکار آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-WF-001 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md)  
نقشه دامنه: [SYSTEM-MAP.md](SYSTEM-MAP.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای مسیرهای اصلی و منطق قابل ردیابی؛ رفتار runtime و داده تولید تأیید نشده است.

## ۱. دامنه، روش و محدودیت

این سند رفتارهای کسب‌وکار قابل استخراج از کد مرجع را توصیف می‌کند. هدف، ثبت آنچه اکنون در مخزن پیاده‌سازی شده است، نه تعیین رفتار مطلوب یا پیشنهاد اصلاح است.

- زنجیره بررسی: نقطه ورود ← کنترل دسترسی/شرط ← فرمان یا سرویس ← مدل و داده ← رویداد/Observer ← اثر جانبی.
- منبع اصلی: کد commit مرجع فوق؛ نام فایل به‌تنهایی برای تأیید رفتار کافی تلقی نشده است.
- وضعیت مشاهده: «در کد مشاهده شد» به معنی اثبات اجرای موفق در محیط عملیاتی نیست.
- هیچ route:list، مرورگر، آزمون، فرمان Artisan، job، migration یا عملیات پایگاه داده اجرا نشده است.
- هیچ پرداخت، ثبت‌نام، دعوت، تغییر نتیجه، شکایت، اعلان، تغییر حساب یا عملیات واقعی انجام نشده است.
- فرایندهای مالی فقط تا مرز ورود/خروج آن‌ها از جریان رقابت توصیف شده‌اند؛ تحلیل تفصیلی وجوه در مرحله 08 است.
- اعلان، پیامک، ایمیل، صف، پخش رویداد و ذخیره‌سازی در مرحله 09/11 تفصیلی می‌شوند؛ در این سند فقط اثر آن‌ها بر گردش کار ذکر شده است.

## ۲. بازیگران و مرزهای مفهومی

| بازیگر | نقش در گردش‌ها |
|---|---|
| بازدیدکننده | مشاهده صفحات عمومی و اطلاعات منتشرشده |
| کاربر/بازیکن | ثبت‌نام در رقابت، پیشنهاد زمان/نتیجه، تعامل اجتماعی و ثبت شکایت |
| برگزارکننده | مالک رقابت؛ ایجاد، تنظیم، زمان‌بندی، مدیریت مراحل و پاسخ به شکایت |
| مدیر تفویضی رقابت | انجام فقط عملیات متناظر با مجوز تخصیص‌یافته |
| مدیر سایت | تأیید انتشار/ویرایش، مدیریت سراسری و برخی عملیات رقابت |
| حریف | تأیید یا رد زمان و نتیجه پیشنهادی بازیکن دیگر |
| دنبال‌کننده | دریافت اعلان‌ها و مشاهده محتوای مجاز |
| اپراتور پشتیبانی | رسیدگی به تیکت‌ها در محدوده دسترسی |

مالک رقابت، مدیر تفویضی و مدیر سایت یک نقش واحد نیستند. جزئیات RBAC و مجوزها در [ACCESS-CONTROL.md](ACCESS-CONTROL.md) و [ACCESS-MATRIX.md](ACCESS-MATRIX.md) ثبت شده‌اند.

## ۳. وضعیت‌ها و چرخه‌های مستقل

### ۳.۱. وضعیت چرخه رقابت

| مقدار | ثابت | عنوان |
|---:|---|---|
| 1 | SIGNING_UP | در حال عضوگیری |
| 2 | BREAK_TIME | وقفه |
| 3 | IN_PROGRESS | در حال اجرا |
| 4 | FINISHED | تمام‌شده |
| 5 | CANCELED | لغوشده |
| 6 | DRAFT | پیش‌نویس |

منبع: app/Enums/CompetitionStatus.php

### ۳.۲. وضعیت انتشار و تأیید رقابت

| مقدار | مفهوم |
|---:|---|
| publish=0 | پیش‌نویس |
| publish=1 و approval_status=0 | منتشرشده از سوی مالک، در انتظار تأیید مدیریت |
| publish=1 و approval_status=1 | تأییدشده |
| publish=1 و approval_status=2 | ردشده |

قابل‌مشاهده بودن رقابت در scope مدل به publish=1 و approval_status=1 وابسته است. وضعیت چرخه رقابت و وضعیت تأیید انتشار دو محور جدا هستند؛ یکی جایگزین دیگری نیست.

منابع: app/Models/Competition/Competition.php، app/Models/Enums/CompetitionApprovalStatus.php، app/Services/Competition/CompetitionApprovalService.php

### ۳.۳. وضعیت‌های دیگر

| موجودیت | مقادیر مشاهده‌شده |
|---|---|
| مسابقه (Match) | 0 لغو، 1 انتظار زمان‌بندی، 2 شروع، 3 در حال اجرا، 4 وقفه، 5 پایان، 6 انتظار تعیین نتیجه، 7 انتظار شروع |
| پیشنهاد نتیجه | 0 در انتظار، 1 پذیرفته، 2 ردشده |
| پیشنهاد زمان | در کد، 0 در انتظار و 1 پذیرفته؛ enum مستقل در فایل بررسی‌شده مشاهده نشد |
| شرکت‌کننده | 1 در انتظار، 2 در حال اجرا، 3 پایان، 4 انصراف |
| دعوت | 0 منقضی، 1 در انتظار، 2 ردشده، 3 پذیرفته |
| شکایت | 0 در حال بررسی، 1 تأیید، 2 رد، 3 ارجاع به مدیرکل، 4 رد مدیرکل، 5 تأیید مدیرکل |
| پست دیوار | publish=0 در انتظار انتشار/تأیید، publish=1 منتشرشده |

منابع: app/Enums/MatchStatus.php، app/Models/MatchResultProposal.php، app/Models/MatchTimeConversation.php، app/Enums/ParticipantStatus.php، app/Models/Invite.php، app/Enums/ComplaintStatus.php، app/Models/Tweet.php

## ۴. گردش‌های اصلی

### WF-001 — ایجاد رقابت و آماده‌سازی اولیه

1. درخواست ایجاد از کنترلر داشبورد به CompetitionService و CompetitionStrategyFactory می‌رسد.
2. کارخانه بر اساس نوع 1/2/3، راهبرد حذفی، لیگ یا گروهی را انتخاب می‌کند.
3. BaseCompetitionStrategy رکورد Competition را از رابطه رقابت‌های کاربر ایجاد می‌کند.
4. داده‌های پایه مانند قوانین، محدودیت‌ها، شانس مجدد، مکان و پلتفرم‌ها در مسیر مشترک پردازش می‌شوند.
5. برای پیش‌نویس، جوایز ثبت می‌شوند؛ برای رقابت منتشرشده، مسیر پردازش جوایز و دارایی‌های مسدودشده مرتبط با جایزه/لغو اجرا می‌شود.
6. راهبرد گروهی، داده تعداد گروه/اعضای گروه/تعداد صعودکنندگان و قواعد رتبه‌بندی را در meta ذخیره می‌کند؛ راهبرد لیگ قواعد رتبه‌بندی را ذخیره می‌کند.
7. تأیید انتشار توسط مدیر سایت در CompetitionApprovalService انجام می‌شود. در اولین تأیید، announce رویداد CompetitionSaved را dispatch می‌کند و پست «مسابقه جدید» برای مالک ایجاد می‌شود.
8. رد رقابت تازه، وضعیت تأیید را ردشده می‌کند و مسیر بازگشت وجوه/دارایی‌های مسدودشده را فراخوانی می‌کند؛ جزئیات مبلغ و ثبت حسابداری به مرحله 08 تعلق دارد.

منابع اصلی: app/Competition/abstracts/BaseCompetitionStrategy.php، app/Competition/CompetitionStrategyFactory.php، app/Competition/Traits/CompetitionStore.php، app/Services/CompetitionService.php، app/Services/Competition/CompetitionApprovalService.php

### WF-002 — ویرایش رقابت منتشرشده و بازبینی تغییرات

1. mustHoldChanges فقط برای رقابت قابل‌مشاهده و کاربر غیرمدیر true است.
2. تغییرات تنظیمات، رسانه، تصویر بندانگشتی و بنر می‌توانند در CompetitionRevision نگهداری شوند؛ فایل‌های جدید گالری تا تأیید در کلید pending_gallery قرار می‌گیرند.
3. تنظیمات محدود مدیر تفویضی نیز در revision ادغام می‌شوند.
4. مدیر سایت revision در انتظار را تأیید یا رد می‌کند.
5. در تأیید، تنظیمات با هویت مالک از مسیر معمول editCompetition اعمال می‌شوند؛ رسانه‌ها نیز اعمال یا حذف می‌شوند.
6. اگر زمان شروع رقابت دارای شرکت‌کننده تغییر کند، applyStartAtPenalty فراخوانی می‌شود.
7. در رد، رسانه‌های pending پاک‌سازی و revision رد می‌شود؛ داده اصلی رقابت از payload ردشده اعمال نمی‌شود.
8. ویرایش رقابت هنوز منتشرنشده در مسیر بررسی‌شده مستقیماً انجام می‌شود و الزام revision مشابه رقابت live ندارد.

منابع: app/Services/Competition/CompetitionApprovalService.php، app/Services/Competition/LimitedSettingsService.php، app/Models/Competition/CompetitionRevision.php

### WF-003 — ثبت‌نام بازیکن و ایجاد سهمیه

1. BuyTicketCommand ابتدا قابل‌مشاهده بودن رقابت و غیرآزمایشی بودن آن را کنترل می‌کند.
2. کاربر باید وارد حساب شده باشد؛ محدودیت سراسری COMPETITION_BLOCK بررسی می‌شود.
3. نام نمایشی واقعی لازم است؛ در رقابت آنلاین، شناسه پلتفرم بازی باید در پروفایل موجود باشد یا از فرم ثبت‌نام تأمین شود.
4. شناسه واردشده در شرایط مربوط با شناسه بازیکنان دیگر مقایسه می‌شود.
5. CheckBanUser محرومیت کاربر از رقابت‌های برگزارکننده را بررسی می‌کند.
6. در صورت وجود CompetitionRestriction، سن، استان، شهر، جنسیت و بازه رتبه بازی بررسی می‌شوند.
7. checkRetries تعداد سهمیه‌های قبلی، سهمیه‌های مجاز بعدی و مبلغ سفارش را بر اساس retryChances محاسبه می‌کند.
8. درخواست پرداخت از WalletController به OrderService واگذار می‌شود. مسیر تکمیل پرداخت و اتصال نهایی سفارش به ثبت‌نام در مرحله 08 تفصیلی می‌شود.
9. participateAction در مدل Competition، برای سهمیه‌های خریداری‌شده رکوردهای Participant ایجاد می‌کند. هر سهمیه یک ردیف مستقل است؛ بنابراین تعداد ردیف‌ها لزوماً برابر تعداد کاربران یکتا نیست.
10. پس از ثبت مشارکت، رویداد RegisterCompetition برای اعلان ثبت‌نام و بررسی درصد ظرفیت dispatch می‌شود.

منابع: app/Competition/Commands/Frontend/BuyTicketCommand.php، app/Rules/CheckBanUser.php، app/Rules/Restrictions.php، app/Models/Competition/Competition.php، app/Listeners/Competition/RegisterCompetitionListener.php، app/Listeners/Competition/CapacityPercentageCompetitionListener.php

نکته دامنه: BuyTicketCommand خودِ deadline ثبت‌نام را صریحاً کنترل نمی‌کند؛ purchasable نیز در مدل بر وضعیت عضوگیری و ظرفیت تکیه دارد. مسیر Order/Payment باید در مرحله 08 از نظر اعمال deadline تطبیق داده شود. همچنین CheckBanUser بر اساس creator_id بررسی می‌کند، نه competition_id؛ این رفتار در کد مشاهده‌شده به سطح برگزارکننده نزدیک است.

### WF-004 — دعوت به رقابت

1. InvitePlayerCommand اعتبارسنجی نوع دعوت، ظرفیت، قابل‌خرید بودن رقابت و خوددعوت‌نکردن را انجام می‌دهد.
2. برای کاربر ثبت‌شده، InviteRegisteredUserStrategy و UserInviter استفاده می‌شوند؛ حضور قبلی در رقابت و محدودیت COMPETITION_BLOCK بررسی می‌شود.
3. برای شماره ثبت‌نشده، InviteUnregisteredUserStrategy مسیر OTP را اجرا و رکورد Unregistered را ایجاد می‌کند؛ ادامه تبدیل دعوت به Participant نیازمند تطبیق کامل callback است.
4. ایجاد Invite از InviteObserver رویداد InvitedToCompetitionEvent را dispatch می‌کند و شنونده برای فرد دعوت‌شده اعلان می‌فرستد.
5. پاسخ دعوت در NotificationController بررسی می‌شود. در حالت pending و purchasable، پذیرش به participateAction و status=3 می‌رسد؛ رد دعوت status=2 می‌گیرد.
6. accessor وضعیت Invite اگر رقابت دیگر purchasable نباشد، status را 0 می‌کند و همان تغییر را ذخیره می‌کند.

منابع: app/Competition/Commands/InvitePlayerCommand.php، app/Competition/Commands/InviteUser/InviteRegisteredUserStrategy.php، app/Competition/Commands/InviteUser/InviteUnregisteredUserStrategy.php، app/Competition/Commands/InviteUser/Traits/UserInviter.php، app/Models/Invite.php، app/Observers/InviteObserver.php، app/Http/Controllers/Dashboard/NotificationController.php

تفاوت مهم: مسیر پذیرش دعوت به participateAction می‌رسد و در کد بررسی‌شده همان اعتبارسنجی کامل BuyTicketCommand برای محدودیت سنی/مکانی/رتبه، شناسه پلتفرم و محرومیت برگزارکننده دوباره اجرا نمی‌شود. دامنه و قصد این تفاوت نیازمند تأیید است.

### WF-005 — تولید بازی‌ها در سه قالب

#### حذفی

1. ShuffleCompetitionCommand مجوز shuffle را بررسی می‌کند.
2. در گام اول، CreateEliminationMatches dispatch می‌شود.
3. شنونده CreateEliminationMatch تعداد جایگاه‌ها را تا توان بعدی 2 افزایش می‌دهد، جایگاه‌های Bye می‌سازد، بازیکنان را تصادفی جابه‌جا و به جفت‌ها تقسیم می‌کند.
4. رکوردهای Matches در step=1 ساخته می‌شوند؛ fixNullMatches و autoResolveByes فراخوانی می‌شوند.
5. ShuffleCompetitionCommand نیز پس از برگشت از event، autoResolveByes را فراخوانی می‌کند.
6. برنده بازی‌های دارای Bye می‌تواند بدون بازی به مرحله بعد منتقل شود.

#### گروهی

1. MakeGroupsCompetitionCommand داده گروه و تعداد صعودکنندگان را از meta می‌خواند.
2. GameOrganizer ابتدا فهرست شرکت‌کنندگان را تصادفی می‌کند.
3. در حالت معمول، شرکت‌کنندگان بر اساس تعداد گروه و اندازه تعریف‌شده توزیع می‌شوند؛ اندازه گروه آخر بر اساس باقی‌مانده محاسبه می‌شود.
4. برای هر گروه، همه جفت‌های ممکن یک بازی ایجاد می‌کنند.
5. فراخوانی makeMatchesForGroupingCompetition مقدار isHomeAndAway را به‌صورت false به createGroupMatches می‌دهد؛ بنابراین در این مسیر بازی برگشت گروهی تولید نمی‌شود.
6. گروه‌ها، اتصال شرکت‌کنندگان و GroupMatchها در تراکنش ذخیره می‌شوند.
7. شاخه elimination_mode=double در groupingParticipants به جای ساخت گروه‌های A/B/... یک گروه Winners شامل همه شرکت‌کنندگان می‌سازد و گروه Losers خالی را حذف می‌کند.

#### لیگ

1. DrawLeagueCompetitionCommand شرکت‌کنندگان را تصادفی مرتب می‌کند.
2. الگوریتم circle/round-robin بازی‌های هفته‌ها را می‌سازد؛ مقدار پیش‌فرض isDoubleRound=true است و دور برگشت با جابه‌جایی میزبان/مهمان تولید می‌شود.
3. با وجود کد افزودن تیم فرضی برای تعداد فرد، invokeDrawing قبل از اجرای الگوریتم تعداد فرد را رد می‌کند.
4. LeagueWeek و LeagueMatchها ذخیره می‌شوند؛ ترتیب هفته‌ها در داده ثبت می‌شود.

منابع: app/Competition/Commands/ShuffleCompetitionCommand.php، app/Listeners/Match/CreateEliminationMatch.php، app/Competition/GameOrganizer.php، app/Competition/Commands/MakeGroupsCompetitionCommand.php، app/Competition/Commands/DrawLeagueCompetitionCommand.php

**قید مهم درباره دوحذفی:** وجود فیلد elimination_mode و شاخه‌ای با نام double مشاهده شد؛ اما در شنونده تولید براکت حذفی، مسیر مستقل براکت بازندگان/Losers و منطق بازگشت بازنده‌ها مشاهده نشد. بنابراین پشتیبانی واقعی از double-elimination در این مرحله تأیید نمی‌شود. این نتیجه محدود به مسیرهای بررسی‌شده است.

### WF-006 — زمان‌بندی بازی

1. بازیکن مجاز به حضور در همان بازی، زمان پیشنهادی را ارسال می‌کند؛ MatchTimeConversation با status=0 ذخیره می‌شود.
2. طرف مقابل پیشنهاد زمان را در MatchResponseService می‌بیند و می‌تواند آن را بپذیرد.
3. پذیرش در confirmTime داخل تراکنش، رکورد بازی و پیشنهاد را قفل می‌کند؛ start_at ثبت و status پیشنهاد 1 می‌شود.
4. MatchTimeConversationObserver در ایجاد/تغییر status به 1 رویداد MatchTimeConversationStatusUpdatedToAccept را dispatch می‌کند؛ UpdateFinalTimeForMatch زمان بازی را روی match ثبت و status=7 می‌کند.
5. اگر مدیر دارای SET_TIME باشد، می‌تواند زمان را مستقیم ثبت کند.
6. اگر دو پیشنهاد از دو بازیکن وجود داشته و توافقی حاصل نشده باشد، مسیر isThird درخواست تصمیم برگزارکننده را ایجاد می‌کند؛ pendingOrganizerTimeTasks وظیفه مدیر را نمایش می‌دهد.
7. SetTimeCompetitionCommand مهلت سطح مرحله را ذخیره می‌کند: در حذفی برای step، در گروهی روی گروه‌ها و در لیگ روی هفته. برای رقابت آزمایشی، مسیر ذخیره مهلت متفاوت است.
8. SetFinalTimeForMatchEvent لاگ و اعلان زمان را برای شرکت‌کنندگان ایجاد می‌کند.

منابع: app/Competition/Commands/SetTimeMatchCommand.php، app/Services/Match/MatchResponseService.php، app/Observers/MatchTimeConversationObserver.php، app/Listeners/Match/UpdateFinalTimeForMatch.php، app/Competition/Commands/SetTimeCompetitionCommand.php، app/Services/Match/MatchDeadlineService.php

### WF-007 — ثبت و تأیید نتیجه

1. SetResultCompetitionCommand بازی را از نوع رقابت پیدا می‌کند و canSetResult، ترتیب هفته‌های قبلی لیگ، وضعیت پایان بازی و حضور کاربر در بازی را بررسی می‌کند.
2. مدیر دارای SET_RESULT می‌تواند نتیجه را مستقیم ثبت کند؛ بازیکن عادی نتیجه را به‌صورت proposal برای تأیید حریف می‌فرستد.
3. نتیجه پیشنهادی دارای امتیاز میزبان/مهمان، برنده، ارسال‌کننده و status=0 است.
4. حریف می‌تواند پیشنهاد را تأیید یا رد کند. تأیید در confirmResult تراکنش و قفل رکوردها را به کار می‌گیرد، invokeSetResult را اجرا و proposal را accepted می‌کند.
5. رد نتیجه status=2 و responder_id را ثبت می‌کند و کاربر را به مسیر ثبت شکایت هدایت می‌کند.
6. در ثبت مستقیم، اگر هر دو امتیاز عددی و متفاوت باشند، امتیاز بالاتر برنده می‌شود؛ اگر امتیازها برابر باشند، مقدار winner یا tie تعیین‌کننده است؛ در نبود امتیاز، انتخاب host/guest یا tie استفاده می‌شود.
7. نتیجه نهایی end_at را ثبت و status=5 می‌کند؛ نتیجه غیرنهایی status=3 و end_at=null باقی می‌ماند.
8. رویداد SetMatchResult لاگ رقابت و اعلان به دو بازیکن و دنبال‌کنندگان رقابت را فعال می‌کند.
9. در لیگ، ثبت نتیجه هفته بعد تا پایان بازی‌های هفته‌های قبلی مسدود است.

منابع: app/Competition/Commands/SetResultCompetitionCommand.php، app/Services/Match/MatchResponseService.php، app/Models/MatchResultProposal.php، app/Listeners/Match/SetMatchResultListener.php

نکته اعتبارسنجی: متد validator در SetResultCompetitionCommand تعریف شده، اما در مسیر execute بررسی‌شده فراخوانی آن مشاهده نشد. بنابراین قواعدی مانند سقف امتیاز و Rule مربوط به Winner از همین متد به‌تنهایی تضمین‌شده نیستند. در مسیر پیشنهاد بازیکن نیز canHaveTieResult پیش از ذخیره proposal بدون امتیازها فراخوانی می‌شود؛ رفتار تساوی در مرحله نهایی‌سازی با مسیر ثبت مستقیم یکسان نیست.

### WF-008 — پیشروی مرحله گروهی

1. NewStepCompetitionCommand تنها زمانی ادامه می‌دهد که canMakeNewStep برقرار باشد؛ در گروهی، تمام بازی‌های گروه باید پایان یافته باشند.
2. رتبه هر گروه با calculateGroupRankings محاسبه می‌شود.
3. امتیاز پایه در GroupBaseCompetitionStrategy برابر 3 برای برد و 1 برای مساوی است؛ باخت امتیاز ندارد.
4. ترتیب تساوی بر اساس winnerRules بین face_to_face_game و goal_difference انتخاب می‌شود.
5. به تعداد count_of_each_group_goNext از هر گروه صعود می‌کنند؛ pivotهای rank و allow_to_go_next_step ثبت می‌شوند.
6. شرکت‌کنندگان حذف‌شده اعلان می‌گیرند.
7. step رقابت به مرحله حذفی تغییر می‌کند و CreateEliminationMatches برای شرکت‌کنندگان صعودکننده اجرا می‌شود.

منابع: app/Competition/Commands/NewStepCompetitionCommand.php، app/Competition/Traits/Match/GroupRanking.php، app/Services/WinnerRulesManager.php، app/Competition/Strategies/GroupBaseCompetitionStrategy.php

### WF-009 — پیشروی حذفی و پایان رقابت

1. NewStepCompetitionCommand بازی‌های مرحله جاری را بر اساس created_at مرتب می‌کند.
2. برندگان به ترتیب براکت جمع می‌شوند؛ بازندگان برای اعلان حذف نگهداری می‌شوند.
3. اگر مرحله نهایی تشخیص داده شود و یک برنده باقی بماند، endAction فراخوانی می‌شود.
4. در صورت فعال بودن third_place، بازی رده سوم از بازندگان مرحله نهایی ساخته می‌شود و بازی فینال در step بعدی قرار می‌گیرد.
5. در غیر این صورت، برندگان بازی‌های مجاور در براکت با هم جفت می‌شوند و مرحله جدید ساخته می‌شود.
6. placementCalculator بعد از پردازش مرحله اجرا می‌شود.
7. endAction پس از کنترل پایان بازی‌ها، نشانگر ranksAreSet را ثبت، placementCalculator و SetMedals و SetAwards را اجرا، دارایی‌های ورودی را آزاد و status=FINISHED و end_at را ثبت می‌کند.
8. در CompetitionUpdated، تغییر وضعیت پایان می‌تواند اعلان و پست پایان رقابت را فعال کند.

منابع: app/Competition/Commands/NewStepCompetitionCommand.php، app/Models/Competition/Competition.php، app/Services/AwardsManager.php، app/Listeners/Competition/HandleCompetitionUpdateNotification.php

در placementCalculator، جایگاه سوم و چهارم در صورت وجود بازی سوم از نتیجه آن گرفته می‌شود؛ سایر جایگاه‌ها بر اساس countWins مرتب می‌شوند. در کد بررسی‌شده، معیار ثانویه مشخصی برای تساوی countWins در این تابع دیده نشد.

### WF-010 — پایان لیگ

1. canMakeNewStep پایان را فقط در صورت تکمیل بازی‌ها و برقرار بودن شروط لیگ مجاز می‌کند.
2. NewStepCompetitionCommand در شاخه لیگ endAction را در تراکنش فراخوانی می‌کند.
3. LeagueBaseCompetitionStrategy رتبه‌ها را با GroupRanking محاسبه می‌کند و updateParticipantPlacement جایگاه شرکت‌کنندگان را ذخیره می‌کند.
4. این به‌روزرسانی در renderMatchView نیز فراخوانی می‌شود؛ بنابراین نمایش صفحه مدیریت لیگ می‌تواند placement را در پایگاه داده تغییر دهد.
5. جزئیات جایزه و دارایی به مرحله 08 ارجاع داده می‌شود.

منابع: app/Competition/Commands/NewStepCompetitionCommand.php، app/Competition/Strategies/LeagueBaseCompetitionStrategy.php، app/Competition/Traits/Match/GroupRanking.php

### WF-011 — انصراف شرکت‌کننده

1. TournamentWithdrawalPolicyCommand رکوردهای فعال کاربر در رقابت را می‌گیرد و امکان انصراف را بررسی می‌کند.
2. اگر بازه بازپرداخت برقرار باشد، سهمیه‌های انتخاب‌شده حذف می‌شوند و مسیر بازپرداخت ثبت‌نام اجرا می‌شود؛ در صورت وجود قرعه قبلی و امکان shuffle، براکت/گروه/لیگ دوباره تولید می‌شود.
3. اگر بازپرداخت مجاز نباشد ولی هنوز بازی ساخته نشده باشد، شرکت‌کننده حذف می‌شود تا ظرفیت آزاد شود.
4. اگر بازی وجود داشته باشد، برای هر بازی بازِ شرکت‌کننده نتیجه باخت خودکار 0–3 یا 3–0 ثبت و وضعیت Participant به CANCELED تغییر می‌کند.
5. رویداد WithdrawCompetition dispatch می‌شود.

منابع: app/Competition/Commands/User/TournamentWithdrawalPolicyCommand.php، app/Models/Competition/Competition.php، app/Listeners/Competition/WithdrawCompetitionListener.php

قواعد مبلغ، ترتیب بازپرداخت سفارش‌ها و کیف پول در مرحله 08 بررسی می‌شوند. متد isParticipantAllowRefund از diffInHours بدون تعیین صریح جهت زمانی استفاده می‌کند؛ تفسیر دقیق مرز زمانی نیازمند آزمون نسخه Carbon و سناریوهای تاریخی/آینده است.

### WF-012 — لغو کل رقابت

1. CancelCompetitionCommand ابتدا canCancelAction را بررسی می‌کند.
2. در تراکنش، سفارش‌های ثبت‌نام، جوایز مسدودشده و در شرایط مربوط دارایی لغو پردازش می‌شوند.
3. اگر فرایند داخلی true برگرداند، وضعیت رقابت CANCELED می‌شود.
4. تغییر وضعیت از CompetitionObserver به CompetitionUpdated می‌رسد و شنونده مربوطه اعلان/لاگ را پردازش می‌کند.

منابع: app/Competition/Commands/CancelCompetitionCommand.php، app/Models/Competition/Competition.php، app/Services/Competition/CompetitionApprovalService.php، app/Listeners/Competition/HandleCompetitionUpdateNotification.php

مشاهده کد: invokeCancelCompetition خطا را می‌گیرد و false برمی‌گرداند؛ execute فقط در صورت true وضعیت را لغو می‌کند، اما پاسخ نهایی execute در کد بررسی‌شده همچنان ok=true است. همچنین checkDeadLineForCancel کلیدهای گزینه online/offline را با نام متقابل انتخاب می‌کند. اثر عملی این موارد نیازمند تطبیق تنظیمات و آزمون است.

### WF-013 — ثبت و رسیدگی شکایت نتیجه

1. رد نتیجه از MatchResponseService مسیر تیکت مرتبط با match و competition را برمی‌گرداند.
2. TicketController::prepareComplaint بازی، شرکت‌کننده، حریف و مهلت شکایت را بررسی و Complaint را ایجاد می‌کند.
3. شکایت به تیکت مرتبط می‌شود و دسته/دپارتمان ویژه رسیدگی رقابت را می‌گیرد.
4. ComplaintStatus از pending آغاز می‌شود؛ برگزارکننده/مدیر مجاز وضعیت‌های اولیه را تغییر می‌دهد.
5. در وضعیت‌های ارجاع به مدیرکل، مسیر رسیدگی مدیریتی فعال می‌شود.
6. ComplaintService::canComplaint رقابت آنلاین را شرط می‌کند؛ در مسیر prepareComplaint بررسی‌شده، کنترل مستقیم is_online در همان متد دیده نشد. اتصال کنترل سرویس به تمام مسیرهای ورودی باید در runtime تطبیق داده شود.
7. getEndTime مهلت را به پایان مرحله بعدی مرتبط می‌کند؛ اگر مهلت مرحله بعد null باشد، complaintDeadlinePassed در کد بررسی‌شده false می‌ماند.

منابع: app/Services/Complaint/ComplaintService.php، app/Http/Controllers/Dashboard/TicketController.php، app/Http/Controllers/Dashboard/ComplaintController.php، app/Models/Traits/MatchModelTrait.php، app/Enums/ComplaintStatus.php

### WF-014 — پست دیوار و انتشار

1. ProfileController پست را برای دیوار خود کاربر یا دیوار کاربر دیگر ایجاد می‌کند.
2. پست روی دیوار خود نویسنده با publish=1 و پست روی دیوار دیگری با publish=0 ذخیره می‌شود.
3. صاحب دیوار می‌تواند پست در انتظار را تأیید کند؛ تغییر publish به 1 رویداد تگ کاربران را فعال می‌کند.
4. TweetObserver محدودیت POST_ON_WALL_BLOCK و POST_ON_ANY_WALL_BLOCK را بر اساس مقصد پست بررسی می‌کند.
5. صاحب دیوار در query خود پست‌های منتشرشده و در انتظار را می‌بیند؛ سایر مشاهده‌کنندگان در مسیر بررسی‌شده به publish=1 محدود می‌شوند.
6. کامنت‌گذاری به وضعیت comments_closed و محدودیت COMMENT_BLOCK وابسته است؛ CommentObserver برای نظر منتشرنشده اعلان مدیریتی می‌فرستد.
7. بازنشر فقط برای پست منتشرشده و با جلوگیری از بازنشر تکراری همان پست توسط همان کاربر انجام می‌شود.

منابع: app/Http/Controllers/Frontend/ProfileController.php، app/Models/Tweet.php، app/Observers/TweetObserver.php، app/Observers/CommentObserver.php، app/Http/Controllers/api/LikeController.php

### WF-015 — دنبال‌کردن، تعامل و ذخیره محتوا

1. دنبال‌کردن کاربر عمومی، ایجاد Like با action=follow است.
2. برای پروفایل خصوصی، به جای follow مستقیم، action=follow_request ایجاد و اعلان درخواست ارسال می‌شود.
3. صاحب پروفایل درخواست را می‌پذیرد یا رد می‌کند؛ پذیرش، follow واقعی را ایجاد می‌کند.
4. بلاک دوطرفه مانع دنبال‌کردن می‌شود.
5. لایک و دیسلایک متقابل‌اند؛ هر کدام پیش از ثبت، action مخالف را حذف می‌کند.
6. رأی FAQ یک‌بار برای هر کاربر ثبت می‌شود؛ امتیاز BlogPost با firstOrNew قابل به‌روزرسانی است.
7. ذخیره محتوا با action=save انجام می‌شود. متد unfollow در User هم action=follow و هم action=save را حذف می‌کند؛ معنای این ترکیب در رابط باید تأیید شود.
8. endpointهای تعامل، محدودیت تأیید شماره تلفن و کنترل ضد هرزنامه یکسان ندارند؛ جزئیات در مرحله 03/09 و امنیت بررسی می‌شود.

منابع: app/Http/Controllers/api/LikeController.php، app/Models/User.php، app/Models/Like.php، app/Http/Controllers/Dashboard/NotificationController.php، app/Services/AntiSpamService.php

### WF-016 — تیکت پشتیبانی و گزارش کاربر

1. TicketService تیکت را برای کاربر ایجاد، دپارتمان را متصل و پیام اولیه را ذخیره می‌کند.
2. پیام شامل متن پاک‌سازی‌شده و پیوست‌ها است؛ وضعیت تیکت از طریق TicketService و Observer/Listenerها تغییر می‌کند.
3. پیوست‌های TicketService در کد بررسی‌شده روی disk عمومی ذخیره می‌شوند؛ دسترسی و سیاست فایل در مرحله 11 بررسی می‌شود.
4. UserReportCommandService.createReport در سطح سرویس، DTO شامل reporter_id، reported_user_id، message و status=PENDING می‌پذیرد و گزارش خود کاربر از خودش را رد می‌کند؛ اما UserReportController::store در کد بررسی‌شده دو آرگومان scalar به آن می‌فرستد، درحالی‌که امضای سرویس یک UserReportDTO می‌خواهد. بنابراین موفقیت مسیر HTTP ایجاد گزارش تأیید نشده و قرارداد controller/service ناسازگار است.
5. مدیر وضعیت گزارش را از پنل مدیریت تغییر می‌دهد؛ updateReportStatus مقدار status را به‌صورت integer می‌پذیرد و در سرویس بررسی‌شده اعتبارسنجی enum ندارد.

منابع: app/Services/Ticket/TicketService.php، app/Http/Controllers/Admin/UserReportController.php، app/Services/UserReport/Command/UserReportCommandService.php، app/Enums/ReportStatusEnum.php

### WF-017 — گذارهای زمان‌بندی‌شده

1. UpdateCompetitionStatusJob هر دقیقه اجرا می‌شود.
2. اگر start_at وجود داشته و هنوز در آینده باشد، status عضوگیری می‌شود؛ پس از زمان شروع، status وقفه یا در حال اجرا بر اساس وجود بازی در حال اجرا می‌شود.
3. اگر شرط end_at=null و start_at غیرnull برقرار نباشد، status در کد به FINISHED تنظیم می‌شود؛ این شامل رکورد بدون start_at نیز می‌شود.
4. فرمان matches:auto-confirm هر دقیقه اجرا می‌شود.
5. پیشنهاد زمان یک‌طرفه، اگر تا 60 دقیقه مانده به پایان مهلت مرحله پاسخ نگرفته باشد و شروط زمان را داشته باشد، خودکار تأیید می‌شود.
6. پیشنهاد نتیجه‌ای که پیش از مهلت ثبت/ویرایش شده و تا پایان مهلت پاسخ نگرفته باشد، خودکار نهایی می‌شود؛ پیشنهاد ردشده خودکار نهایی نمی‌شود.
7. خطای هر بازی در MatchDeadlineService ثبت می‌شود و مانع پردازش سایر بازی‌ها نمی‌شود.

منابع: app/Console/Kernel.php، app/Jobs/UpdateCompetitionStatusJob.php، app/Console/Commands/AutoConfirmMatches.php، app/Services/Match/MatchDeadlineService.php، app/Services/Match/MatchResponseService.php

## ۵. قواعد کسب‌وکار استخراج‌شده

| شناسه | قاعده مشاهده‌شده | حوزه |
|---|---|---|
| BR-001 | قابل‌مشاهده بودن رقابت به publish و approval_status وابسته است. | انتشار |
| BR-002 | رقابت پیش‌نویس و رقابت منتشرشده مسیرهای متفاوتی برای پردازش جوایز/دارایی دارند. | ایجاد |
| BR-003 | ویرایش رقابت قابل‌مشاهده توسط غیرمدیر در revision نگهداری می‌شود. | بازبینی |
| BR-004 | ثبت‌نام عادی رقابت آزمایشی را نمی‌پذیرد. | ثبت‌نام |
| BR-005 | سهمیه‌های متعدد کاربر به صورت چند Participant مستقل ذخیره می‌شوند. | ثبت‌نام |
| BR-006 | محدودیت‌های سنی، مکانی، جنسیتی و رتبه بازی در BuyTicketCommand به Rule مربوطه واگذار می‌شوند. | ثبت‌نام |
| BR-007 | محرومیت CompetitionBan بر اساس برگزارکننده جست‌وجو می‌شود. | محرومیت |
| BR-008 | دعوت پذیرفته‌شده به participateAction می‌رسد. | دعوت |
| BR-009 | حذفی برای براکت از توان بعدی 2 و Bye استفاده می‌کند. | قرعه |
| BR-010 | گروه‌ها به‌صورت تصادفی تشکیل می‌شوند و تعداد صعودکنندگان برای هر گروه از meta خوانده می‌شود. | گروهی |
| BR-011 | امتیاز پایه گروهی 3 برای برد و 1 برای مساوی است. | رتبه گروه |
| BR-012 | لیگ در مسیر فعلی فقط با تعداد زوج شرکت‌کننده قرعه‌کشی می‌شود؛ الگوریتم تولید رفت/برگشت را پیش‌فرض دارد. | لیگ |
| BR-013 | نتیجه پیشنهادی بازیکن قبل از نهایی‌شدن نیازمند پاسخ حریف است. | نتیجه |
| BR-014 | ثبت نتیجه هفته لیگ به پایان هفته‌های قبلی وابسته است. | لیگ |
| BR-015 | انصراف پس از ایجاد بازی‌های باز می‌تواند با ثبت باخت خودکار همراه شود. | انصراف |
| BR-016 | پایان رقابت به اتمام بازی‌های لازم و شروط مرحله نهایی وابسته است. | پایان |
| BR-017 | شکایت نتیجه به مسابقه، شرکت‌کننده و مهلت مرحله وابسته است. | شکایت |
| BR-018 | پست روی دیوار دیگری ابتدا در حالت publish=0 ایجاد می‌شود. | شبکه اجتماعی |
| BR-019 | دنبال‌کردن پروفایل خصوصی به صورت درخواست ذخیره می‌شود. | شبکه اجتماعی |
| BR-020 | تأیید خودکار زمان/نتیجه در مسیر بررسی‌شده برای رقابت آنلاین، غیرآزمایشی و پایان‌نیافته اعمال می‌شود؛ شرط صریح status=IN_PROGRESS در followsDeadlines دیده نشد. | زمان‌بندی |

## ۶. یافته‌های ناسازگاری و رفتارهای نیازمند تأیید

این موارد توصیف کد هستند، نه حکم درباره رفتار production و نه پیشنهاد اصلاح.

1. ثبت‌نام: displayStatus مهلت ثبت‌نام را نمایش می‌دهد، اما purchasable در مدل بر status عضوگیری و ظرفیت تکیه دارد. اعمال نهایی deadline در مسیر پرداخت باید مرحله 08 بررسی شود.
2. دوحذفی: فیلد elimination_mode وجود دارد؛ اما براکت‌ساز حذفی بررسی‌شده مسیر جداگانه‌ای برای براکت بازندگان ندارد. شاخه double در گروه‌ساز یک گروه Winners می‌سازد.
3. گروهی: wrapper تولید بازی‌های گروهی مقدار home-and-away را عملاً false می‌کند.
4. لیگ: منطق تولید Bye در الگوریتم وجود دارد، اما invokeDrawing تعداد فرد را قبل از فراخوانی الگوریتم رد می‌کند.
5. رتبه گروهی: NewStepCompetitionCommand قواعد winnerRules را مستقیم می‌خواند و در نبود آن‌ها priority تهی می‌شود؛ runRatingForGroupMatches ورودی string می‌خواهد.
6. رتبه گروهی: calculateHeadToHead بازی‌های بدون end_at را در حلقه محاسبه رو در رو حذف نمی‌کند، هرچند محاسبه امتیاز اصلی آن‌ها را نادیده می‌گیرد.
7. رتبه گروهی: renderRankingTabView در GroupBaseCompetitionStrategy پیش از استفاده از getGroupMatchesDetails، setGroups را در همان متد فراخوانی نمی‌کند.
8. رتبه لیگ: renderMatchView جایگاه‌ها را در زمان نمایش صفحه به‌روزرسانی می‌کند.
9. نتیجه: validator در SetResultCompetitionCommand تعریف شده اما در execute بررسی‌شده فراخوانی نمی‌شود.
10. رتبه‌بندی: adapter موتور UniversalRanking برای بازی گروهی نوع team را به کار می‌گیرد؛ شناسه گروه از رابطه به‌صورت object خوانده می‌شود و دو بازیکن یک گروه یک team مشترک دارند. سازگاری آن با Participant::teamId و شرط دو تیم در GameMatch نیازمند آزمون است.
11. رتبه‌بندی: GameConfig از آرایه خالی ساخته می‌شود؛ اتصال تنظیمات اختصاصی بازی در این مسیر مشاهده نشد.
12. رتبه‌بندی: buildUniversalStateFromSystem داده‌های games/gains/levels/histories را می‌سازد؛ مسیر SetResult بررسی‌شده فقط rank و meta مربوط به Game_Rank را ذخیره می‌کند. buildHistoryFromLogs لاگ‌هایی را می‌خواند که نویسنده آن در همین مسیر دیده نشد.
13. رتبه‌بندی: getUserGain از Competition::getRankForParticipants استفاده می‌کند؛ این متد برای رقابت دارای شرکت‌کننده در نسخه خوانده‌شده return نهایی ندارد و بخش محاسبه بعدی کامنت شده است.
14. وضعیت شرکت‌کننده: accessor وضعیت با خواندن matchها وضعیت را محاسبه و در DB ذخیره می‌کند؛ isPlaying شرط start_at در آینده را بررسی می‌کند.
15. وضعیت بازی: accessor وضعیت Match نیز بر اساس زمان و end_at مقدار status را بازسازی و ذخیره می‌کند؛ بنابراین خواندن وضعیت ممکن است side effect داشته باشد.
16. وضعیت رقابت: UpdateCompetitionStatusJob برای رکوردی که start_at ندارد وارد شاخه FINISHED می‌شود.
17. لغو: CancelCompetitionCommand در صورت شکست داخلی می‌تواند بدون تغییر status، پاسخ ok=true برگرداند.
18. لغو: checkDeadLineForCancel کلیدهای تنظیمات online/offline را در شاخه‌های متقابل انتخاب می‌کند.
19. شکایت: ComplaintService::canComplaint شرط آنلاین بودن دارد؛ کنترل همان شرط در prepareComplaint بررسی‌شده دیده نشد.
20. دعوت: پذیرش دعوت مسیر کامل اعتبارسنجی ثبت‌نام عادی را تکرار نمی‌کند.
21. گزارش کاربر: updateReportStatus در سرویس بررسی‌شده وضعیت را بدون اعتبارسنجی مقدارهای ReportStatusEnum ذخیره می‌کند.
22. دسترسی/حریم خصوصی: Q-052 درباره نمایش publish=0 در خوراک و صفحه جزئیات همچنان باز است؛ این سند فقط تفاوت queryهای بررسی‌شده را ثبت می‌کند.

## ۷. مرزهای ارجاع به مراحل دیگر

| حوزه | ادامه بررسی |
|---|---|
| پرداخت ثبت‌نام، سفارش، کیف پول، وجوه مسدود، کارمزد، جایزه و بازپرداخت | مرحله 08 |
| اعلان، پیامک، ایمیل، رویداد، صف، retry، API و سرویس بیرونی | مرحله 09 |
| کارت‌های توسعه و نیازمندی‌های اعلام‌شده | مرحله 10 |
| امنیت عملیاتی، کارایی، پشتیبان‌گیری، storage، scheduler و مهاجرت | مرحله 11 |
| ردیابی نهایی، SRS، تصمیم‌های دامنه و MVP/نسخه تکمیلی | مرحله 12 |

این سند معماری مطلوب یا تصمیم TO-BE ارائه نمی‌کند. هیچ قابلیت در این مرحله حفظ، حذف، اصلاح یا اولویت‌بندی نشده است.


## ۸. تکمیلات بازبینی کنترل نهایی

23. Participant::Newscore برای هر بازی که winner آن نه tie باشد و نه شناسه همین شرکت‌کننده، شمارنده lose را افزایش می‌دهد؛ بازی پایان‌نیافته با winner تهی نیز به شاخه lose می‌رسد. Participant::score بر همین Newscore متکی است؛ اثر بازی‌های باز بر امتیاز نیازمند تأیید است.
24. Participant::status از آرایه index-based برای عنوان استفاده می‌کند، درحالی‌که ParticipantStatus::FINISHED مقدار 3 دارد و index شماره 3 در آرایه متن «بازی ندارد» است. getStatusNameAttribute از enum استفاده می‌کند و عنوان متفاوتی می‌دهد.
25. قرارداد ایجاد گزارش کاربر بین UserReportController و UserReportCommandService ناسازگار است؛ controller دو آرگومان می‌فرستد، سرویس یک UserReportDTO می‌پذیرد. اجرای endpoint انجام نشده است.

منابع تکمیلی: app/Models/Participant.php، app/Enums/ParticipantStatus.php، app/Http/Controllers/Admin/UserReportController.php، app/Services/UserReport/Command/UserReportCommandService.php.
