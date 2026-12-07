# پیوست ردیابی — گردش‌ها و نقاط ورود غیرتعاملی

AT-RW-TRC-OPS-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع: [TRACEABILITY.md](../TRACEABILITY.md)، [EVENTS-QUEUES-SCHEDULES.md](../EVENTS-QUEUES-SCHEDULES.md)، [WORKFLOWS.md](../WORKFLOWS.md)، [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md)، [SOURCE-INVENTORY.md](../SOURCE-INVENTORY.md).
تفکیک اعلان ثبت‌شده، فایل موجود، اجرای runtime و الزام مقصد؛ ردیف‌های job/schedule و event/broadcast ممکن است هم‌پوشانی داشته باشند. FR روابط پیشنهادی را نشان می‌دهد؛ NFR-006/007/011/012/013/015/016/024 حسب حوزه حاکم است.

## ۱. اعلان‌های رویداد، Observer، Broadcast، اعلان و زمان‌بندی

| شناسه | شاهد از جدول‌های مرحله 09 | FR مرتبط | وضعیت |
|---|---|---|---|
| OP-EV-001 | Registered؛ SendEmailVerificationNotification | FR-010، FR-113 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-002 | SocialiteWasCalled؛ افزونه Zoho و Discord برای Socialite | FR-009، FR-131 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-003 | CompetitionSaved؛ SendCompetitionNotification | FR-043، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-004 | Competition\CompetitionUpdated؛ HandleCompetitionUpdateNotification | FR-045، FR-112، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-005 | WithdrawCompetition؛ WithdrawCompetitionListener | FR-053، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-006 | RegisterCompetition؛ RegisterCompetitionListener، CapacityPercentageCompetitionListener | FR-048، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-007 | InvitedToCompetitionEvent؛ InvitedCompetitionListener | FR-050، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-008 | SetMatchResult؛ SetMatchResultListener | FR-069، FR-072، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-009 | AnnouncementCompetitionEvent؛ AnnouncementCompetitionListener | FR-039، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-010 | MatchTimeConversationStatusUpdatedToAccept؛ UpdateFinalTimeForMatch | FR-068 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-011 | SetFinalTimeForMatchEvent؛ SendNotificationAndSelCompetitionLogToParticipants | FR-068، FR-112، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-012 | LikeTableCreateNewActionEvent؛ LikeTableListener | FR-024، FR-026، FR-027 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-013 | CreateEliminationMatches؛ CreateEliminationMatch | FR-060، FR-064 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-014 | SetMedalEvent؛ MedalCompetitionListener | FR-075، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-015 | Login؛ UserLoginLogoutListener، ActiveUserAfterLogin | FR-008، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-016 | Logout؛ UserLoginLogoutListener | FR-010، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-017 | UserTaged؛ SendNotif | FR-022، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-018 | PostUserTaged؛ PostSendNotif | FR-022، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-019 | UserTweetTaged؛ TweetTagedSendNotif | FR-022، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-020 | ChangeSettings؛ SettingsUpdateListener | FR-015 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-021 | ChangeTicketStatusEvent؛ TicketUpdateListener | FR-104، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-022 | TicketSaved؛ SendTicketSavedNotification | FR-102، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-EV-023 | TicketNewMessageAdded؛ SendTicketMessageAdded | FR-103، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-001 | Invite؛ InviteObserver؛ واکنش به تغییر دعوت | FR-050، FR-112 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-002 | CompetitionAdmin؛ CompetitionAdminObserver؛ واکنش به تغییر مدیران تفویضی رقابت | FR-055، FR-056 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-003 | Participant؛ ParticipateObserver؛ واکنش به تغییر شرکت‌کننده | FR-048، FR-054 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-004 | Order؛ OrderObserver؛ ایجاد ردیف Financial در زمان ایجاد سفارش | FR-087، FR-096 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-005 | Competition؛ CompetitionObserver؛ dispatch رویداد CompetitionUpdated و منطق تغییر رقابت | FR-045، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-006 | Meta؛ CompetitionMetaObserver؛ واکنش به تغییر Meta رقابت | FR-041، FR-128 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-007 | Ticket؛ ChangeTicketStatus؛ تغییر وضعیت تیکت | FR-104 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-008 | User؛ UserObserver؛ dispatch ChangeSettings برای تغییرات منتخب کاربر | FR-015 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-009 | Like؛ LikeablesObserver؛ واکنش به ایجاد/حذف Like | FR-026 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-010 | FrozenAssets؛ FrozenAssetsObserver؛ ایجاد ردیف Financial برای دارایی مسدود | FR-082، FR-096 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-011 | Comment؛ CommentObserver؛ واکنش به تغییر دیدگاه | FR-116، FR-107 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-012 | Tweet؛ TweetObserver؛ واکنش به تغییر پست اجتماعی | FR-020، FR-023 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-013 | MatchTimeConversation؛ MatchTimeConversationObserver؛ واکنش به تغییر گفت‌وگوی زمان مسابقه | FR-068 | شاهد ثبت/تعریف؛ runtime باز |
| OP-OB-014 | WalletTransaction؛ WalletTransactionObserver؛ ایجاد ردیف Financial برای تراکنش کیف پول | FR-081، FR-096 | شاهد ثبت/تعریف؛ runtime باز |
| OP-BC-001 | messageSent؛ ShouldBroadcast؛ PrivateChannel با نام iChat.{receiverId} | FR-029، FR-031، FR-133 | شاهد ثبت/تعریف؛ runtime باز |
| OP-BC-002 | MessageSeen؛ ShouldBroadcast؛ PrivateChannel با نام iChat.{receiverId} | FR-030، FR-031، FR-133 | شاهد ثبت/تعریف؛ runtime باز |
| OP-BC-003 | App\Events\CompetitionUpdated؛ ShouldBroadcastNow؛ Channel عمومی competition.{competitionId} | FR-038، FR-209، FR-133 | شاهد ثبت/تعریف؛ runtime باز |
| OP-JB-001 | UpdateCompetitionStatusJob؛ بررسی و به‌روزرسانی وضعیت رقابت‌ها؛ هر دقیقه | FR-045، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-JB-002 | AutoConfirmMatches command؛ اجرای MatchDeadlineService برای تأیید خودکار بازی‌ها؛ هر دقیقه | FR-071، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-JB-003 | SendInactiveUserNotificationJob؛ اعلان به کاربر غیرفعال؛ روزانه | FR-114، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-JB-004 | SitemapService / sitemap:generate؛ ساخت فایل‌های نقشه سایت و ping؛ هر دقیقه | FR-129، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-SC-001 | هر دقیقه؛ migrate --force با چند مسیر migration ثابت؛ دستور migration مرتب اجرا/بررسی می‌شود؛ هر migration فقط در صورت ثبت‌نشدن در جدول migrations اعمال می‌شود | FR-134 | عملیاتی پرریسک؛ اجرای دوره‌ای migration نیازمند تصمیم |
| OP-SC-002 | هر دقیقه؛ sitemap:generate --ping؛ تولید فایل و تماس خارجی با Google/Bing | FR-129، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-SC-003 | هر دقیقه؛ callback محاسبه ChartData؛ بازه whereBetween با ترتیب now تا now-30days ساخته شده و ترتیب orWhereها نیز نیازمند بررسی است | FR-127، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-SC-004 | هر دقیقه؛ UpdateCompetitionStatusJob؛ job وضعیت رقابت | FR-045، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-SC-005 | هر دقیقه؛ matches:auto-confirm؛ اجرای تأیید خودکار بازی؛ withoutOverlapping دارد | FR-071، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-SC-006 | روزانه؛ SendInactiveUserNotificationJob؛ query فعلی id=10 را هدف می‌گیرد | FR-114، FR-134 | محدودیت هدف‌گیری فعلی؛ بازطراحی |
| OP-NT-001 | WithdrawRequest؛ SMS و database | FR-083، FR-112، FR-113 | شاهد ثبت/تعریف؛ runtime باز |
| OP-NT-002 | CompetitionAnnouncements؛ database و در صورت مجاز بودن SMS | FR-039، FR-112، FR-113 | شاهد ثبت/تعریف؛ runtime باز |
| OP-NT-003 | MessageAddedNotification؛ اگر SMS برای فرستنده فعال باشد، SmsChannel؛ در غیر این صورت database | FR-103، FR-112، FR-113 | شاهد ثبت/تعریف؛ runtime باز |
| OP-NT-004 | NewAnnouncement؛ database | FR-114 | شاهد ثبت/تعریف؛ runtime باز |
| OP-NT-005 | InactiveUserNotification؛ ShouldQueue؛ اعلان کاربر غیرفعال | FR-114، FR-134 | شاهد ثبت/تعریف؛ runtime باز |
| OP-NT-006 | SendToAll؛ toArray دارای dd(3454)؛ call site فعال در مسیرهای بررسی‌شده پیدا نشد | FR-114 | کاربرد فعال اثبات نشده؛ تعیین تکلیف |

## ۲. فایل‌های فرمان کسب‌وکار (Competition/Commands)

| شناسه | مسیر کد مرجع | FR مرتبط | وضعیت |
|---|---|---|---|
| CMD-001 | [app/Competition/Commands/AcceptMatchTimeCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/AcceptMatchTimeCommand.php) | FR-068 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-002 | [app/Competition/Commands/AddMatchCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/AddMatchCompetitionCommand.php) | FR-066 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-003 | [app/Competition/Commands/Admin/AdminCommandHelpers.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/AdminCommandHelpers.php) | FR-055، FR-056، FR-057 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-004 | [app/Competition/Commands/Admin/CancelAdminInviteCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/CancelAdminInviteCommand.php) | FR-055 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-005 | [app/Competition/Commands/Admin/InviteAdminCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/InviteAdminCommand.php) | FR-055 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-006 | [app/Competition/Commands/Admin/RemoveAdminCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/RemoveAdminCommand.php) | FR-056 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-007 | [app/Competition/Commands/Admin/UpdateAdminPermissionsCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/UpdateAdminPermissionsCommand.php) | FR-056 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-008 | [app/Competition/Commands/Admin/UpdateLimitedSettingsCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Admin/UpdateLimitedSettingsCommand.php) | FR-058 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-009 | [app/Competition/Commands/CancelCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/CancelCompetitionCommand.php) | FR-045، FR-095 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-010 | [app/Competition/Commands/CancelInviteCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/CancelInviteCompetitionCommand.php) | FR-050 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-011 | [app/Competition/Commands/CommandHandler.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/CommandHandler.php) | FR-057 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-012 | [app/Competition/Commands/DrawLeagueCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/DrawLeagueCompetitionCommand.php) | FR-062 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-013 | [app/Competition/Commands/Frontend/AddNewCommentCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/AddNewCommentCommand.php) | FR-039، FR-116 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-014 | [app/Competition/Commands/Frontend/AnnouncementsCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/AnnouncementsCommand.php) | FR-039 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-015 | [app/Competition/Commands/Frontend/BuyTicketCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/BuyTicketCommand.php) | FR-048، FR-049 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-016 | [app/Competition/Commands/Frontend/CommentsCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/CommentsCommand.php) | FR-039 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-017 | [app/Competition/Commands/Frontend/DeleteCommentCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/DeleteCommentCommand.php) | FR-039 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-018 | [app/Competition/Commands/Frontend/GalleryCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/GalleryCommand.php) | FR-039 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-019 | [app/Competition/Commands/Frontend/LogsCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Frontend/LogsCommand.php) | FR-039، FR-128 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-020 | [app/Competition/Commands/InvitePlayerCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InvitePlayerCommand.php) | FR-050، FR-051 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-021 | [app/Competition/Commands/InviteUser/CompetitionValidator.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/CompetitionValidator.php) | FR-050، FR-051 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-022 | [app/Competition/Commands/InviteUser/Interfaces/Invitable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/Interfaces/Invitable.php) | FR-050، FR-051 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-023 | [app/Competition/Commands/InviteUser/Interfaces/InviteStrategy.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/Interfaces/InviteStrategy.php) | FR-050، FR-051 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-024 | [app/Competition/Commands/InviteUser/InviteRegisteredUserStrategy.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/InviteRegisteredUserStrategy.php) | FR-050 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-025 | [app/Competition/Commands/InviteUser/InviteRequestValidator.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/InviteRequestValidator.php) | FR-050، FR-051 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-026 | [app/Competition/Commands/InviteUser/InviteUnregisteredUserStrategy.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/InviteUnregisteredUserStrategy.php) | FR-051 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-027 | [app/Competition/Commands/InviteUser/Traits/UserInviter.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/InviteUser/Traits/UserInviter.php) | FR-050، FR-051 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-028 | [app/Competition/Commands/MakeGroupsCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/MakeGroupsCompetitionCommand.php) | FR-061 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-029 | [app/Competition/Commands/MediaInfoCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/MediaInfoCompetitionCommand.php) | FR-039، FR-058 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-030 | [app/Competition/Commands/NewStepCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/NewStepCompetitionCommand.php) | FR-063، FR-064، FR-075 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-031 | [app/Competition/Commands/RemoveMediaCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/RemoveMediaCompetitionCommand.php) | FR-058 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-032 | [app/Competition/Commands/RestrictCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/RestrictCompetitionCommand.php) | FR-052 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-033 | [app/Competition/Commands/SetResultCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/SetResultCompetitionCommand.php) | FR-069، FR-070، FR-072 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-034 | [app/Competition/Commands/SetTimeCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/SetTimeCompetitionCommand.php) | FR-067 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-035 | [app/Competition/Commands/SetTimeMatchCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/SetTimeMatchCommand.php) | FR-068 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-036 | [app/Competition/Commands/ShowMatchesCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/ShowMatchesCompetitionCommand.php) | FR-066 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-037 | [app/Competition/Commands/ShuffleCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/ShuffleCompetitionCommand.php) | FR-060، FR-065 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-038 | [app/Competition/Commands/StartCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/StartCompetitionCommand.php) | FR-045 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-039 | [app/Competition/Commands/Traits/CompetitionCommandsTrait.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Traits/CompetitionCommandsTrait.php) | FR-057 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-040 | [app/Competition/Commands/Traits/CompetitionCrudTrait.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Traits/CompetitionCrudTrait.php) | FR-044، FR-046 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-041 | [app/Competition/Commands/Traits/CompetitionMatchesTrait.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/Traits/CompetitionMatchesTrait.php) | FR-066، FR-069 | فایل کمکی/dispatcher؛ شاهد ساختاری |
| CMD-042 | [app/Competition/Commands/UnRestrictCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/UnRestrictCompetitionCommand.php) | FR-052 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-043 | [app/Competition/Commands/UploadMediaCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/UploadMediaCompetitionCommand.php) | FR-058، FR-120 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-044 | [app/Competition/Commands/UploadSettingsCompetitionCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/UploadSettingsCompetitionCommand.php) | FR-044، FR-058 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |
| CMD-045 | [app/Competition/Commands/User/TournamentWithdrawalPolicyCommand.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Competition/Commands/User/TournamentWithdrawalPolicyCommand.php) | FR-053، FR-095 | نامزد ردیابی فرمان؛ جزئیات WF/ACCESS و ثبت action باید تطبیق شود |

شواهد مسیر فرمان و رفتار دقیق از WF-001…017 و ACCESS-MATRIX استخراج شده‌اند؛ تطبیق کامل تمام کلیدهای dispatcher و قراردادهای ورودی/خروجی به عنوان کار باز حفظ می‌شود. فایل Interface/Trait/Helper معادل یک قابلیت مستقل نیست. SyncRoutesToTable، GenerateSitemaps و AutoConfirmMatches در بخش عملیات ثبت شده‌اند؛ مسیرهای دستی نگهداری در ROUTES.md.

## ۳. موجودی فایل‌های رویداد، Listener، Observer، Job و Console Command

| شناسه | شاهد فایل | وضعیت پوشش |
|---|---|---|
| INF-001 | [app/Console/Commands/AutoConfirmMatches.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Console/Commands/AutoConfirmMatches.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-002 | [app/Console/Commands/GenerateSitemaps.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Console/Commands/GenerateSitemaps.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-003 | [app/Console/Commands/SyncRoutesToTable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Console/Commands/SyncRoutesToTable.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-004 | [app/Events/Competition/AnnouncementCompetitionEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/AnnouncementCompetitionEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-005 | [app/Events/Competition/CompetitionSaved.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/CompetitionSaved.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-006 | [app/Events/Competition/CompetitionUpdated.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/CompetitionUpdated.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-007 | [app/Events/Competition/InvitedToCompetitionEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/InvitedToCompetitionEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-008 | [app/Events/Competition/RegisterCompetition.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/RegisterCompetition.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-009 | [app/Events/Competition/SetMedalEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/SetMedalEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-010 | [app/Events/Competition/WithdrawCompetition.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Competition/WithdrawCompetition.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-011 | [app/Events/CompetitionUpdated.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/CompetitionUpdated.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-012 | [app/Events/CreateEliminationMatches.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/CreateEliminationMatches.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-013 | [app/Events/CreateParticipants.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/CreateParticipants.php) | فایل رویداد؛ ثبت/مصرف فعال نیازمند تطبیق |
| INF-014 | [app/Events/LikeTableCreateNewActionEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/LikeTableCreateNewActionEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-015 | [app/Events/Match/MatchTimeConversationStatusUpdatedToAccept.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Match/MatchTimeConversationStatusUpdatedToAccept.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-016 | [app/Events/Match/SetFinalTimeForMatchEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Match/SetFinalTimeForMatchEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-017 | [app/Events/Match/SetMatchResult.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/Match/SetMatchResult.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-018 | [app/Events/MessageSeen.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/MessageSeen.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-019 | [app/Events/PostUserTaged.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/PostUserTaged.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-020 | [app/Events/TicketNewMessageAdded.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/TicketNewMessageAdded.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-021 | [app/Events/TicketSaved.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/TicketSaved.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-022 | [app/Events/TweetTagedSendNotif.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/TweetTagedSendNotif.php) | فایل رویداد؛ ثبت/مصرف فعال نیازمند تطبیق |
| INF-023 | [app/Events/User/ChangeSettings.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/User/ChangeSettings.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-024 | [app/Events/User/ChangeTicketStatusEvent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/User/ChangeTicketStatusEvent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-025 | [app/Events/User/FollowActions.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/User/FollowActions.php) | فایل رویداد؛ ثبت/مصرف فعال نیازمند تطبیق |
| INF-026 | [app/Events/User/UserTweetTaged.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/User/UserTweetTaged.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-027 | [app/Events/UserTaged.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/UserTaged.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-028 | [app/Events/messageSent.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/messageSent.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-029 | [app/Events/updateBracket.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Events/updateBracket.php) | فایل رویداد؛ ثبت/مصرف فعال نیازمند تطبیق |
| INF-030 | [app/Jobs/SendInactiveUserNotificationJob.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Jobs/SendInactiveUserNotificationJob.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-031 | [app/Jobs/UpdateCompetitionStatusJob.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Jobs/UpdateCompetitionStatusJob.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-032 | [app/Listeners/ActiveUserAfterLogin.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/ActiveUserAfterLogin.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-033 | [app/Listeners/Competition/AnnouncementCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/AnnouncementCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-034 | [app/Listeners/Competition/CapacityPercentageCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/CapacityPercentageCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-035 | [app/Listeners/Competition/HandleCompetitionUpdateNotification.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/HandleCompetitionUpdateNotification.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-036 | [app/Listeners/Competition/InvitedCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/InvitedCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-037 | [app/Listeners/Competition/MedalCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/MedalCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-038 | [app/Listeners/Competition/RegisterCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/RegisterCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-039 | [app/Listeners/Competition/SendCompetitionNotification.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/SendCompetitionNotification.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-040 | [app/Listeners/Competition/WithdrawCompetitionListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Competition/WithdrawCompetitionListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-041 | [app/Listeners/LikeTableListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/LikeTableListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-042 | [app/Listeners/Match/CreateEliminationMatch.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Match/CreateEliminationMatch.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-043 | [app/Listeners/Match/CreateEliminationMatch.php.bak](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Match/CreateEliminationMatch.php.bak) | بررسی خارج از محصول؛ فایل پشتیبان/آزمایشی |
| INF-044 | [app/Listeners/Match/SendNotificationAndSelCompetitionLogToParticipants.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Match/SendNotificationAndSelCompetitionLogToParticipants.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-045 | [app/Listeners/Match/SetMatchResultListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Match/SetMatchResultListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-046 | [app/Listeners/Match/UpdateFinalTimeForMatch.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/Match/UpdateFinalTimeForMatch.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-047 | [app/Listeners/PostSendNotif.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/PostSendNotif.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-048 | [app/Listeners/SendNotif.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/SendNotif.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-049 | [app/Listeners/SendTicketMessageAdded.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/SendTicketMessageAdded.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-050 | [app/Listeners/SendTicketSavedNotification.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/SendTicketSavedNotification.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-051 | [app/Listeners/TweetTagedSendNotif.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/TweetTagedSendNotif.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-052 | [app/Listeners/User/SettingsUpdateListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/User/SettingsUpdateListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-053 | [app/Listeners/User/TicketUpdateListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/User/TicketUpdateListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-054 | [app/Listeners/UserLoginLogoutListener.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/UserLoginLogoutListener.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-055 | [app/Listeners/test.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Listeners/test.php) | بررسی خارج از محصول؛ فایل پشتیبان/آزمایشی |
| INF-056 | [app/Observers/ChangeTicketStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/ChangeTicketStatus.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-057 | [app/Observers/CommentObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/CommentObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-058 | [app/Observers/CompetitionAdminObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/CompetitionAdminObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-059 | [app/Observers/CompetitionMetaObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/CompetitionMetaObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-060 | [app/Observers/CompetitionObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/CompetitionObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-061 | [app/Observers/FrozenAssetsObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/FrozenAssetsObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-062 | [app/Observers/InviteObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/InviteObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-063 | [app/Observers/LikeablesObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/LikeablesObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-064 | [app/Observers/MatchTimeConversationObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/MatchTimeConversationObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-065 | [app/Observers/MatchesObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/MatchesObserver.php) | Observer موجود در فایل؛ ثبت فعال در 14 mapping اثبات نشده |
| INF-066 | [app/Observers/MedalObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/MedalObserver.php) | Observer موجود در فایل؛ ثبت فعال در 14 mapping اثبات نشده |
| INF-067 | [app/Observers/OrderObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/OrderObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-068 | [app/Observers/ParticipateObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/ParticipateObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-069 | [app/Observers/TweetObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/TweetObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-070 | [app/Observers/UserObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/UserObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |
| INF-071 | [app/Observers/WalletTransaction.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/WalletTransaction.php) | Observer موجود در فایل؛ ثبت فعال در 14 mapping اثبات نشده |
| INF-072 | [app/Observers/WalletTransactionObserver.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Observers/WalletTransactionObserver.php) | فایل شناسایی‌شده؛ ثبت یا استفاده مطابق جدول بالاتر در صورت وجود؛ در غیر این صورت باز |

این بخش کنترل موجودی نام فایل است، نه ادعای تحلیل تمام بدنه‌ها یا ثبت فعال. فایل‌های ثبت‌شده به جدول بخش ۱ و FR متناظر رجوع دارند؛ موارد اضافی در مرحله تصمیم باید تعیین تکلیف شوند. سایر سرویس‌ها/اعلان‌ها (51 فایل Notifications و 68 فایل Services در موجودی) در اسناد دامنه و کاتالوگ کلی ثبت‌اند؛ ردیابی مستقل تک‌تک فایل‌ها در این مرحله ادعا نمی‌شود.

## کنترل
- EV: 23 ردیف
- OB: 14 ردیف
- BC: 3 ردیف
- JB: 4 ردیف
- SC: 6 ردیف
- NT: 6 ردیف
- 45 فایل فرمان و 72 فایل موجودی عملیات؛ بدون اجرای کار واقعی.
