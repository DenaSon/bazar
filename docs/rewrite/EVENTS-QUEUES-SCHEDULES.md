# رویدادها، اعلان‌ها، صف و زمان‌بندی آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-EVT-001 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md)  
یکپارچه‌سازی‌ها: [INTEGRATIONS.md](INTEGRATIONS.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای نگاشت Event/Listener/Observer، Notification، Job و Scheduler؛ هیچ job یا event در محیط واقعی اجرا نشده است.

## ۱. محدوده و روش

این سند رفتارهای غیرمستقیم برنامه را که صرفاً با مشاهده routeها دیده نمی‌شوند ثبت می‌کند: نگاشت رویداد و شنونده، Observerهای مدل، اعلان‌های پایگاه داده و پیامک، پخش بلادرنگ، jobها و کارهای زمان‌بندی‌شده.

تفکیک مهم:
- Event معمولی فقط Listenerهای ثبت‌شده را اجرا می‌کند.
- داشتن متد broadcastOn به‌تنهایی رویداد را broadcast نمی‌کند؛ کلاس باید قرارداد ShouldBroadcast یا ShouldBroadcastNow را پیاده‌سازی کند.
- استفاده از trait با نام Queueable به‌تنهایی Notification یا Listener را وارد صف نمی‌کند؛ قرارداد ShouldQueue لازم است.
- اجرای واقعی صف و broadcast به تنظیمات runtime وابسته است؛ پیش‌فرض فایل‌های config به‌ترتیب sync و null است.

## ۲. ثبت Event و Listener

ثبت مرکزی در app/Providers/EventServiceProvider.php انجام می‌شود.

| Event | Listener/اثر ثبت‌شده |
|---|---|
| Registered | SendEmailVerificationNotification |
| SocialiteWasCalled | افزونه Zoho و Discord برای Socialite |
| CompetitionSaved | SendCompetitionNotification |
| Competition\CompetitionUpdated | HandleCompetitionUpdateNotification |
| WithdrawCompetition | WithdrawCompetitionListener |
| RegisterCompetition | RegisterCompetitionListener، CapacityPercentageCompetitionListener |
| InvitedToCompetitionEvent | InvitedCompetitionListener |
| SetMatchResult | SetMatchResultListener |
| AnnouncementCompetitionEvent | AnnouncementCompetitionListener |
| MatchTimeConversationStatusUpdatedToAccept | UpdateFinalTimeForMatch |
| SetFinalTimeForMatchEvent | SendNotificationAndSelCompetitionLogToParticipants |
| LikeTableCreateNewActionEvent | LikeTableListener |
| CreateEliminationMatches | CreateEliminationMatch |
| SetMedalEvent | MedalCompetitionListener |
| Login | UserLoginLogoutListener، ActiveUserAfterLogin |
| Logout | UserLoginLogoutListener |
| UserTaged | SendNotif |
| PostUserTaged | PostSendNotif |
| UserTweetTaged | TweetTagedSendNotif |
| ChangeSettings | SettingsUpdateListener |
| ChangeTicketStatusEvent | TicketUpdateListener |
| TicketSaved | SendTicketSavedNotification |
| TicketNewMessageAdded | SendTicketMessageAdded |

### ۲.۱. Observerهای ثبت‌شده

| Model | Observer | اثر/مسئولیت قابل مشاهده |
|---|---|---|
| Invite | InviteObserver | واکنش به تغییر دعوت |
| CompetitionAdmin | CompetitionAdminObserver | واکنش به تغییر مدیران تفویضی رقابت |
| Participant | ParticipateObserver | واکنش به تغییر شرکت‌کننده |
| Order | OrderObserver | ایجاد ردیف Financial در زمان ایجاد سفارش |
| Competition | CompetitionObserver | dispatch رویداد CompetitionUpdated و منطق تغییر رقابت |
| Meta | CompetitionMetaObserver | واکنش به تغییر Meta رقابت |
| Ticket | ChangeTicketStatus | تغییر وضعیت تیکت |
| User | UserObserver | dispatch ChangeSettings برای تغییرات منتخب کاربر |
| Like | LikeablesObserver | واکنش به ایجاد/حذف Like |
| FrozenAssets | FrozenAssetsObserver | ایجاد ردیف Financial برای دارایی مسدود |
| Comment | CommentObserver | واکنش به تغییر دیدگاه |
| Tweet | TweetObserver | واکنش به تغییر پست اجتماعی |
| MatchTimeConversation | MatchTimeConversationObserver | واکنش به تغییر گفت‌وگوی زمان مسابقه |
| WalletTransaction | WalletTransactionObserver | ایجاد ردیف Financial برای تراکنش کیف پول |

MedalObserver در فایل import شده اما خط Medal::observe کامنت است؛ در نتیجه از همین ثبت مرکزی فعال نیست. EventServiceProvider همچنین CompetitionLive::register را هنگام boot فراخوانی می‌کند.

### ۲.۲. اثر Observerهای مالی

- OrderObserver هنگام ایجاد Order، Financial را از رابطه financials کاربر جاری ایجاد می‌کند؛ user_id از auth()->user() می‌آید، نه مستقیماً از Order.user_id.
- WalletTransactionObserver، Financial را با WalletTransaction.user_id ایجاد می‌کند.
- FrozenAssetsObserver برای status=4 از FrozenAssets.user_id استفاده می‌کند؛ در شاخه‌های دیگر user_id از auth()->user() گرفته می‌شود.
- این رفتار در [FINANCIAL-FLOWS.md](FINANCIAL-FLOWS.md) و پرسش Q-141 ثبت شده است.
- در عملیات بدون کاربر احرازشده، استفاده از auth()->user() می‌تواند باعث خطا شود؛ در عملیات با actor متفاوت از مالک دارایی نیز انتساب Financial ممکن است به کاربر جاری برسد.

## ۳. پخش بلادرنگ (Broadcasting)

### ۳.۱. رویدادهای دارای قرارداد Broadcast

| Event | قرارداد | Channel |
|---|---|---|
| messageSent | ShouldBroadcast | PrivateChannel با نام iChat.{receiverId} |
| MessageSeen | ShouldBroadcast | PrivateChannel با نام iChat.{receiverId} |
| App\Events\CompetitionUpdated | ShouldBroadcastNow | Channel عمومی competition.{competitionId} |

CompetitionLive در app()->terminating تغییرات منتخب Competition، Match، Participant، Announcement و CompetitionLog را جمع می‌کند و در پایان درخواست یک CompetitionUpdated عمومی dispatch می‌کند. اگر broadcasting.default برابر null باشد، این سازوکار broadcast را رد می‌کند.

### ۳.۲. رویدادهایی که broadcastOn دارند اما Broadcast نیستند

در کلاس‌های زیر متد broadcastOn دیده شد، اما قرارداد ShouldBroadcast/ShouldBroadcastNow در کلاس بررسی‌شده وجود ندارد:
- App\Events\Competition\CompetitionUpdated
- SetMatchResult
- SetFinalTimeForMatchEvent
- MatchTimeConversationStatusUpdatedToAccept
- updateBracket
- TicketNewMessageAdded
- TicketSaved
- LikeTableCreateNewActionEvent

این کلاس‌ها به‌عنوان Event معمولی و برای Listenerهای ثبت‌شده عمل می‌کنند؛ متد broadcastOn به‌تنهایی انتشار WebSocket را تضمین نمی‌کند.

نکته نام‌گذاری: App\Events\CompetitionUpdated (رویداد public و ShouldBroadcastNow) با App\Events\Competition\CompetitionUpdated (رویداد عادی متصل به HandleCompetitionUpdateNotification) دو کلاس متفاوت هستند.

### ۳.۳. کانال‌ها

در routes/channels.php:
- App.Models.User.{id}: فقط همان کاربر با شناسه برابر مجاز است.
- iChat.{userId}: فقط همان کاربر مجاز است.
- online: کانال presence که شناسه کاربر جاری را برمی‌گرداند.

BroadcastServiceProvider مسیرهای authorization مربوط به Broadcast را ثبت می‌کند. default driver در config/broadcasting.php از BROADCAST_DRIVER با fallback برابر null می‌آید.

## ۴. Notification و کانال‌های تحویل

### ۴.۱. کانال SMS سفارشی

SmsChannel در app/Notifications/Channels/SmsChannel.php ارسال را از SMSService انجام می‌دهد و پس از ارسال، هزینه را از کیف پول فرستنده کسر و درآمد SMS ثبت می‌کند.

NotifiableSmsTrait:
- شماره مقصد را از user/receiver استخراج می‌کند.
- در نبود شماره، یک شماره ثابت جایگزین در کد دارد؛ مقدار آن در این سند بازنشر نشده است.
- checkSenderHaveBalanceWallet صرفاً مثبت بودن موجودی را کنترل می‌کند، نه کفایت موجودی نسبت به هزینه پیامک.
- deductCostFromUserWallet موجودی را مستقیماً کم و WalletTransaction DEBIT ثبت می‌کند.
- SiteEarn نوع SMS نیز ایجاد می‌شود.

### ۴.۲. اعلان‌های بررسی‌شده

| Notification | کانال/رفتار |
|---|---|
| WithdrawRequest | SMS و database |
| CompetitionAnnouncements | database و در صورت مجاز بودن SMS |
| MessageAddedNotification | اگر SMS برای فرستنده فعال باشد، SmsChannel؛ در غیر این صورت database |
| NewAnnouncement | database |
| InactiveUserNotification | ShouldQueue؛ اعلان کاربر غیرفعال |
| SendToAll | toArray دارای dd(3454)؛ call site فعال در مسیرهای بررسی‌شده پیدا نشد |

MessageAddedNotification در حالت SMS فقط SmsChannel را برمی‌گرداند؛ در همان حالت database channel در فهرست via نیست، بنابراین اعلان داخل‌برنامه‌ای برای همان پیام تضمین نمی‌شود.

NewAnnouncement با trait Queueable تعریف شده اما ShouldQueue را پیاده‌سازی نمی‌کند. Admin NotificationController::sendAnnouncement تمام Userها را با User::all می‌گیرد و در حلقه notify می‌کند؛ اجرای این اعلان در مسیر بررسی‌شده synchronous است و batch/queue صریح ندارد.

### ۴.۳. هزینه و خطا

- SMS از درخواست اصلی فراخوانی می‌شود مگر اینکه caller/notification صفی باشد و queue driver واقعاً async باشد.
- SmsChannel خطای ارسال را مدیریت می‌کند؛ مسیر OTP در SMSService::send_code_with_pattern در catch از dd() استفاده می‌کند.
- checkSenderHaveBalanceWallet فقط wallet>0 را کنترل می‌کند؛ هزینه واقعی ممکن است از موجودی بیشتر باشد.
- NotifiableSmsTrait برای نبود شماره مقصد fallback ثابت دارد.
- برخی Notificationها trait Queueable دارند ولی ShouldQueue ندارند؛ این دو مفهوم یکسان نیستند.

## ۵. صف و Jobها

### ۵.۱. پیکربندی

config/queue.php:
- default: env QUEUE_CONNECTION با fallback برابر sync.
- connectionها: sync، database، beanstalkd، SQS و Redis.
- retry_after برای database/beanstalkd/redis برابر 90 ثانیه.
- after_commit برای connectionهای تعریف‌شده false است.
- failed driver پیش‌فرض database-uuids و جدول failed_jobs است.
- migration failed_jobs وجود دارد؛ migration جدول jobs در پوشه migrations بررسی‌شده پیدا نشد.

پیامد: در محیطی که QUEUE_CONNECTION تنظیم نشده باشد، Jobهای ShouldQueue به‌صورت synchronous اجرا می‌شوند. اگر database queue فعال شود، وجود جدول jobs باید جداگانه تأیید شود. after_commit=false نیز می‌تواند در dispatch داخل تراکنش باعث اجرای job پیش از commit شود.

### ۵.۲. Jobهای بررسی‌شده

| Job/Command | رفتار | برنامه اجرا |
|---|---|---|
| UpdateCompetitionStatusJob | بررسی و به‌روزرسانی وضعیت رقابت‌ها | هر دقیقه |
| AutoConfirmMatches command | اجرای MatchDeadlineService برای تأیید خودکار بازی‌ها | هر دقیقه |
| SendInactiveUserNotificationJob | اعلان به کاربر غیرفعال | روزانه |
| SitemapService / sitemap:generate | ساخت فایل‌های نقشه سایت و ping | هر دقیقه |

SendInactiveUserNotificationJob در query بررسی‌شده شرط id=10 دارد؛ بنابراین هدف فعلی کد، یک شناسه ثابت است نه همه کاربران غیرفعال.

## ۶. زمان‌بندی (Scheduler)

app/Console/Kernel.php وظایف زیر را ثبت می‌کند:

| زمان‌بندی | دستور/کار | ملاحظه |
|---|---|---|
| هر دقیقه | migrate --force با چند مسیر migration ثابت | دستور migration مرتب اجرا/بررسی می‌شود؛ هر migration فقط در صورت ثبت‌نشدن در جدول migrations اعمال می‌شود |
| هر دقیقه | sitemap:generate --ping | تولید فایل و تماس خارجی با Google/Bing |
| هر دقیقه | callback محاسبه ChartData | بازه whereBetween با ترتیب now تا now-30days ساخته شده و ترتیب orWhereها نیز نیازمند بررسی است |
| هر دقیقه | UpdateCompetitionStatusJob | job وضعیت رقابت |
| هر دقیقه | matches:auto-confirm | اجرای تأیید خودکار بازی؛ withoutOverlapping دارد |
| روزانه | SendInactiveUserNotificationJob | query فعلی id=10 را هدف می‌گیرد |

در دستور migrate مسیر migration مربوط به move_chat_media_to_private_disk نیز وجود دارد. این migration فایل‌های چت را از public به private منتقل می‌کند و down آن عمداً عملیاتی برای بازگرداندن فایل‌ها ندارد.

برخی taskها withoutOverlapping دارند و برخی دیگر ندارند؛ در اجرای هم‌زمان چند scheduler، احتمال هم‌پوشانی باید در مرحله 11 بررسی شود.

### ۶.۱. callback نمودار

در callback زمان‌بندی‌شده:
- بازه زمانی در whereBetween به شکل [now, now-30days] ساخته شده است؛ ترتیب start/end معکوس است.
- ترکیب where و orWhere بدون گروه‌بندی صریح می‌تواند باعث شود شرط تاریخ فقط روی آخرین شاخه OR اعمال شود.
- در مسیرهای خوانده‌شده guard روشن برای خالی بودن نتیجه قبل از count دیده نشد.

این موارد یافته کد هستند؛ اجرای Scheduler و خروجی واقعی نمودار آزمایش نشده است.

### ۶.۲. مسیر دستی اجرای زمان‌بندی

در routes/web.php مسیر /run-schedule وجود دارد، اما در closure قبل از Artisan::call('schedule:run') دستور return قرار گرفته است؛ فراخوانی schedule:run در مسیر فعلی unreachable است.

## ۷. فرمان‌های نگهداری در Route

در routes/web.php مسیرهایی برای پاک‌سازی cache/config/route/view، sync-route، ساخت migration و ساخت FormRequest ثبت شده‌اند:
- /ca: پاک‌سازی cache و optimize
- /sync-route: اجرای Artisan sync:routes
- /mm: اجرای make:migration
- /crq/{any?}: اجرای make:request
- /run-schedule: اجرای schedule:run پس از return غیرقابل‌دسترسی است

این routeها پیش از گروه auth که بعدتر در فایل تعریف می‌شود قرار دارند؛ در closureهای بررسی‌شده middleware اختصاصی احراز هویت مشاهده نشد. بررسی امنیتی و وضعیت دسترسی production به مرحله 11 منتقل شده است.

## ۸. مرز پوشش

- EventServiceProvider، Listener map، Observer registration و رویدادهای اصلی بررسی شدند.
- قرارداد ShouldBroadcast در eventهای منتخب با broadcastOn مقایسه شد.
- Notificationهای اصلی SMS، تیکت، رقابت، برداشت و اعلان عمومی بررسی شدند.
- Jobها و برنامه زمان‌بندی Kernel بررسی شدند.
- queue و broadcasting config بررسی شد؛ driver runtime و workerها بررسی نشدند.
- هیچ queue worker، scheduler، notification، SMS، email یا broadcast اجرا نشد.
- هیچ migration زمان‌بندی‌شده اجرا نشد.
- هیچ config، route، event، listener، observer یا job تغییر نکرده است.
