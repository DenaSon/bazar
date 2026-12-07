# پیوست ردیابی — صفحات و عملیات رابط

AT-RW-TRC-PAGES-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع: [TRACEABILITY.md](../TRACEABILITY.md)، [SRS.md](../SRS.md)، سه کاتالوگ رابط مراحل 04–06. هر ردیف از جدول منبع با شماره خط حفظ شده؛ کنترلر و قالب در صورت ثبت در کاتالوگ حفظ شده‌اند. URLها و عملیات گروهی ممکن است تکرار شوند؛ تعداد ردیف‌ها تعداد صفحات مستقل نیست. قید دسترسی منبع به معنای تأیید امنیت نیست. FRهای مرتبط نامزد حفظ/بازطراحی هستند و همه در انتظار تصویب. توضیحات نثری و قالب‌های شاخص در کاتالوگ‌های مرجع باقی می‌مانند؛ موجودی قالب‌ها در پیوست فایل‌های رابط جداگانه بررسی می‌شود.

## PUBLIC-PAGES.md

| شناسه | مرجع ردیف | شرح منبع (همه ستون‌ها) | FR مرتبط | نوع ردیابی |
|---|---|---|---|---|
| PG-PUB-011 | [PUBLIC-PAGES.md:11](../PUBLIC-PAGES.md#L11) | صفحه اصلی؛ GET / — home؛ Frontend\HomeController@index؛ frontend.home | FR-001 | پیوند قابلیت |
| PG-PUB-012 | [PUBLIC-PAGES.md:12](../PUBLIC-PAGES.md#L12) | فهرست مسابقات؛ GET /tournaments — competitions؛ Frontend\CompetitionController@index؛ frontend.competitions | FR-036 | پیوند قابلیت |
| PG-PUB-013 | [PUBLIC-PAGES.md:13](../PUBLIC-PAGES.md#L13) | جزئیات مسابقه؛ GET /t/{slug} — competitions.single؛ Frontend\CompetitionController@single؛ frontend.single-tournament | FR-037 | پیوند قابلیت |
| PG-PUB-014 | [PUBLIC-PAGES.md:14](../PUBLIC-PAGES.md#L14) | لینک قدیمی شناسه‌ای؛ GET /t/at{id} — competitions.show.lowercase؛ Frontend\CompetitionController@singleById؛ frontend.single-tournament | FR-037 | پیوند قابلیت |
| PG-PUB-015 | [PUBLIC-PAGES.md:15](../PUBLIC-PAGES.md#L15) | لینک قدیمی uppercase؛ GET /t/AT{id} — competitions.show؛ closure → competition URL؛ redirect | FR-037 | پیوند قابلیت |
| PG-PUB-016 | [PUBLIC-PAGES.md:16](../PUBLIC-PAGES.md#L16) | iframe مسابقه؛ GET /t/AT{id}/iframe؛ Frontend\CompetitionController@iframe؛ frontend.iframe-tournament | FR-038 | پیوند قابلیت |
| PG-PUB-017 | [PUBLIC-PAGES.md:17](../PUBLIC-PAGES.md#L17) | صفحه بازی؛ GET /g/{slug} — games.single؛ Frontend\GameController@single؛ frontend.single-game | FR-033 | پیوند قابلیت |
| PG-PUB-018 | [PUBLIC-PAGES.md:18](../PUBLIC-PAGES.md#L18) | بازیکنان بازی؛ GET /g/{slug}/players — games.single.players؛ Frontend\GameController@players؛ frontend.single-game-players | FR-033، FR-073 | پیوند قابلیت |
| PG-PUB-019 | [PUBLIC-PAGES.md:19](../PUBLIC-PAGES.md#L19) | رتبه‌بندی؛ GET /rankings — rankings؛ Frontend\RankingController@index؛ frontend.leaderboard.index | FR-073 | پیوند قابلیت |
| PG-PUB-020 | [PUBLIC-PAGES.md:20](../PUBLIC-PAGES.md#L20) | مجریان مسابقات؛ GET /moderators — moderators؛ Frontend\ModeratorController@index (تعریف تکراری دارد)؛ frontend.moderators | FR-005، FR-077 | پیوند قابلیت |
| PG-PUB-021 | [PUBLIC-PAGES.md:21](../PUBLIC-PAGES.md#L21) | پروفایل عمومی؛ GET /u/{username} — users.profile؛ Frontend\ProfileController@index؛ frontend.profile | FR-014 | پیوند قابلیت |
| PG-PUB-022 | [PUBLIC-PAGES.md:22](../PUBLIC-PAGES.md#L22) | جست‌وجو؛ GET /search?s=... — search.index؛ closure → SearchController@index؛ frontend.search | FR-003 | پیوند قابلیت |
| PG-PUB-023 | [PUBLIC-PAGES.md:23](../PUBLIC-PAGES.md#L23) | نتیجه جست‌وجو؛ GET /search/{slug} — search؛ Frontend\SearchController@index؛ frontend.search | FR-003 | پیوند قابلیت |
| PG-PUB-024 | [PUBLIC-PAGES.md:24](../PUBLIC-PAGES.md#L24) | برچسب وبلاگ؛ GET /tag/{slug} — tag؛ Frontend\TagController@index؛ frontend.blog-tags | FR-115، FR-242 | پیوند قابلیت |
| PG-PUB-025 | [PUBLIC-PAGES.md:25](../PUBLIC-PAGES.md#L25) | وبلاگ؛ GET /blog — blog؛ Frontend\BlogController@index؛ frontend.blog یا frontend.blog-archive | FR-115 | پیوند قابلیت |
| PG-PUB-026 | [PUBLIC-PAGES.md:26](../PUBLIC-PAGES.md#L26) | ویدئوهای وبلاگ؛ GET /blog/videos — blog.videos؛ Frontend\BlogController@videos؛ frontend.blog-category | FR-115 | پیوند قابلیت |
| PG-PUB-027 | [PUBLIC-PAGES.md:27](../PUBLIC-PAGES.md#L27) | دسته وبلاگ؛ GET /blog/category/{slug} — blog.category؛ Frontend\BlogController@category؛ frontend.blog-category | FR-115 | پیوند قابلیت |
| PG-PUB-028 | [PUBLIC-PAGES.md:28](../PUBLIC-PAGES.md#L28) | مقاله؛ GET /blog/{slug} — blog.single؛ Frontend\BlogController@single؛ frontend.single-blog | FR-115 | پیوند قابلیت |
| PG-PUB-029 | [PUBLIC-PAGES.md:29](../PUBLIC-PAGES.md#L29) | دیدگاه‌های مقاله؛ GET /blog/{slug}/comments؛ Frontend\BlogController@comments؛ JSON | FR-116 | پیوند قابلیت |
| PG-PUB-030 | [PUBLIC-PAGES.md:30](../PUBLIC-PAGES.md#L30) | فهرست FAQ؛ GET /faq — faq؛ Frontend\FAQController@index؛ frontend.faq-list | FR-118 | پیوند قابلیت |
| PG-PUB-031 | [PUBLIC-PAGES.md:31](../PUBLIC-PAGES.md#L31) | دسته FAQ؛ GET /faq/category/{slug} — faq.category؛ Frontend\FAQController@category؛ frontend.faq-list | FR-118 | پیوند قابلیت |
| PG-PUB-032 | [PUBLIC-PAGES.md:32](../PUBLIC-PAGES.md#L32) | سؤال FAQ؛ GET /faq/{slug} — faq.single؛ Frontend\FAQController@single؛ frontend.faq | FR-118 | پیوند قابلیت |
| PG-PUB-033 | [PUBLIC-PAGES.md:33](../PUBLIC-PAGES.md#L33) | فهرست قوانین؛ GET /rules — rules؛ Frontend\RuleController@index؛ frontend.rules | FR-118 | پیوند قابلیت |
| PG-PUB-034 | [PUBLIC-PAGES.md:34](../PUBLIC-PAGES.md#L34) | قانون؛ GET /rules/{slug} — rules.single؛ Frontend\RuleController@single؛ frontend.rule | FR-118 | پیوند قابلیت |
| PG-PUB-035 | [PUBLIC-PAGES.md:35](../PUBLIC-PAGES.md#L35) | درباره ما؛ GET /about-us — about؛ Frontend\PageController@about؛ frontend.about | FR-004 | پیوند قابلیت |
| PG-PUB-036 | [PUBLIC-PAGES.md:36](../PUBLIC-PAGES.md#L36) | تماس با ما؛ GET /contact-us — contact؛ Frontend\PageController@contact؛ frontend.contact | FR-004 | پیوند قابلیت |
| PG-PUB-037 | [PUBLIC-PAGES.md:37](../PUBLIC-PAGES.md#L37) | تعرفه‌ها؛ GET /tariffs — tariffs؛ Frontend\PageController@tariffs؛ frontend.tariffs | FR-004، FR-097 | پیوند قابلیت |
| PG-PUB-038 | [PUBLIC-PAGES.md:38](../PUBLIC-PAGES.md#L38) | صفحه CMS؛ GET /{slug} — pages؛ Frontend\PageController@index؛ frontend.page یا خروجی سفارشی | FR-118، FR-004 | پیوند قابلیت |
| PG-PUB-039 | [PUBLIC-PAGES.md:39](../PUBLIC-PAGES.md#L39) | لینک کوتاه؛ GET /r/{code} — short.link؛ ShortLinkController@index؛ redirect | FR-005 | پیوند قابلیت |
| PG-PUB-047 | [PUBLIC-PAGES.md:47](../PUBLIC-PAGES.md#L47) | فیلتر مسابقات؛ POST /tournaments — competitions.ajax؛ AJAX؛ 16 مورد در صفحه | FR-036 | پیوند قابلیت |
| PG-PUB-048 | [PUBLIC-PAGES.md:48](../PUBLIC-PAGES.md#L48) | فیلتر رتبه‌بندی؛ POST /rankings — rankings.ajax؛ AJAX؛ 20 مورد در صفحه | FR-073 | پیوند قابلیت |
| PG-PUB-049 | [PUBLIC-PAGES.md:49](../PUBLIC-PAGES.md#L49) | فیلتر مجریان؛ POST /moderators — moderators.ajax؛ AJAX؛ 20 مورد در صفحه | FR-005، FR-077 | پیوند قابلیت |
| PG-PUB-050 | [PUBLIC-PAGES.md:50](../PUBLIC-PAGES.md#L50) | صفحه‌بندی/جست‌وجوی FAQ؛ POST /faq — faq.ajax؛ AJAX؛ فقط status=2 | FR-118 | پیوند قابلیت |
| PG-PUB-051 | [PUBLIC-PAGES.md:51](../PUBLIC-PAGES.md#L51) | صفحه‌بندی/جست‌وجوی قوانین؛ POST /rules — rules.ajax؛ AJAX؛ فقط status=1 | FR-118 | پیوند قابلیت |
| PG-PUB-052 | [PUBLIC-PAGES.md:52](../PUBLIC-PAGES.md#L52) | عملیات جزئیات مسابقه؛ POST /t/AT{id}/action؛ CommandHandler؛ جزئیات مجوز در مرحله 03/07 | FR-037، FR-039، FR-048، FR-057، FR-068، FR-069 | پیوند قابلیت |
| PG-PUB-053 | [PUBLIC-PAGES.md:53](../PUBLIC-PAGES.md#L53) | کنترل شناسه پلتفرم؛ POST /t/AT{id}/platform-id-check؛ برای ثبت‌نام مسابقه | FR-035، FR-048 | پیوند قابلیت |
| PG-PUB-054 | [PUBLIC-PAGES.md:54](../PUBLIC-PAGES.md#L54) | عملیات پروفایل؛ POST /u/{id}/action؛ کنترلر ProfileController؛ مجموعه actionهای پروفایل | FR-020، FR-021، FR-022، FR-023، FR-106 | پیوند قابلیت |
| PG-PUB-055 | [PUBLIC-PAGES.md:55](../PUBLIC-PAGES.md#L55) | بلاک/رفع بلاک؛ GET /u/block/{user} و /u/unblock/{user}؛ middleware auth | FR-025 | پیوند قابلیت |
| PG-PUB-056 | [PUBLIC-PAGES.md:56](../PUBLIC-PAGES.md#L56) | ثبت دیدگاه مقاله؛ POST /blog/{slug}/comments؛ middleware auth | FR-116 | پیوند قابلیت |
| PG-PUB-057 | [PUBLIC-PAGES.md:57](../PUBLIC-PAGES.md#L57) | دریافت دیدگاه؛ GET /blog/{slug}/comments؛ JSON | FR-116 | پیوند قابلیت |
| PG-PUB-058 | [PUBLIC-PAGES.md:58](../PUBLIC-PAGES.md#L58) | حذف دیدگاه؛ GET /blog/delete/{commentId}؛ کنترلر بررسی مالکیت/دسترسی؛ آزمون عملیاتی نشده | FR-116 | پیوند قابلیت |
| PG-PUB-059 | [PUBLIC-PAGES.md:59](../PUBLIC-PAGES.md#L59) | پرسیدن سؤال FAQ؛ GET /faq/create و POST /faq/create؛ کنترلر کاربر واردشده را مطالبه می‌کند؛ مهمان به login هدایت می‌شود | FR-118 | پیوند قابلیت |
| PG-PUB-060 | [PUBLIC-PAGES.md:60](../PUBLIC-PAGES.md#L60) | ثبت رأی/لایک/ذخیره/دنبال‌کردن؛ routeهای api.* در routes/web.php؛ اسکریپت‌های مشترک؛ دسترسی دقیق در مرحله 05/09 | FR-024، FR-026، FR-027 | پیوند قابلیت |
| PG-PUB-061 | [PUBLIC-PAGES.md:61](../PUBLIC-PAGES.md#L61) | امتیازدهی مسابقه؛ GET /competition-rating/pending و POST /competition-rating؛ در global-scripts فقط برای auth فعال می‌شود | FR-026، FR-039 | پیوند قابلیت |
| PG-PUB-073 | [PUBLIC-PAGES.md:73](../PUBLIC-PAGES.md#L73) | /dashboard و /dashboard/*؛ داشبورد کاربر؛ مرحله 05 | FR-019، FR-046 | مرز دامنه/تکرار شاهد |
| PG-PUB-074 | [PUBLIC-PAGES.md:74](../PUBLIC-PAGES.md#L74) | /profile-wizard/*؛ تکمیل حساب؛ مرحله 03 | FR-012 | مرز دامنه/تکرار شاهد |
| PG-PUB-075 | [PUBLIC-PAGES.md:75](../PUBLIC-PAGES.md#L75) | /onboarding/*؛ انتخاب بازی/بازیکن پس از ثبت‌نام؛ مرحله 05 | FR-013 | مرز دامنه/تکرار شاهد |
| PG-PUB-076 | [PUBLIC-PAGES.md:76](../PUBLIC-PAGES.md#L76) | /@{username}؛ نمای جدید پروفایل با middleware auth | FR-014 | مرز دامنه/تکرار شاهد |
| PG-PUB-077 | [PUBLIC-PAGES.md:77](../PUBLIC-PAGES.md#L77) | /chats، /chat؛ پیام‌رسان؛ مرحله 05/09 | FR-028، FR-029 | مرز دامنه/تکرار شاهد |
| PG-PUB-078 | [PUBLIC-PAGES.md:78](../PUBLIC-PAGES.md#L78) | /admin/*؛ پنل مدیریت؛ مرحله 06 | FR-121، FR-123 | مرز دامنه/تکرار شاهد |
| PG-PUB-079 | [PUBLIC-PAGES.md:79](../PUBLIC-PAGES.md#L79) | /api/*؛ قرارداد API؛ مرحله 09 | FR-130 | مرز دامنه/تکرار شاهد |

## USER-DASHBOARD-PAGES.md

| شناسه | مرجع ردیف | شرح منبع (همه ستون‌ها) | FR مرتبط | نوع ردیابی |
|---|---|---|---|---|
| PG-USR-012 | [USER-DASHBOARD-PAGES.md:12](../USER-DASHBOARD-PAGES.md#L12) | GET؛ /dashboard؛ Dashboard\HomeController@index؛ احراز هویت در سازنده کنترلر | FR-019 | پیوند قابلیت |
| PG-USR-013 | [USER-DASHBOARD-PAGES.md:13](../USER-DASHBOARD-PAGES.md#L13) | GET؛ /dashboard/tweets/{id}؛ Dashboard\HomeController@showTweet؛ احراز هویت در سازنده کنترلر | FR-019، FR-022 | پیوند قابلیت |
| PG-USR-014 | [USER-DASHBOARD-PAGES.md:14](../USER-DASHBOARD-PAGES.md#L14) | GET؛ /dashboard/suggested-users؛ closure در routes/web.php؛ auth | FR-013 | پیوند قابلیت |
| PG-USR-015 | [USER-DASHBOARD-PAGES.md:15](../USER-DASHBOARD-PAGES.md#L15) | GET؛ /@{username}؛ Dashboard\UserProfileController@show؛ auth | FR-014 | پیوند قابلیت |
| PG-USR-016 | [USER-DASHBOARD-PAGES.md:16](../USER-DASHBOARD-PAGES.md#L16) | GET؛ /onboarding؛ OnboardingController@start؛ auth | FR-013 | پیوند قابلیت |
| PG-USR-017 | [USER-DASHBOARD-PAGES.md:17](../USER-DASHBOARD-PAGES.md#L17) | GET/POST؛ /onboarding/games؛ OnboardingController@games/storeGames؛ auth | FR-013 | پیوند قابلیت |
| PG-USR-018 | [USER-DASHBOARD-PAGES.md:18](../USER-DASHBOARD-PAGES.md#L18) | GET؛ /onboarding/players؛ OnboardingController@players؛ auth | FR-013 | پیوند قابلیت |
| PG-USR-019 | [USER-DASHBOARD-PAGES.md:19](../USER-DASHBOARD-PAGES.md#L19) | GET؛ /onboarding/done؛ OnboardingController@done؛ auth | FR-013 | پیوند قابلیت |
| PG-USR-020 | [USER-DASHBOARD-PAGES.md:20](../USER-DASHBOARD-PAGES.md#L20) | GET؛ /chats؛ Frontend\ChatController@index؛ auth | FR-028 | پیوند قابلیت |
| PG-USR-021 | [USER-DASHBOARD-PAGES.md:21](../USER-DASHBOARD-PAGES.md#L21) | GET؛ /chat-media/{message}/{variant}؛ api\ChatController@media؛ auth و کنترل عضویت در چت | FR-029، FR-132 | پیوند قابلیت |
| PG-USR-022 | [USER-DASHBOARD-PAGES.md:22](../USER-DASHBOARD-PAGES.md#L22) | GET؛ /private/{user_id}/{file_name}؛ PrivateStorageController@index؛ auth؛ سیاست دسترسی در مرحله 09/11 | FR-132 | پیوند قابلیت |
| PG-USR-030 | [USER-DASHBOARD-PAGES.md:30](../USER-DASHBOARD-PAGES.md#L30) | وضعیت حساب و بلاک؛ PATCH /dashboard/status؛ GET /dashboard/block/list | FR-015، FR-025 | پیوند قابلیت |
| PG-USR-031 | [USER-DASHBOARD-PAGES.md:31](../USER-DASHBOARD-PAGES.md#L31) | اعلان‌ها؛ GET /dashboard/notifications؛ GET /dashboard/notifications/ajax؛ GET /dashboard/notifications/menu؛ GET/POST /dashboard/notifications/readAll؛ PATCH /dashboard/notifications/mark؛ POST پاسخ follow request، دعوت شرکت‌کننده و دعوت مدیر | FR-111، FR-112، FR-024، FR-050، FR-055 | پیوند قابلیت |
| PG-USR-032 | [USER-DASHBOARD-PAGES.md:32](../USER-DASHBOARD-PAGES.md#L32) | کیف پول؛ GET /dashboard/wallet؛ GET /dashboard/checkoff؛ GET /dashboard/remove-off | FR-081، FR-083، FR-084 | پیوند قابلیت |
| PG-USR-033 | [USER-DASHBOARD-PAGES.md:33](../USER-DASHBOARD-PAGES.md#L33) | روابط؛ GET /dashboard/followings و /ajax؛ POST /dashboard/followings/remove-follower | FR-024 | پیوند قابلیت |
| PG-USR-034 | [USER-DASHBOARD-PAGES.md:34](../USER-DASHBOARD-PAGES.md#L34) | محرومیت مسابقه؛ GET /dashboard/ban-users و /ajax؛ GET /dashboard/ban-users/delete/{id} | FR-052 | پیوند قابلیت |
| PG-USR-035 | [USER-DASHBOARD-PAGES.md:35](../USER-DASHBOARD-PAGES.md#L35) | سوابق مالی؛ GET /dashboard/payments؛ GET /dashboard/payments/walletTransactions؛ GET /dashboard/payments/checkouts؛ GET /dashboard/payments/ajax؛ POST /dashboard/payments/check؛ POST /dashboard/payments/checkAddGift؛ POST /dashboard/payments/checkopt؛ GET /dashboard/payments/cancelWithdraws | FR-081، FR-083، FR-084، FR-085 | پیوند قابلیت |
| PG-USR-036 | [USER-DASHBOARD-PAGES.md:36](../USER-DASHBOARD-PAGES.md#L36) | تنظیمات؛ GET /dashboard/settings؛ ANY /dashboard/settings/games؛ POST update، updateUsernameGames، identify، update-password، verify-data، verify-token و deactivateAccount؛ GET set-token/{type} | FR-015، FR-016، FR-017، FR-018، FR-010، FR-035 | پیوند قابلیت |
| PG-USR-037 | [USER-DASHBOARD-PAGES.md:37](../USER-DASHBOARD-PAGES.md#L37) | برنامه بازی‌ها؛ GET /dashboard/matches؛ GET /dashboard/matches/ajax؛ GET pending-time-offer؛ POST respond؛ POST /dashboard/matches/{competition_id} | FR-066، FR-067، FR-068، FR-069، FR-070، FR-071، FR-072 | پیوند قابلیت |
| PG-USR-038 | [USER-DASHBOARD-PAGES.md:38](../USER-DASHBOARD-PAGES.md#L38) | تیکت‌ها؛ GET /dashboard/tickets؛ GET ajax؛ GET create؛ POST store؛ GET/POST/DELETE /dashboard/tickets/{ticket_id} | FR-102، FR-103، FR-104 | پیوند قابلیت |
| PG-USR-039 | [USER-DASHBOARD-PAGES.md:39](../USER-DASHBOARD-PAGES.md#L39) | اعتراض مسابقه؛ GET /dashboard/complaint؛ GET ajax؛ GET /dashboard/complaint/{complaint_id}؛ POST پاسخ | FR-078، FR-079، FR-080 | پیوند قابلیت |
| PG-USR-040 | [USER-DASHBOARD-PAGES.md:40](../USER-DASHBOARD-PAGES.md#L40) | کد تخفیف مسابقه؛ GET /dashboard/competitionCoupon؛ GET/POST add؛ GET ajax؛ GET /dashboard/competitionCoupon/{id} برای حذف | FR-101 | پیوند قابلیت |
| PG-USR-041 | [USER-DASHBOARD-PAGES.md:41](../USER-DASHBOARD-PAGES.md#L41) | مسابقات ساخته‌شده؛ GET /dashboard/tournaments؛ GET ajax؛ GET /dashboard/tournaments/{id} برای ویرایش؛ POST همان مسیر برای عملیات؛ POST /dashboard/tournaments/{competition_id}/announcement و /terms؛ POST prepay و store | FR-040، FR-041، FR-042، FR-043، FR-044، FR-045، FR-046، FR-057، FR-058 | پیوند قابلیت |
| PG-USR-042 | [USER-DASHBOARD-PAGES.md:42](../USER-DASHBOARD-PAGES.md#L42) | مسابقات شرکت‌کرده؛ GET /dashboard/tournaments/plays و ajax؛ GET /dashboard/tournaments/cansel/{id} برای انصراف | FR-053، FR-054 | پیوند قابلیت |
| PG-USR-043 | [USER-DASHBOARD-PAGES.md:43](../USER-DASHBOARD-PAGES.md#L43) | موارد دنبال‌شده/ذخیره‌شده؛ GET /dashboard/tournaments/followings؛ GET blogs؛ GET ajax، ajax/blogs و ajax/posts | FR-027 | پیوند قابلیت |
| PG-USR-044 | [USER-DASHBOARD-PAGES.md:44](../USER-DASHBOARD-PAGES.md#L44) | طرح Pro؛ GET /dashboard/pro | FR-097، FR-098، FR-099 | پیوند قابلیت |
| PG-USR-045 | [USER-DASHBOARD-PAGES.md:45](../USER-DASHBOARD-PAGES.md#L45) | خروج؛ GET /dashboard/logout | FR-010 | پیوند قابلیت |
| PG-USR-046 | [USER-DASHBOARD-PAGES.md:46](../USER-DASHBOARD-PAGES.md#L46) | درخواست تسویه route-bound؛ GET /dashboard/checkout/request/{user} | FR-083، FR-084 | پیوند قابلیت |
| PG-USR-054 | [USER-DASHBOARD-PAGES.md:54](../USER-DASHBOARD-PAGES.md#L54) | پرداخت؛ /api/pay و /api/pay/{order_id}/complete؛ آغاز و تکمیل مجدد پرداخت | FR-087، FR-088، FR-089، FR-090، FR-091 | پیوند قابلیت |
| PG-USR-055 | [USER-DASHBOARD-PAGES.md:55](../USER-DASHBOARD-PAGES.md#L55) | ذخیره و تعامل؛ /api/save، /api/vote، /api/rate، /api/toggleLike، /api/toggleDislike، /api/toggleFollow، /api/unfollow، /api/repost؛ ذخیره، رأی، امتیاز، لایک، دنبال‌کردن و بازنشر | FR-024، FR-026، FR-027، FR-022 | پیوند قابلیت |
| PG-USR-056 | [USER-DASHBOARD-PAGES.md:56](../USER-DASHBOARD-PAGES.md#L56) | امتیاز مسابقه؛ GET /api/competition-rating/pending؛ POST /api/competition-rating؛ خواندن مسابقه در انتظار امتیاز و ثبت امتیاز | FR-026، FR-039 | پیوند قابلیت |
| PG-USR-057 | [USER-DASHBOARD-PAGES.md:57](../USER-DASHBOARD-PAGES.md#L57) | پیام‌رسان؛ /api/chat/list، sendMessage، fetchMessages، deleteMessage، seenMessage، archive، create/{id}؛ فهرست، ارسال، دریافت، حذف، دیده‌شدن، آرشیو و ایجاد چت | FR-028، FR-029، FR-030، FR-031، FR-032 | پیوند قابلیت |
| PG-USR-058 | [USER-DASHBOARD-PAGES.md:58](../USER-DASHBOARD-PAGES.md#L58) | گزارش؛ /api/reportcomment؛ گزارش دیدگاه | FR-106، FR-116 | پیوند قابلیت |
| PG-USR-059 | [USER-DASHBOARD-PAGES.md:59](../USER-DASHBOARD-PAGES.md#L59) | پروفایل؛ /u/{username} و /u/{id}/action؛ پروفایل عمومی و عملیات پست/دیوار؛ جزئیات در مرحله 04 و سند اجتماعی | FR-014، FR-020، FR-021، FR-022، FR-023 | پیوند قابلیت |
| PG-USR-067 | [USER-DASHBOARD-PAGES.md:67](../USER-DASHBOARD-PAGES.md#L67) | بلاک کاربران؛ Block؛ مسدودسازی شخصی دوطرفه در تجربه اجتماعی | FR-025 | مرز دامنه/تکرار شاهد |
| PG-USR-068 | [USER-DASHBOARD-PAGES.md:68](../USER-DASHBOARD-PAGES.md#L68) | محرومیت کاربران؛ CompetitionBan؛ محدودیت شرکت در مسابقه، با creator_id | FR-052 | مرز دامنه/تکرار شاهد |
| PG-USR-069 | [USER-DASHBOARD-PAGES.md:69](../USER-DASHBOARD-PAGES.md#L69) | اعتراض؛ Complaint؛ پرونده اختلاف درباره بازی/نتیجه مسابقه | FR-078، FR-079 | مرز دامنه/تکرار شاهد |
| PG-USR-070 | [USER-DASHBOARD-PAGES.md:70](../USER-DASHBOARD-PAGES.md#L70) | تیکت؛ Ticket؛ درخواست عمومی پشتیبانی؛ تیکت‌های متصل به Complaint از فهرست عادی جدا می‌شوند | FR-102، FR-105 | مرز دامنه/تکرار شاهد |
| PG-USR-071 | [USER-DASHBOARD-PAGES.md:71](../USER-DASHBOARD-PAGES.md#L71) | موارد ذخیره‌شده؛ Like/save relationship؛ پست‌های ذخیره‌شده؛ معادل دنبال‌کردن وبلاگ/نویسنده نیست | FR-027 | مرز دامنه/تکرار شاهد |
| PG-USR-072 | [USER-DASHBOARD-PAGES.md:72](../USER-DASHBOARD-PAGES.md#L72) | پروفایل /@username؛ پروفایل داخلی احراز‌شده؛ با پروفایل عمومی /u/{username} فرق دارد | FR-014 | مرز دامنه/تکرار شاهد |
| PG-USR-073 | [USER-DASHBOARD-PAGES.md:73](../USER-DASHBOARD-PAGES.md#L73) | مسابقات من؛ مدیریت/مالکیت مسابقه؛ مسابقات ساخته‌شده یا مدیریت‌شده | FR-046 | مرز دامنه/تکرار شاهد |
| PG-USR-074 | [USER-DASHBOARD-PAGES.md:74](../USER-DASHBOARD-PAGES.md#L74) | مسابقات شرکت‌کرده؛ مشارکت؛ مسابقاتی که کاربر به‌عنوان شرکت‌کننده در آن‌ها عضو است | FR-054 | مرز دامنه/تکرار شاهد |

## ADMIN-DASHBOARD-ROUTES.md

| شناسه | مرجع ردیف | شرح منبع (همه ستون‌ها) | FR مرتبط | نوع ردیابی |
|---|---|---|---|---|
| PG-ADM-023 | [ADMIN-DASHBOARD-ROUTES.md:23](../ADMIN-DASHBOARD-ROUTES.md#L23) | ورودی و ابزار؛ GET /admin/؛ POST /admin/optimize؛ POST /admin/icons؛ انتقال به داشبورد، بهینه‌سازی cache، فهرست آیکن | FR-121، FR-129، FR-119 | پیوند قابلیت |
| PG-ADM-024 | [ADMIN-DASHBOARD-ROUTES.md:24](../ADMIN-DASHBOARD-ROUTES.md#L24) | داشبورد؛ GET /admin/home؛ شاخص‌ها، کاربران اخیر، صف‌های مالی/مدارک/تیکت/گزارش | FR-121، FR-127 | پیوند قابلیت |
| PG-ADM-025 | [ADMIN-DASHBOARD-ROUTES.md:25](../ADMIN-DASHBOARD-ROUTES.md#L25) | آمار بازدید؛ GET /admin/visits؛ آمار بازدید و صفحه‌نمایش | FR-126، FR-127 | پیوند قابلیت |
| PG-ADM-026 | [ADMIN-DASHBOARD-ROUTES.md:26](../ADMIN-DASHBOARD-ROUTES.md#L26) | مالی؛ GET /admin/financial؛ /admin/frozenAssets؛ /admin/wallTransactions؛ /admin/income؛ سفارش، دارایی مسدود، تراکنش کیف پول، درآمد | FR-081، FR-082، FR-086، FR-096 | پیوند قابلیت |
| PG-ADM-027 | [ADMIN-DASHBOARD-ROUTES.md:27](../ADMIN-DASHBOARD-ROUTES.md#L27) | تسویه؛ GET /admin/checkouts؛ POST /admin/checkouts/action؛ فهرست برداشت و تأیید/رد | FR-084، FR-086 | پیوند قابلیت |
| PG-ADM-028 | [ADMIN-DASHBOARD-ROUTES.md:28](../ADMIN-DASHBOARD-ROUTES.md#L28) | اعلان؛ GET /admin/notifications؛ GET /admin/notifications/add؛ POST /admin/notifications/add؛ GET /admin/notifications/read-all؛ POST /admin/notifications/read؛ فهرست، ساخت، ارسال سراسری، خواندن | FR-111، FR-114 | پیوند قابلیت |
| PG-ADM-029 | [ADMIN-DASHBOARD-ROUTES.md:29](../ADMIN-DASHBOARD-ROUTES.md#L29) | احراز هویت؛ GET /admin/identify؛ صف مدارک و کارت‌های بانکی در انتظار | FR-110 | پیوند قابلیت |
| PG-ADM-030 | [ADMIN-DASHBOARD-ROUTES.md:30](../ADMIN-DASHBOARD-ROUTES.md#L30) | کاربران؛ GET /admin/users؛ GET /admin/users/{id}/edit؛ POST /admin/users/add؛ POST /admin/users/{id}/edit؛ POST /admin/users/{id}/delete؛ فهرست، ایجاد، ویرایش، حذف، مالی، مدارک و محدودیت | FR-122، FR-110، FR-109، FR-086، FR-123 | پیوند قابلیت |
| PG-ADM-031 | [ADMIN-DASHBOARD-ROUTES.md:31](../ADMIN-DASHBOARD-ROUTES.md#L31) | گروه‌ها؛ GET /admin/groups؛ POST /admin/groups/categories؛ GET /admin/groups/permissions/{roleId}؛ GET /admin/groups/adduser/{roleId}؛ POST /admin/groups/syncPermissionsToRole؛ POST /admin/groups/syncUserToRole؛ نقش، Permission و تخصیص مدیر | FR-123 | پیوند قابلیت |
| PG-ADM-032 | [ADMIN-DASHBOARD-ROUTES.md:32](../ADMIN-DASHBOARD-ROUTES.md#L32) | مسابقات؛ GET /admin/tournaments؛ GET /admin/tournaments/{id}/review؛ POST /admin/tournaments/{id}/approval؛ POST /admin/tournaments/{id}/slider؛ GET /admin/tournaments/{id}؛ فهرست، بررسی، تأیید/رد، اسلایدر و حذف | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | پیوند قابلیت |
| PG-ADM-033 | [ADMIN-DASHBOARD-ROUTES.md:33](../ADMIN-DASHBOARD-ROUTES.md#L33) | تیکت؛ GET /admin/tickets؛ GET /admin/tickets/{id}؛ POST /admin/tickets/*؛ GET/POST /admin/tickets/categories؛ فهرست، مشاهده، پیام، وضعیت و دسته‌بندی | FR-102، FR-103، FR-104، FR-105 | پیوند قابلیت |
| PG-ADM-034 | [ADMIN-DASHBOARD-ROUTES.md:34](../ADMIN-DASHBOARD-ROUTES.md#L34) | گزارش کاربر؛ GET /admin/reports؛ GET /admin/reports/{id}؛ PATCH /admin/reports/{id}؛ مشاهده و تغییر وضعیت | FR-107 | پیوند قابلیت |
| PG-ADM-035 | [ADMIN-DASHBOARD-ROUTES.md:35](../ADMIN-DASHBOARD-ROUTES.md#L35) | دیدگاه؛ GET /admin/comments؛ POST /admin/comments/action؛ GET /admin/comments/reports؛ بررسی، انتشار/حذف و گزارش | FR-106، FR-107 | پیوند قابلیت |
| PG-ADM-036 | [ADMIN-DASHBOARD-ROUTES.md:36](../ADMIN-DASHBOARD-ROUTES.md#L36) | بازی؛ GET /admin/games؛ GET /admin/games/add؛ GET /admin/games/{id}/edit؛ POST /admin/games/add؛ POST /admin/games/{id}/edit؛ GET/POST categories و consoles؛ کاتالوگ بازی، دسته و کنسول | FR-034 | پیوند قابلیت |
| PG-ADM-037 | [ADMIN-DASHBOARD-ROUTES.md:37](../ADMIN-DASHBOARD-ROUTES.md#L37) | وبلاگ و تگ؛ GET /admin/blog؛ GET /admin/blog/add؛ GET /admin/blog/post/{id}/edit؛ POST /admin/blog/add؛ POST /admin/blog/post/{id}/edit؛ GET/POST /admin/blog/categories؛ تگ‌ها در /admin/tags/*؛ مدیریت پست، دسته و تگ | FR-117 | پیوند قابلیت |
| PG-ADM-038 | [ADMIN-DASHBOARD-ROUTES.md:38](../ADMIN-DASHBOARD-ROUTES.md#L38) | برگه؛ GET /admin/pages؛ GET /admin/pages/add؛ GET /admin/pages/{id}/edit؛ POST /admin/pages/add؛ POST /admin/pages/{id}/edit؛ مدیریت برگه و انتشار | FR-118 | پیوند قابلیت |
| PG-ADM-039 | [ADMIN-DASHBOARD-ROUTES.md:39](../ADMIN-DASHBOARD-ROUTES.md#L39) | منو؛ GET/POST /admin/nav-menus؛ مدیریت منوی والد/فرزند | FR-119 | پیوند قابلیت |
| PG-ADM-040 | [ADMIN-DASHBOARD-ROUTES.md:40](../ADMIN-DASHBOARD-ROUTES.md#L40) | تعرفه و تخفیف؛ GET/POST/PATCH/DELETE /admin/plans/*؛ GET/POST/PATCH/DELETE /admin/discount/*؛ طرح و کد تخفیف | FR-097، FR-099، FR-100 | پیوند قابلیت |
| PG-ADM-041 | [ADMIN-DASHBOARD-ROUTES.md:41](../ADMIN-DASHBOARD-ROUTES.md#L41) | FAQ و قوانین؛ GET/POST /admin/faq/*؛ GET/POST /admin/rules؛ پرسش، پاسخ، دسته و قوانین | FR-118 | پیوند قابلیت |
| PG-ADM-042 | [ADMIN-DASHBOARD-ROUTES.md:42](../ADMIN-DASHBOARD-ROUTES.md#L42) | واژه ممنوع؛ GET/POST /admin/badwords؛ POST /admin/badwords/destroy/{badWord}؛ افزودن و حذف | FR-108 | پیوند قابلیت |
| PG-ADM-043 | [ADMIN-DASHBOARD-ROUTES.md:43](../ADMIN-DASHBOARD-ROUTES.md#L43) | لوکیشن؛ GET/POST /admin/locations؛ کشور، استان و شهر | FR-125 | پیوند قابلیت |
| PG-ADM-044 | [ADMIN-DASHBOARD-ROUTES.md:44](../ADMIN-DASHBOARD-ROUTES.md#L44) | تنظیمات؛ GET/POST /admin/settings؛ GET/POST /admin/theme-options؛ تنظیمات اصلی و قالب | FR-125، FR-131، FR-119 | پیوند قابلیت |
| PG-ADM-045 | [ADMIN-DASHBOARD-ROUTES.md:45](../ADMIN-DASHBOARD-ROUTES.md#L45) | رسانه؛ POST /admin/media/uploadImages؛ آپلود تصویر برای بازی، وبلاگ و برگه | FR-120، FR-132 | پیوند قابلیت |
| PG-ADM-053 | [ADMIN-DASHBOARD-ROUTES.md:53](../ADMIN-DASHBOARD-ROUTES.md#L53) | 33؛ GET؛ بدون نام؛ / | FR-121 | قید امنیت/تکرار شاهد |
| PG-ADM-054 | [ADMIN-DASHBOARD-ROUTES.md:54](../ADMIN-DASHBOARD-ROUTES.md#L54) | 35؛ POST؛ admin.optimize؛ /optimize | FR-129 | قید امنیت/تکرار شاهد |
| PG-ADM-055 | [ADMIN-DASHBOARD-ROUTES.md:55](../ADMIN-DASHBOARD-ROUTES.md#L55) | 36؛ POST؛ admin.icons؛ /icons | FR-119 | قید امنیت/تکرار شاهد |
| PG-ADM-056 | [ADMIN-DASHBOARD-ROUTES.md:56](../ADMIN-DASHBOARD-ROUTES.md#L56) | 38؛ GET؛ admin.visits.all؛ /visits/ | FR-126، FR-127 | قید امنیت/تکرار شاهد |
| PG-ADM-057 | [ADMIN-DASHBOARD-ROUTES.md:57](../ADMIN-DASHBOARD-ROUTES.md#L57) | 96؛ GET؛ admin.notification.add؛ /notifications/add | FR-114 | قید امنیت/تکرار شاهد |
| PG-ADM-058 | [ADMIN-DASHBOARD-ROUTES.md:58](../ADMIN-DASHBOARD-ROUTES.md#L58) | 97؛ POST؛ admin.notifications.read؛ /notifications/read | FR-111 | قید امنیت/تکرار شاهد |
| PG-ADM-059 | [ADMIN-DASHBOARD-ROUTES.md:59](../ADMIN-DASHBOARD-ROUTES.md#L59) | 127؛ PATCH؛ admin.plans.update؛ /plans/update/{plan} | FR-097 | قید امنیت/تکرار شاهد |
| PG-ADM-060 | [ADMIN-DASHBOARD-ROUTES.md:60](../ADMIN-DASHBOARD-ROUTES.md#L60) | 141؛ PATCH؛ admin.discount.update؛ /discount/update/{plan} | FR-100 | قید امنیت/تکرار شاهد |
| PG-ADM-061 | [ADMIN-DASHBOARD-ROUTES.md:61](../ADMIN-DASHBOARD-ROUTES.md#L61) | 156؛ POST؛ admin.users.update؛ /users/{id}/edit | FR-122، FR-110، FR-086، FR-123 | قید امنیت/تکرار شاهد |
| PG-ADM-062 | [ADMIN-DASHBOARD-ROUTES.md:62](../ADMIN-DASHBOARD-ROUTES.md#L62) | 160؛ POST؛ admin.games.store؛ /games/add | FR-034 | قید امنیت/تکرار شاهد |
| PG-ADM-063 | [ADMIN-DASHBOARD-ROUTES.md:63](../ADMIN-DASHBOARD-ROUTES.md#L63) | 161؛ POST؛ admin.games.update؛ /games/{id}/edit | FR-034 | قید امنیت/تکرار شاهد |
| PG-ADM-064 | [ADMIN-DASHBOARD-ROUTES.md:64](../ADMIN-DASHBOARD-ROUTES.md#L64) | 180؛ POST؛ admin.blog.post.store؛ /blog/add | FR-117 | قید امنیت/تکرار شاهد |
| PG-ADM-065 | [ADMIN-DASHBOARD-ROUTES.md:65](../ADMIN-DASHBOARD-ROUTES.md#L65) | 181؛ POST؛ admin.blog.post.update؛ /blog/post/{id}/edit | FR-117 | قید امنیت/تکرار شاهد |
| PG-ADM-066 | [ADMIN-DASHBOARD-ROUTES.md:66](../ADMIN-DASHBOARD-ROUTES.md#L66) | 198؛ GET؛ admin.tags.load؛ /tags/load | FR-117 | قید امنیت/تکرار شاهد |
| PG-ADM-067 | [ADMIN-DASHBOARD-ROUTES.md:67](../ADMIN-DASHBOARD-ROUTES.md#L67) | 199؛ POST؛ admin.tags.add؛ /tags/tags | FR-117 | قید امنیت/تکرار شاهد |
| PG-ADM-068 | [ADMIN-DASHBOARD-ROUTES.md:68](../ADMIN-DASHBOARD-ROUTES.md#L68) | 200؛ GET؛ admin.tags.loadByIds؛ /tags/ | FR-117 | قید امنیت/تکرار شاهد |
| PG-ADM-069 | [ADMIN-DASHBOARD-ROUTES.md:69](../ADMIN-DASHBOARD-ROUTES.md#L69) | 212؛ POST؛ admin.pages.store؛ /pages/add | FR-118 | قید امنیت/تکرار شاهد |
| PG-ADM-070 | [ADMIN-DASHBOARD-ROUTES.md:70](../ADMIN-DASHBOARD-ROUTES.md#L70) | 213؛ POST؛ admin.pages.update؛ /pages/{id}/edit | FR-118 | قید امنیت/تکرار شاهد |
| PG-ADM-071 | [ADMIN-DASHBOARD-ROUTES.md:71](../ADMIN-DASHBOARD-ROUTES.md#L71) | 254؛ POST؛ admin.tickets.list؛ /tickets/ | FR-104 | قید امنیت/تکرار شاهد |
| PG-ADM-072 | [ADMIN-DASHBOARD-ROUTES.md:72](../ADMIN-DASHBOARD-ROUTES.md#L72) | 255؛ POST؛ admin.tickets.messages؛ /tickets/messages | FR-103 | قید امنیت/تکرار شاهد |
| PG-ADM-073 | [ADMIN-DASHBOARD-ROUTES.md:73](../ADMIN-DASHBOARD-ROUTES.md#L73) | 259؛ POST؛ admin.tickets.deleteMessage؛ /tickets/deleteMessage | FR-103، FR-104 | قید امنیت/تکرار شاهد |
| PG-ADM-074 | [ADMIN-DASHBOARD-ROUTES.md:74](../ADMIN-DASHBOARD-ROUTES.md#L74) | 260؛ POST؛ admin.tickets.editMessage؛ /tickets/editMessage | FR-103، FR-104 | قید امنیت/تکرار شاهد |
| PG-ADM-075 | [ADMIN-DASHBOARD-ROUTES.md:75](../ADMIN-DASHBOARD-ROUTES.md#L75) | 261؛ POST؛ admin.tickets.create؛ /tickets/createTicket | FR-102، FR-104 | قید امنیت/تکرار شاهد |
| PG-ADM-076 | [ADMIN-DASHBOARD-ROUTES.md:76](../ADMIN-DASHBOARD-ROUTES.md#L76) | 312؛ POST؛ admin.groups.permissions.store؛ /groups/syncPermissionsToRole | FR-123 | قید امنیت/تکرار شاهد |
| PG-ADM-077 | [ADMIN-DASHBOARD-ROUTES.md:77](../ADMIN-DASHBOARD-ROUTES.md#L77) | 316؛ POST؛ admin.groups.adduser.store؛ /groups/syncUserToRole | FR-123 | قید امنیت/تکرار شاهد |
| PG-ADM-078 | [ADMIN-DASHBOARD-ROUTES.md:78](../ADMIN-DASHBOARD-ROUTES.md#L78) | 359؛ POST؛ api.upload.images؛ /media/uploadImages | FR-120، FR-132 | قید امنیت/تکرار شاهد |
| PG-ADM-086 | [ADMIN-DASHBOARD-ROUTES.md:86](../ADMIN-DASHBOARD-ROUTES.md#L86) | admin.competitions.delete؛ GET /admin/tournaments/{id}؛ لغو مسابقه، بازپرداخت برخی دارایی‌ها، حذف روابط و خود مسابقه | FR-124، FR-045، FR-095 | قید امنیت/تکرار شاهد |
| PG-ADM-087 | [ADMIN-DASHBOARD-ROUTES.md:87](../ADMIN-DASHBOARD-ROUTES.md#L87) | admin.notifications.read.all؛ GET /admin/notifications/read-all؛ تغییر read_at اعلان‌های مدیر جاری | FR-111 | قید امنیت/تکرار شاهد |

## کنترل
- عمومی: 51 ردیف؛ کاربر: 42 ردیف؛ مدیریت: 51 ردیف؛ مجموع 144 ردیف جدول (با تکرار و مرز دامنه).
