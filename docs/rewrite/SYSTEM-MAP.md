# نقشه جامع سیستم آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-MAP-001 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مرجع: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md) | مرحله 01  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)

## وضعیت و روش خواندن
این نقشه حاصل موجودی درخت فایل‌ها، خواندن فایل‌های مسیر و زیرساخت و بررسی انتخابی کنترلرها، مدل‌ها، سرویس‌ها و فرمان‌ها است. وجود مسیر/قالب/نام فایل شاهد ساختاری است؛ رفتار انتها به انتها و استفاده در تولید هنوز آزموده نشده. ۲۵ دامنه منطقی زیر دسته‌بندی تحلیلی هستند، نه ۲۵ پکیج مستقل. شناسه‌ها ثابت بمانند؛ مرزها در مراحل بعد اصلاح شوند. تمام تخصیص‌های MVP/تکمیلی فعلاً تعیین‌نشده‌اند. علامت «کد» یعنی مسیر یا رفتار مشخص در کد خوانده شد؛ «ساختار» یعنی فایل/قالب/مدل در موجودی دیده شد؛ جزئیات نیازمند بررسی.

## ۱. زمینه محصول
آتوریت در مخزن مرجع، پلتفرم رقابت‌های بازی و اجتماع بازیکنان است: کشف مسابقه و بازی، ایجاد و اداره تورنمنت، ثبت‌نام و اجرای رقابت، رتبه و جایزه، ارتباط اجتماعی، تراکنش‌ها و نظارت اپراتور. پنل کاربر ترکیبی از خوراک اجتماعی و عملیات رقابتی است؛ پنل مدیریت سراسری با مدیریت داخل مسابقه یکسان نیست.

### نقاط ورود و مرزهای دسترسی
| سطح | ثبت مسیر | نقش/محدوده اولیه |
|---|---|---|
| وب | routes/web.php | عمومی و احراز هویت‌شده؛ صفحه اصلی، حساب، رقابت، پروفایل، وبلاگ، عملیات وب |
| داشبورد | routes/dashboard.php و بخشی از web.php | web/auth/Privileges در RouteServiceProvider؛ نقش و مالکیت در کنترلرها نیز بررسی می‌شود |
| مدیریت | routes/admin.php | web/admin/auth/Privileges؛ سطح واقعی هر عملیات در مرحله 03 و 06 |
| API | routes/api.php | پیشوند api، ترکیب مسیرهای عمومی و JWT؛ مسیر auth:sanctum نیز دیده شد، فعال بودن guard نامشخص |
| API نشست وب | routes/web.php | پرداخت، تعامل اجتماعی، چت؛ با API مستقل یکی فرض نشود |
| پخش رویداد | routes/channels.php | کانال کاربر، چت و حضور آنلاین |
| غیرتعاملی | app/Console/Kernel.php، routes/console.php، Events/Listeners/Observers/Jobs | وضعیت مسابقه، تأیید خودکار بازی، اعلان کاربر غیرفعال، آمار، نقشه سایت، عملیات پس‌زمینه |

بازیگران اولیه: بازدیدکننده، کاربر/بازیکن، برگزارکننده (مالک رقابت)، مدیر تفویض‌شده رقابت، اپراتور پشتیبانی و مدیر سایت/مدیرکل. نقش‌های عملیاتی از نوع حساب جدا هستند. UserTypes چهار نوع کاربر، ادمین، مدیرکل و بن‌شده را تعریف می‌کند؛ برگزارکننده و مدیر مسابقه به رابطه با مسابقه وابسته‌اند. وضعیت VIP و احراز هویت ویژگی حساب است نه لزوماً نقش مستقل. مدارک باشگاه و کاربران ثبت‌نام‌نشده شواهد مدل دارند؛ معنای عملیاتی در مرحله 03.

## ۲. کاتالوگ ماژول‌ها و قابلیت‌های مشاهده‌شده
| شناسه | دامنه | قابلیت‌های استخراج‌شده/نامزدهای بررسی | شاهد اصلی | مرحله تفصیلی |
|---|---|---|---|---|
| MOD-001 | وب عمومی و کشف | خانه، معرفی/تماس/تعرفه، جست‌وجو، تگ، معرفی مدیران، لینک کوتاه، پیشنهاد کاربران؛ بخش‌های بازیکنان برتر و میزبان‌ها در قالب‌ها | routes/web.php؛ Frontend/HomeController, SearchController, PageController؛ views/frontend/home | 04 |
| MOD-002 | هویت و ورود | ثبت‌نام، رمز، OTP، کپچا، تأیید ایمیل/شماره، ورود گوگل/فیس‌بوک/دیسکورد، JWT API، خروج و بازیابی رمز | routes/web.php, api.php؛ Controllers/Auth؛ OTPService؛ views/auth | 03 |
| MOD-003 | پروفایل و حساب | تکمیل مرحله‌ای پروفایل، انتخاب بازی و پیشنهاد بازیکن در onboarding، نام کاربری، آواتار/بنر، بیوگرافی، تنظیمات، حریم خصوصی، تغییر رمز/اطلاعات، غیرفعال‌سازی، شناسه پلتفرم بازی، مدارک هویتی و بانکی، وضعیت تأیید | ProfileWizardController, OnboardingController؛ Dashboard/SettingController؛ User, Identity, Card, UserProfileGame؛ web/dashboard routes | 03,05 |
| MOD-004 | شبکه اجتماعی و خوراک | خوراک پست خود و دنبال‌شوندگان با صفحه‌بندی؛ پست و پاسخ، متن/تصویر/ویدئو/صدا (قالب)، تگ کاربر/هشتگ، انتشار/تأیید پست، حذف، بستن کامنت، بازنشر، شمارش بازدید؛ حذف روابط مسدود از خوراک | Dashboard/HomeController:24-85, 89-145؛ Frontend/ProfileController:110-186؛ Tweet؛ views/frontend/layouts/tweets | 05,07 |
| MOD-005 | تعامل و روابط اجتماعی | دنبال کردن/لغو و درخواست دنبال‌کردن، حذف دنبال‌کننده، بلاک/رفع، لایک/دیسلایک، رأی/امتیاز، ذخیره پست و دنبال‌کردن مسابقه/وبلاگ، نمایش موارد ذخیره‌شده | api/LikeController؛ Dashboard/FollowingController, NotificationController؛ routes/web.php, dashboard.php؛ Like, Block | 05,07 |
| MOD-006 | پیام‌رسان | لیست و ایجاد چت، ارسال/دریافت/حذف پیام، دیده‌شدن، آرشیو (مسیر اعلام شده؛ تطبیق متد لازم)، رسانه خصوصی، حضور آنلاین و ارتباط بلادرنگ | routes/web.php:576-625؛ routes/channels.php؛ api/ChatController؛ Chat, Chatable, Message؛ resources/js/chats.js | 05,09 |
| MOD-007 | کاتالوگ بازی و پلتفرم | صفحه بازی، بازیکنان برتر بازی، دسته‌بندی، کنسول/پلتفرم، مدیریت بازی و دسته‌ها، اطلاعات بازی در API، اتصال شناسه کاربری بازی | web/api/admin routes؛ Frontend/GameController, Admin/GameController؛ Game, Console, Category, UserProfileGame | 04,06 |
| MOD-008 | کشف و نمایش رقابت | فهرست و جست‌وجوی مسابقات، جزئیات از شناسه/نامک، iframe، وضعیت/ظرفیت، اطلاعات شرکت‌کنندگان و تب نتایج/جدول/رتبه، گالری، اعلان‌ها، نظرات، گزارش فعالیت، امتیازدهی رقابت | routes/web.php:460-509,608-609؛ Frontend/CompetitionController؛ single-tournament؛ views/frontend/layouts/Competition | 04,07 |
| MOD-009 | ایجاد و چرخه حیات تورنمنت | انتخاب نوع، ساخت/پیش‌نویس/پیش‌پرداخت/ذخیره، تنظیمات، ثبت و بررسی تغییرات، تأیید/رد انتشار، اسلایدر، آغاز، زمان، وقفه، پایان، لغو، عمومی/خصوصی و آنلاین/حضوری، ظرفیت و مهلت ثبت‌نام؛ مسابقه غیررسمی/دستی به عنوان دامنه بررسی | Dashboard/CompetitionController؛ Competition model؛ CompetitionApprovalService؛ CompetitionStatus, CompetitionApprovalStatus؛ routes/admin.php:223-237 | 05,06,07 |
| MOD-010 | شرکت‌کنندگان و ثبت‌نام | خرید بلیت، مشارکت، کنترل ظرفیت و شناسه پلتفرم و شرایط، دعوت کاربر ثبت‌شده/ثبت‌نشده، قبول/رد دعوت، لغو دعوت، انصراف/بازپرداخت، محدودیت/رفع و بن رقابت؛ مشاهده رقابت‌های شرکت‌کرده | CommandHandler, BuyTicketCommand, InvitePlayerCommand, TournamentWithdrawalPolicyCommand؛ Frontend/CompetitionController:342-361؛ Participant, Invite, Unregistered, CompetitionRestriction, CompetitionBan | 05,07,08 |
| MOD-011 | مدیریت تفویضی مسابقه | دعوت مدیر، پذیرش/رد دعوت، لغو دعوت، حذف مدیر، تعیین مجوزها، تنظیمات محدود، تفکیک صاحب مسابقه از مدیر آن؛ مدیریت رسانه/اعلان/قوانین | Dashboard/CompetitionController:824-903؛ Commands/Admin؛ CompetitionAdmin, CompetitionAdminPermission؛ manage-tournament/_admins, _settings-limited | 03,05,07 |
| MOD-012 | موتور قرعه و قالب مسابقه | حذفی، گروهی، لیگ؛ قرعه، تشکیل گروه، جدول بازی، مراحل، هفته‌های لیگ، جایگاه، صعود از گروه، بازی رفت/برگشت، Bye و رده‌بندی سوم. فیلد/نمایش double وجود دارد اما براکت بازندگان دوحذفی در مسیر بررسی‌شده تأیید نشده | CompetitionStrategyFactory؛ app/Competition/Strategies؛ Competition.php:83-84,1169-1232,1275-1379؛ مدل‌های Elimination/Grouping/Leauge؛ views/.../Matches | 07 |
| MOD-013 | مدیریت بازی و نتیجه | بازی‌های من، افزودن بازی، تنظیم زمان، مذاکره و تأیید/رد پیشنهاد زمان، پیشنهاد و تأیید/رد نتیجه، ثبت اعتراض، مهلت، تأیید خودکار، محاسبه برنده و نمایش نتیجه | Dashboard/MatchesController:300-362؛ MatchResponseService, MatchDeadlineService؛ MatchResultProposal, MatchTimeConversation؛ AutoConfirmMatches؛ SetResultCompetitionCommand | 05,07 |
| MOD-014 | رتبه‌بندی، مدال و جایزه | رتبه کلی/بازی، جست‌وجوی رتبه، بهترین بازیکن، امتیاز مهارت، جایگاه، مدال و سوابق، جوایز و پرداخت، رتبه برگزارکننده (قالب/امتیازدهی)؛ سرویس‌های Ranking و UniversalRanking | Frontend/RankingController؛ RankingService؛ app/UniversalRanking؛ Competition.php:1298-1690؛ User؛ Dashboard/AwardsController | 07,08 |
| MOD-015 | شکایت رقابتی | لیست/جزئیات شکایت، پاسخ، وضعیت، دسته، ارتباط با بازی/نتیجه؛ رد نتیجه به ثبت اعتراض هدایت می‌شود | routes/dashboard.php:121-127؛ MatchesController:300-339؛ ComplaintService, Complaint, ComplaintCategory | 05,07 |
| MOD-016 | کیف پول و برداشت | کیف پول عادی و هدیه، تراکنش، دارایی مسدود، سوابق، درخواست برداشت و انتقال/درخواست هدیه، تأیید OTP، لغو برداشت، رسیدگی مدیر، حساب بانکی | Dashboard/WalletController, PaymentsController؛ Admin/CheckoutController, FinancialController؛ WalletTransaction, FrozenAssets, Card؛ User.php:1138-1168 | 08 |
| MOD-017 | سفارش و پرداخت | شارژ کیف پول، خرید بلیت، فعال‌سازی پرو، پرداخت درگاه/کیف پول/ترکیبی، تکمیل/تلاش مجدد، callback، سوابق سفارش/مالی، سهم درآمد، کارمزد و وجوه جایزه/لغو | OrderHandlerFactory؛ PaymentService:48-73؛ app/Services/Order, Payment؛ Order, Financial, SiteEarn؛ routes/web.php:555,584-594 | 08 |
| MOD-018 | اشتراک و تخفیف | طرح پرو/VIP، تعرفه/ظرفیت/سقف ورودی و جایزه، مجوز پیامک، تعداد مسابقات مجاز؛ کد تخفیف مسابقه و تخفیف مدیریتی، اعتبار و وضعیت | Dashboard/ProController, CompetitionCouponController؛ Admin/PlanController, DiscountController؛ VIPFeatures, DiscountCodeService, DiscountCodeVIPService؛ Plan, Discount, CompetitionDiscountCode | 05,08 |
| MOD-019 | پشتیبانی و تیکت | ایجاد، فهرست، گفتگو/پاسخ، حذف، مدیریت دسته، تغییر وضعیت، عملیات مدیر و اعلان، تیکت‌های مرتبط با تأیید مسابقه به عنوان مسیر بررسی | routes/dashboard.php:111-118؛ routes/admin.php:247-274؛ TicketService, Ticket, TicketMessage؛ CompetitionApprovalService | 05,06 |
| MOD-020 | اعتماد، گزارش و نظارت محتوا | گزارش کاربر، گزارش کامنت، بررسی/تغییر وضعیت گزارش، مدیریت نظرات، کلمات ممنوع، محدودیت/بن کاربر، ضد هرزنامه، فیلتر HTML، احراز مدارک توسط مدیر (جزئیات تصمیم نیازمند بررسی) | Admin/UserReportController, CommentController, BadWordsController, IdentifyController؛ UserReport, ReportComment, userRestriction؛ app/Services/UserReport, AntiSpamService | 03,06,07 |
| MOD-021 | اعلان و ارتباط سیستم | اعلان درون برنامه، خواندن/علامت‌زدن، پاسخ دعوت و دنبال‌کردن، اعلان رویداد مسابقه/نتیجه/مالی/تیکت، SMS و ایمیل، اعلان همگانی، اعلان عدم فعالیت | routes/dashboard.php:32-41؛ routes/admin.php:87-97؛ app/Notifications, Events, Listeners؛ SMSService, OTPService؛ Console/Kernel | 09 |
| MOD-022 | محتوا و مدیریت محتوا | وبلاگ/ویدئو، دسته/تگ، نظرات، آرشیو، صفحات عمومی، قوانین، FAQ و ثبت سؤال، مدیریت منو، تنظیمات قالب، آپلود رسانه | routes/web.php:443-456,542-550؛ routes/admin.php:179-221,241-244,279-289,324-353؛ views/admin؛ BlogPost, Page, FAQ, Rule, Menu | 04,06 |
| MOD-023 | مدیریت سراسری و دسترسی | خانه مدیریت، کاربران و گروه‌ها، مجوزها و تخصیص، مدیریت مسابقه و تأیید، موقعیت مکانی، تنظیمات، مدیریت کاربران و وضعیت‌ها؛ کنترل عملیات ماژول‌های تخصصی (بدون تکرار مالکیت قابلیت) | RouteServiceProvider؛ routes/admin.php:143-156,296-319,331-353؛ ACLService, AdminMiddleware, Privileges؛ Spatie permission | 03,06 |
| MOD-024 | گزارش، آمار و بهره‌برداری | بازدید سایت/کاربر/پست/مسابقه، درآمد، آمار ظرفیت، داشبورد مدیریتی، ثبت فعالیت و تاریخچه رقابت، نقشه سایت، مدیریت کش؛ اجرا و سیاست نگهداری نامشخص | routes/admin.php:35-60؛ Console/Kernel؛ View, Activity, ChartData, User_logs, Competition_logs؛ sitemap service | 06,09,11 |
| MOD-025 | بستر و یکپارچگی | API عمومی/توکنی و API نشست وب، پخش رویداد و حضور، فایل خصوصی و عمومی، مدیریت رسانه، صف، زمان‌بندی، بومی‌سازی/تاریخ شمسی و تنظیمات؛ وابستگی درگاه و پیامک و هویت بیرونی | routes/api.php, channels.php, console.php؛ Http/Kernel؛ composer.json؛ config؛ Providers, Jobs, Observers؛ PrivateStorageController | 09,11 |

مسیرهای کنترلر در جدول نسبت به app/Http/Controllers/ و مسیر قالب‌ها نسبت به resources/ هستند؛ سایر نام کلاس‌ها با SOURCE-INVENTORY.md قابل تطبیق‌اند. وجود قابلیت‌های در حد نام فایل/قالب (مثلاً رخداد/Event، ثبت دستی، رتبه میزبان، جزئیات باشگاه) نیاز به بررسی بدنه و نقطه ورود دارد. گروه‌ها هم‌پوشانی طبیعی دارند؛ معیار مالکیت قابلیت در مرحله‌های تفصیلی تعیین می‌شود.

## ۳. نقشه روابط منطقی اولیه
```mermaid
flowchart TD
  PUB["وب عمومی و جست‌وجو"] --> CAT["بازی و پلتفرم"]
  PUB --> DISC["کشف رقابت"]
  AUTH["هویت و پروفایل"] --> SOC["شبکه اجتماعی و تعامل"]
  AUTH --> CHAT["چت"]
  AUTH --> ORG["ایجاد و مدیریت تورنمنت"]
  CAT --> ORG
  DISC --> REG["ثبت‌نام و شرکت‌کننده"]
  ORG --> REG
  ORG --> DEL["مدیریت تفویضی"]
  REG --> DRAW["موتور قرعه و براکت"]
  DRAW --> MATCH["زمان و نتیجه بازی"]
  MATCH --> RANK["رتبه، مدال و جایزه"]
  MATCH --> COM["شکایت"]
  REG --> PAY["سفارش و پرداخت"]
  PAY --> WAL["کیف پول و دارایی مسدود"]
  WAL --> RANK
  VIP["اشتراک و تخفیف"] --> ORG
  VIP --> PAY
  ADMIN["مدیریت سراسری و نظارت"] --> ORG
  ADMIN --> WAL
  ADMIN --> CMS["محتوا و پشتیبانی"]
  SOC --> NOTIF["اعلان‌ها"]
  MATCH --> NOTIF
  WAL --> NOTIF
  CMS --> NOTIF
```
پیکان‌ها رابطه مفهومی و وابستگی اولیه‌اند، نه نمودار فراخوانی قطعی؛ اتصال پرداخت/جایزه و برگشت وجه در مرحله 08 اثبات شود. MOD-024 و MOD-025 زیرساخت مشترک‌اند.

## ۴. زیرسیستم مسابقات: نکات کلیدی کشف
- CompetitionStrategyFactory سه نوع اصلی elimination=1، league=2 و group=3 را می‌سازد. فیلد elimination_mode و نمایش/شاخه double وجود دارد، اما در بررسی مرحله 07 مسیر مستقل براکت بازندگان و بازگشت بازنده‌ها مشاهده نشد؛ بنابراین پشتیبانی عملیاتی از double-elimination تأیید نشده است. نوع اصلی چهارم نیز محسوب نمی‌شود.
- وضعیت چرخه مستقل از تأیید انتشار است: عضوگیری 1، وقفه 2، اجرا 3، تمام‌شده 4، لغوشده 5، پیش‌نویس 6. وضعیت تأیید: در انتظار 0، تأیید 1، رد 2. ترتیب گذار و ترکیب مجاز هنوز تعیین نشده.
- فرمان‌های ثبت‌شده CommandHandler: 24 فرمان مدیریت، 2 فرمان بازی (یکی مشترک)، 1 فرمان انصراف، 7 فرمان عمومی = 34 ثبت، 33 کلید یکتا. ثبت فرمان به معنی دسترسی هر بازیگر نیست.
- مدیریت: cancel, start, shuffle, restrict, unrestrict, cancel-invite, set-result, add-match, upload-media, remove-media, media-info, new-step, set-time, update-settings, invite, makeGroups, drawLeague, showMatches, set-match-time, update-settings-limited, invite-admin, cancel-admin-invite, update-admin, remove-admin.
- بازی: accept-match-time, set-match-time؛ انصراف: withdraw-from-tournament؛ عمومی: gallery, logs, announcements, comments, delete-comment, new-comment, ticket.
- Dashboard/CompetitionController:824-903 کنترل مجوز هر action را دارد؛ بررسی مجوز داخل فرمان‌ها و مسیرهای API در مرحله‌های 03 و 07 الزامی است.
- مدل رقابت روابط شرکت‌کننده، دعوت، مدال، گزارش، نظر، سفارش، بازی، رخداد، کنسول، محدودیت، مدیر، بازبینی و تخفیف را نشان می‌دهد. مدل داده در مرحله 02 تفصیلی می‌شود.
- MatchesController:300-362 تصمیم پذیرش/رد زمان و نتیجه را تفکیک می‌کند؛ رد نتیجه به مسیر اعتراض می‌برد.
- ApprovalService بازبینی تغییرات تنظیمات و رسانه را نگه می‌دارد؛ تأیید/رد مستقل از چرخه بازی بررسی شود.

## ۵. معماری وضع موجود
یک برنامه لاراول با رابط سروررندر Blade و JS، مسیرهای API و سازوکار رویداد/صف است. composer.json لاراول ^8.53، PHP >=8.1، Socialite، JWT، Spatie Permission، Pusher، Shetabit، SDKهای SMS را اعلام می‌کند؛ package.json و webpack.mix.js استفاده از Mix 6، Sass، jQuery و Bootstrap و وابستگی React 17 را نشان می‌دهند. استفاده واقعی React هنوز اثبات نشده؛ Vite در فایل‌های ساخت بررسی‌شده وجود ندارد. نسخه عملیاتی، درایور DB/queue/cache، سرویس فعال و توپولوژی استقرار تأیید نشده.

## ۶. موارد کشف‌شده خارج از پوشش قطعی
- وجود Event و جدول clans/email_feed، FakeMatch، دستی‌سازی رقابت و انواع تیک تأیید، لزوماً قابلیت فعال نیست. ردیابی در مراحل 02/03/07.
- اختلاف مسیرها/متدها، نسخه‌های قدیمی قالب‌ها، کلاس‌های تکراری و Enumهای هم‌نام باید تعیین تکلیف شوند.
- نقاط ورود توسعه/نگهداری، تنظیمات امنیتی و زمان‌بندی مهاجرت خودکار در کد دیده شد؛ هیچ کدام اجرا نشد. بررسی امنیتی در 11 و عدم انتقال خودکار رفتار قدیمی.
- وضعیت عملیاتی تمام ماژول‌ها، داده‌های واقعی و کارت‌های ترلو هنوز تأیید نشده.

## ۷. ارتباط با خروجی پروژه
تمام ماژول‌ها در مراحل تفصیلی به CAP/FR/BR/AC و شواهد مستقل تبدیل می‌شوند؛ در این مرحله MVP، نسخه تکمیلی، حذف یا فناوری جدید تعیین نمی‌شود. گزارش مرحله در [reviews/01-system-discovery.md](reviews/01-system-discovery.md)، شواهد موجودی در [SOURCE-INVENTORY.md](SOURCE-INVENTORY.md) و پرسش‌ها در [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md).

## ۸. تکمیل MOD-001 و دامنه‌های مرتبط — مرحله 04
تحلیل تفصیلی رابط عمومی در [PUBLIC-FRONTEND.md](PUBLIC-FRONTEND.md) و route/page inventory در [PUBLIC-PAGES.md](PUBLIC-PAGES.md) ثبت شد. دامنه‌های MOD-001، MOD-007، MOD-008، MOD-014 و MOD-022 در سطح صفحات عمومی بررسی شدند. این بررسی، تحلیل پنل کاربر/مدیریت یا تأیید رفتار production نیست. گزارش مرحله در [reviews/04-public-frontend.md](reviews/04-public-frontend.md) است.


## ۹. تکمیل MOD-003 تا MOD-021 — مرحله 05
تحلیل ایستای پنل کاربران در اسناد [USER-DASHBOARD.md](USER-DASHBOARD.md) و [USER-DASHBOARD-PAGES.md](USER-DASHBOARD-PAGES.md) ثبت شد. پوشش اصلی این مرحله شامل MOD-003 پروفایل و حساب، MOD-004 شبکه اجتماعی و خوراک، MOD-005 روابط اجتماعی، MOD-006 پیام‌رسان، MOD-009 ایجاد/مدیریت مسابقه، MOD-010 مشارکت، MOD-011 مدیریت تفویضی، MOD-013 بازی و نتیجه، MOD-014 مدال و جایزه، MOD-015 اعتراض، MOD-016/017 مالی در سطح رابط کاربر، MOD-018 اشتراک و تخفیف، MOD-019 تیکت و MOD-021 اعلان است. تحلیل کامل دفترکل و تسویه به مرحله 08، پنل مدیریت به مرحله 06، گردش‌های کامل به مرحله 07 و امنیت جامع به مرحله 11 واگذار شده است. گزارش مرحله در [reviews/05-user-dashboard.md](reviews/05-user-dashboard.md) ثبت شده است.


## ۱۰. تکمیل MOD-001 و دامنه‌های مدیریتی — مرحله 06
تحلیل پنل مدیریت در [ADMIN-DASHBOARD.md](ADMIN-DASHBOARD.md) و [ADMIN-DASHBOARD-ROUTES.md](ADMIN-DASHBOARD-ROUTES.md) ثبت شد. دامنه‌های اصلی شامل MOD-001 مدیریت و نظارت سراسری، مدیریت هویت/مجوز، کاربران، احراز مدارک، مسابقات و تأیید، مالی و برداشت، تیکت و گزارش، محتوا و CMS، کاتالوگ بازی، لوکیشن، اعلان، تنظیمات و قالب است. ۱۰۲ تعریف مسیر مستقیم، ۳۴ کنترلر و ۶۷ فایل Blade در پوشش ایستای این مرحله شناسایی شدند. جزئیات کنترل دسترسی به ACCESS-CONTROL.md و ACCESS-MATRIX.md ارجاع شده است. گردش‌های کامل به مرحله 07، دفترکل به مرحله 08، ارتباطات به مرحله 09 و امنیت جامع به مرحله 11 واگذار شده‌اند. گزارش مرحله در [reviews/06-admin-dashboard.md](reviews/06-admin-dashboard.md) ثبت شده است.


## ۱۱. تکمیل MOD-009 تا MOD-015 و گردش‌های مرتبط — مرحله 07
تحلیل ایستای چرخه عمر رقابت، ثبت‌نام، دعوت، قرعه، زمان/نتیجه، پیشروی مراحل، رتبه‌بندی، شکایت و تعامل اجتماعی در [WORKFLOWS.md](WORKFLOWS.md) ثبت شد. گزارش مرحله در [reviews/07-business-logic.md](reviews/07-business-logic.md) و پرسش‌های جدید در [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md) آمده‌اند. این تکمیل، رفتار production یا پشتیبانی قطعی از تمام حالت‌های موجود در UI را تأیید نمی‌کند.


## ۱۲. تکمیل MOD-014 و MOD-016 تا MOD-018 — مرحله 08
تحلیل ایستای کیف پول، سفارش، پرداخت، دارایی مسدود، برداشت، انتقال هدیه، VIP، تخفیف و درآمد سایت در [FINANCIAL-FLOWS.md](FINANCIAL-FLOWS.md) ثبت شده است. گزارش مرحله در [reviews/08-financial.md](reviews/08-financial.md) و پرسش‌های جدید در [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md) آمده‌اند.

نکات تکمیلی نقشه:
- MOD-016: کیف پول اصلی در users.wallet و کیف پول هدیه در Meta قرار دارد؛ تراکنش و دارایی مسدود دو ساختار مستقل‌اند. مسیر قدیمی برداشت از type=as_wallet استفاده می‌کند که در FrozenAssetTypes تعریف نشده است.
- MOD-017: در پرداخت ترکیبی، اختلاف wallet_used در کد با wallet_share در migration وجود دارد؛ تطبیق با schema عملیاتی باز است.
- MOD-018: تخفیف عمومی و کد اختصاصی رقابت دو جریان متفاوت دارند؛ ستون‌های مورد استفاده تخفیف عمومی با migration ایجادکننده جدول تطبیق کامل ندارند.
- MOD-014: freeze جایزه، پرداخت جایزه و آزادسازی دارایی‌های AS_AWARD در مسیرهای بررسی‌شده چرخه کامل و یکسانی نشان نمی‌دهند.
این یافته‌ها توصیف کد و migration هستند و پشتیبانی عملیاتی/موجودی production را تأیید نمی‌کنند.


## ۱۳. تکمیل نقاط یکپارچه‌سازی و عملیات پس‌زمینه — مرحله 09

جزئیات در [INTEGRATIONS.md](INTEGRATIONS.md)، [EVENTS-QUEUES-SCHEDULES.md](EVENTS-QUEUES-SCHEDULES.md) و [FILE-STORAGE.md](FILE-STORAGE.md) ثبت شده‌اند.

- پرداخت: Shetabit Multipay با 21 driver پیکربندی‌شده؛ default فایل idpay است، اما فعال بودن production تأیید نشده.
- پیامک: مسیر OTP/اعلان IPPanel و مسیر OTP ورود Kavenegar؛ config سرویس Kavenegar در فایل tracked مشاهده نشد.
- ایمیل: Laravel Mail/SMTP؛ OAuth اجتماعی برای Google، Facebook و Discord؛ Zoho فقط در ثبت provider دیده شد.
- API: JWT، Sanctum و token guard در کنار Session وب وجود دارند؛ ثبت‌نام API از Session استفاده می‌کند ولی گروه api stateless است.
- بلادرنگ: messageSent و MessageSeen و رویداد عمومی CompetitionUpdated دارای قرارداد Broadcast هستند؛ چند Event دیگر فقط broadcastOn دارند.
- صف: fallback config برابر sync و broadcast fallback برابر null است؛ فعال بودن worker/provider در production نامشخص.
- فایل: media و ticket در مسیرهای public، چت و private user files در private disk؛ migration انتقال چت برگشت‌پذیر نیست.
- عملیات پس‌زمینه: migrate، sitemap و بعضی jobها در هر دقیقه زمان‌بندی شده‌اند؛ جزئیات و ریسک‌ها در سند Scheduler ثبت شده‌اند.
- تحلیل: Google Analytics، visits و sitemap در کد پیکربندی شده‌اند؛ اتصال واقعی بررسی نشده است.

این موارد نقشه وابستگی‌های وضع موجود هستند و به معنی تأیید سرویس فعال یا تصمیم برای حفظ همان provider در بازنویسی نیستند.
