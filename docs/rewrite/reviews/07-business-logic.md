# گزارش مرحله 07 — تحلیل منطق کسب‌وکار

شناسه: AT-RW-REV-07 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](../ANALYSIS-GUIDE.md)  
مستند اصلی: [WORKFLOWS.md](../WORKFLOWS.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای گردش‌های اصلی انجام شد؛ تأیید runtime، داده عملیاتی و آزمون سناریوها باز است.

## ۱. هدف و محدوده

مرحله 07 برای استخراج گردش‌های انتها به انتها، قواعد کسب‌وکار، محاسبات، گذار وضعیت‌ها، خطاها و وابستگی بین ماژول‌ها انجام شد. تمرکز اصلی بر موتور رقابت، چرخه عمر تورنمنت، ثبت‌نام و دعوت، تولید مسابقه، زمان و نتیجه، رتبه‌بندی، شکایت و تعامل اجتماعی بود.

این مرحله ادامه مراحل 01 تا 06 است؛ تحلیل رابط‌ها و نقش‌ها دوباره از ابتدا انجام نشد. از اسناد قبلی به عنوان نقشه ورود استفاده شد و کدهای پشت جریان‌ها به صورت ایستا دنبال شدند.

## ۲. منابع بررسی‌شده

### چرخه عمر، ایجاد و تأیید رقابت
- app/Competition/abstracts/BaseCompetitionStrategy.php
- app/Competition/CompetitionStrategyFactory.php
- app/Competition/Traits/CompetitionStore.php
- app/Competition/Traits/CompetitionUpdate.php
- app/Services/CompetitionService.php
- app/Services/Competition/CompetitionApprovalService.php
- app/Services/WinnerRulesManager.php
- app/Services/RestrictionsManager.php
- app/Services/RetryChancesManager.php
- app/Models/Competition/Competition.php
- app/Models/Competition/CompetitionRevision.php
- app/Models/Traits/CompetitionModelTrait.php
- app/Enums/CompetitionStatus.php
- app/Models/Enums/CompetitionApprovalStatus.php

### ثبت‌نام، دعوت، قرعه و مراحل
- app/Competition/Commands/Frontend/BuyTicketCommand.php
- app/Competition/Commands/InvitePlayerCommand.php
- app/Competition/Commands/InviteUser/InviteRegisteredUserStrategy.php
- app/Competition/Commands/InviteUser/InviteUnregisteredUserStrategy.php
- app/Competition/Commands/InviteUser/CompetitionValidator.php
- app/Competition/Commands/InviteUser/InviteRequestValidator.php
- app/Competition/Commands/InviteUser/Traits/UserInviter.php
- app/Competition/Commands/User/TournamentWithdrawalPolicyCommand.php
- app/Competition/Commands/ShuffleCompetitionCommand.php
- app/Competition/Commands/MakeGroupsCompetitionCommand.php
- app/Competition/Commands/DrawLeagueCompetitionCommand.php
- app/Competition/Commands/NewStepCompetitionCommand.php
- app/Competition/GameOrganizer.php
- app/Competition/Strategies/EliminationBaseCompetitionStrategy.php
- app/Competition/Strategies/GroupBaseCompetitionStrategy.php
- app/Competition/Strategies/LeagueBaseCompetitionStrategy.php
- app/Listeners/Match/CreateEliminationMatch.php
- app/Models/Participant.php
- app/Models/Invite.php
- app/Models/Competition/Grouping/CompetitionGroup.php

### زمان، نتیجه، رتبه و پایان
- app/Competition/Commands/StartCompetitionCommand.php
- app/Competition/Commands/SetTimeCompetitionCommand.php
- app/Competition/Commands/SetTimeMatchCommand.php
- app/Competition/Commands/SetResultCompetitionCommand.php
- app/Competition/Commands/CommandHandler.php
- app/Services/Match/MatchResponseService.php
- app/Services/Match/MatchDeadlineService.php
- app/Console/Commands/AutoConfirmMatches.php
- app/Jobs/UpdateCompetitionStatusJob.php
- app/Models/Traits/MatchModelTrait.php
- app/Models/MatchResultProposal.php
- app/Models/MatchTimeConversation.php
- app/Observers/MatchTimeConversationObserver.php
- app/Listeners/Match/UpdateFinalTimeForMatch.php
- app/Competition/Traits/Match/GroupRanking.php
- app/Services/AwardsManager.php
- app/Models/Competition/Elimination/Matches.php
- app/Models/Competition/Grouping/GroupMatch.php
- app/Models/Competition/Leauge/LeagueMatch.php
- app/Models/Competition/Leauge/LeagueWeek.php
- app/UniversalRanking/GameMatch.php
- app/UniversalRanking/Participant.php
- app/UniversalRanking/GameConfig.php
- app/UniversalRanking/UniversalRankingService.php

### شکایت، شبکه اجتماعی، پشتیبانی و گزارش
- app/Services/Complaint/ComplaintService.php
- app/Http/Controllers/Dashboard/TicketController.php
- app/Http/Controllers/Dashboard/ComplaintController.php
- app/Models/Traits/MatchModelTrait.php
- app/Enums/ComplaintStatus.php
- app/Http/Controllers/Frontend/ProfileController.php
- app/Http/Controllers/api/LikeController.php
- app/Http/Controllers/Dashboard/NotificationController.php
- app/Models/User.php
- app/Models/Tweet.php
- app/Observers/TweetObserver.php
- app/Observers/CommentObserver.php
- app/Observers/LikeablesObserver.php
- app/Services/Ticket/TicketService.php
- app/Http/Controllers/Admin/UserReportController.php
- app/Services/UserReport/Command/UserReportCommandService.php
- app/Services/UserReport/Query/UserReportQueryService.php
- app/Enums/ReportStatusEnum.php

### رویدادها و اثرات جانبی
- app/Providers/EventServiceProvider.php
- app/Observers/CompetitionObserver.php
- app/Observers/ParticipateObserver.php
- app/Observers/InviteObserver.php
- app/Listeners/Competition/HandleCompetitionUpdateNotification.php
- app/Listeners/Competition/RegisterCompetitionListener.php
- app/Listeners/Competition/WithdrawCompetitionListener.php
- app/Listeners/Competition/InvitedCompetitionListener.php
- app/Listeners/Match/SetMatchResultListener.php
- app/Listeners/Match/SendNotificationAndSelCompetitionLogToParticipants.php
- app/Console/Kernel.php

## ۳. خروجی مرحله

- [WORKFLOWS.md](../WORKFLOWS.md): گردش‌های اصلی، وضعیت‌ها، قواعد کسب‌وکار، مرزهای مرحله‌ای و یافته‌های ناسازگاری.
- [OPEN-QUESTIONS.md](../OPEN-QUESTIONS.md): پرسش‌های جدید Q-085 به بعد و ریسک‌های مرحله 07.

## ۴. یافته‌های کلیدی

1. چرخه عمر رقابت از چرخه انتشار/تأیید جداست. قابل‌مشاهده بودن رقابت به publish و approval_status وابسته است؛ status چرخه جداگانه با زمان‌بندی به‌روزرسانی می‌شود.
2. سه راهبرد اصلی حذفی، گروهی و لیگ در CompetitionStrategyFactory وجود دارند؛ مراحل بعدی گروهی به مرحله حذفی منتقل می‌شود.
3. فیلد elimination_mode و شاخه double وجود دارند، اما در مسیر بررسی‌شده تولید براکت حذفی، براکت بازندگان و چرخه کامل double-elimination مشاهده نشد. ادعای پشتیبانی عملیاتی از دوحذفی در این مرحله تأیید نمی‌شود.
4. گروه‌ها با ترتیب تصادفی شرکت‌کنندگان ساخته می‌شوند. wrapper فعلی تولید بازی‌های گروهی، مقدار home-and-away را false می‌کند.
5. لیگ رفت/برگشت را به صورت پیش‌فرض تولید می‌کند، اما تعداد فرد شرکت‌کننده قبل از رسیدن به الگوریتمی که Bye می‌سازد رد می‌شود.
6. نتیجه بازیکن به صورت proposal ثبت می‌شود و تا پاسخ حریف نهایی نیست؛ رد نتیجه به مسیر شکایت هدایت می‌شود. برای رقابت آنلاین، زمان/نتیجه تأییدنشده می‌تواند با scheduler خودکار نهایی شود.
7. متد validator در SetResultCompetitionCommand تعریف شده، اما فراخوانی آن در execute بررسی‌شده مشاهده نشد. قواعد ورودی در این مسیر نیازمند آزمون مستقل هستند.
8. اتصال موتور UniversalRanking به GroupMatch از نظر نوع رقابت، teamId و وضعیت ذخیره‌سازی state نیازمند آزمون است؛ در کد، نوع team برای گروهی و گروه مشترک دو بازیکن به موتور داده می‌شود.
9. پایان رقابت، جایگاه، مدال، جایزه و آزادسازی دارایی‌ها را به هم متصل می‌کند. منطق دقیق مبلغ و حسابداری در مرحله 08 بررسی می‌شود.
10. چند accessor وضعیت در مدل‌های Competition/Match/Participant با خواندن داده، وضعیت را محاسبه و ذخیره می‌کنند. همچنین renderMatchView لیگ placement را به‌روزرسانی می‌کند؛ بنابراین برخی مسیرهای ظاهراً خواندنی دارای اثر جانبی هستند.
11. ثبت شکایت به وضعیت آنلاین، شرکت‌کننده و مهلت وابسته است؛ اتصال شرط آنلاین بودن به تمام مسیرهای ایجاد شکایت هنوز قطعی نشده است.
12. در شبکه اجتماعی، انتشار پست روی دیوار دیگران نیازمند تأیید صاحب دیوار است؛ دنبال‌کردن پروفایل خصوصی نیز درخواست جداگانه دارد.

## ۵. پوشش و محدودیت‌ها

| حوزه | سطح بررسی | وضعیت |
|---|---|---|
| ایجاد، انتشار و revision رقابت | کنترلر/سرویس/مدل/رویداد | تحلیل ایستا انجام شد |
| ثبت‌نام و سهمیه | command/model/rules | تحلیل ایستا انجام شد؛ callback پرداخت به مرحله 08 |
| دعوت ثبت‌شده/ثبت‌نشده | strategy/model/observer/notification | مسیر اصلی بررسی شد؛ ادامه OTP ثبت‌نام‌نشده باز است |
| حذفی/گروهی/لیگ | factory/strategy/command/listener/model | الگوریتم‌ها بررسی شدند؛ آزمون الگوریتم اجرا نشد |
| زمان و نتیجه بازی | command/service/observer/job | مسیر اصلی و auto-confirm بررسی شد |
| رتبه و پایان | strategy/ranking/competition | منطق و نقاط ناسازگار استخراج شد؛ خروجی واقعی داده‌ای بررسی نشد |
| انصراف و لغو | command/model/event | مسیرها خوانده شدند؛ عملیات مالی اجرا نشد |
| شکایت | controller/service/model/status | مسیر اصلی بررسی شد؛ runtime guard کامل نشده |
| شبکه اجتماعی | controller/model/observer | مسیرهای منتخب پست، follow و تعامل بررسی شدند |
| تیکت و گزارش کاربر | service/controller/model | مسیرهای منتخب بررسی شدند |
| محیط عملیاتی و DB واقعی | — | بررسی نشده |
| route:list و مرورگر | — | اجرا نشده |
| آزمون خودکار و سناریوهای پذیرش | — | اجرا نشده |
| داده و سوابق واقعی مسابقات | — | بررسی نشده |

## ۶. مواردی که عمداً به مراحل بعد منتقل شدند

- قیمت، سفارش، پرداخت، callback، کیف پول، وجوه مسدود، کارمزد، جایزه و بازپرداخت: مرحله 08.
- ارسال واقعی اعلان، SMS/Email، queue، retry، API و سرویس‌های بیرونی: مرحله 09.
- نگاشت کارت‌های ترلو و نیازمندی‌های توسعه: مرحله 10.
- آزمون امنیتی/کارایی، scheduler در محیط واقعی، ذخیره‌سازی و مهاجرت: مرحله 11.
- تثبیت دامنه، SRS، ماتریس ردیابی و نقشه راه MVP/تکمیلی: مرحله 12.

## ۷. کنترل پایان مرحله

- [x] گردش‌های ایجاد و تأیید رقابت مستند شدند.
- [x] ثبت‌نام، دعوت، انصراف و لغو در سطح منطق کد مستند شدند.
- [x] الگوریتم‌های حذفی، گروهی و لیگ بررسی شدند.
- [x] زمان‌بندی، پیشنهاد نتیجه، تأیید/رد و auto-confirm مستند شدند.
- [x] رتبه‌بندی، پایان، مدال و مرز جایزه ثبت شدند.
- [x] شکایت، پست دیوار، follow و تیکت در سطح مسیرهای منتخب مستند شدند.
- [x] ابهامات و ناسازگاری‌های مشاهده‌شده به OPEN-QUESTIONS ارجاع داده شدند.
- [ ] تأیید رفتار runtime، DB تولید و سناریوهای واقعی؛ خارج از دسترسی این مرحله.
- [ ] بررسی تفصیلی مالی، ارتباطات و الزامات غیرعملکردی؛ مراحل 08/09/11.

هیچ کد اجرایی، migration، config، داده یا تنظیمات production تغییر نکرده است. فقط مستندات در شاخه docs/rewrite-analysis ایجاد/به‌روزرسانی شده‌اند. هیچ آزمون یا عملیات واقعی اجرا نشده است.


## ۸. تکمیل بازبینی پس از تطبیق قرارداد مدل‌ها و سرویس‌ها

- Participant::Newscore برای بازی باز که winner ندارد، به شاخه lose می‌رسد؛ Participant::score بر همین محاسبه متکی است.
- Participant::status از آرایه متنی index-based استفاده می‌کند که برای مقدار 3 با ParticipantStatus::FINISHED هم‌راستا نیست؛ getStatusNameAttribute از enum متن دیگری برمی‌گرداند.
- UserReportController::store دو آرگومان scalar به UserReportCommandService::createReport می‌فرستد، درحالی‌که امضای سرویس یک UserReportDTO می‌خواهد. موفقیت endpoint ایجاد گزارش از روی کد اثبات نمی‌شود.
- این موارد به [WORKFLOWS.md](../WORKFLOWS.md) و پرسش‌های Q-109 تا Q-111 اضافه شدند؛ هیچ‌یک runtime اجرا نشده‌اند.
