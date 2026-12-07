# فهرست صفحات و مسیرهای رابط عمومی آتوریت

شناسه: AT-RW-PUB-PAGES-004 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
مرجع تفصیلی: [PUBLIC-FRONTEND.md](PUBLIC-FRONTEND.md)

## ۱. صفحات قابل مشاهده بدون ورود

| صفحه | مسیر/نام مسیر | کنترلر | قالب |
|---|---|---|---|
| صفحه اصلی | GET / — home | Frontend\HomeController@index | frontend.home |
| فهرست مسابقات | GET /tournaments — competitions | Frontend\CompetitionController@index | frontend.competitions |
| جزئیات مسابقه | GET /t/{slug} — competitions.single | Frontend\CompetitionController@single | frontend.single-tournament |
| لینک قدیمی شناسه‌ای | GET /t/at{id} — competitions.show.lowercase | Frontend\CompetitionController@singleById | frontend.single-tournament |
| لینک قدیمی uppercase | GET /t/AT{id} — competitions.show | closure → competition URL | redirect |
| iframe مسابقه | GET /t/AT{id}/iframe | Frontend\CompetitionController@iframe | frontend.iframe-tournament |
| صفحه بازی | GET /g/{slug} — games.single | Frontend\GameController@single | frontend.single-game |
| بازیکنان بازی | GET /g/{slug}/players — games.single.players | Frontend\GameController@players | frontend.single-game-players |
| رتبه‌بندی | GET /rankings — rankings | Frontend\RankingController@index | frontend.leaderboard.index |
| مجریان مسابقات | GET /moderators — moderators | Frontend\ModeratorController@index (تعریف تکراری دارد) | frontend.moderators |
| پروفایل عمومی | GET /u/{username} — users.profile | Frontend\ProfileController@index | frontend.profile |
| جست‌وجو | GET /search?s=... — search.index | closure → SearchController@index | frontend.search |
| نتیجه جست‌وجو | GET /search/{slug} — search | Frontend\SearchController@index | frontend.search |
| برچسب وبلاگ | GET /tag/{slug} — tag | Frontend\TagController@index | frontend.blog-tags |
| وبلاگ | GET /blog — blog | Frontend\BlogController@index | frontend.blog یا frontend.blog-archive |
| ویدئوهای وبلاگ | GET /blog/videos — blog.videos | Frontend\BlogController@videos | frontend.blog-category |
| دسته وبلاگ | GET /blog/category/{slug} — blog.category | Frontend\BlogController@category | frontend.blog-category |
| مقاله | GET /blog/{slug} — blog.single | Frontend\BlogController@single | frontend.single-blog |
| دیدگاه‌های مقاله | GET /blog/{slug}/comments | Frontend\BlogController@comments | JSON |
| فهرست FAQ | GET /faq — faq | Frontend\FAQController@index | frontend.faq-list |
| دسته FAQ | GET /faq/category/{slug} — faq.category | Frontend\FAQController@category | frontend.faq-list |
| سؤال FAQ | GET /faq/{slug} — faq.single | Frontend\FAQController@single | frontend.faq |
| فهرست قوانین | GET /rules — rules | Frontend\RuleController@index | frontend.rules |
| قانون | GET /rules/{slug} — rules.single | Frontend\RuleController@single | frontend.rule |
| درباره ما | GET /about-us — about | Frontend\PageController@about | frontend.about |
| تماس با ما | GET /contact-us — contact | Frontend\PageController@contact | frontend.contact |
| تعرفه‌ها | GET /tariffs — tariffs | Frontend\PageController@tariffs | frontend.tariffs |
| صفحه CMS | GET /{slug} — pages | Frontend\PageController@index | frontend.page یا خروجی سفارشی |
| لینک کوتاه | GET /r/{code} — short.link | ShortLinkController@index | redirect |

«قابل مشاهده بدون ورود» به معنی عمومی بودن GET صفحه است؛ برخی دکمه‌ها و عملیات داخل صفحه به ورود، دنبال‌کردن، مالکیت یا تأیید شماره نیاز دارند.

## ۲. عملیات و درخواست‌های تعاملی مرتبط

| عملیات | مسیر | احراز/رفتار مشاهده‌شده |
|---|---|---|
| فیلتر مسابقات | POST /tournaments — competitions.ajax | AJAX؛ 16 مورد در صفحه |
| فیلتر رتبه‌بندی | POST /rankings — rankings.ajax | AJAX؛ 20 مورد در صفحه |
| فیلتر مجریان | POST /moderators — moderators.ajax | AJAX؛ 20 مورد در صفحه |
| صفحه‌بندی/جست‌وجوی FAQ | POST /faq — faq.ajax | AJAX؛ فقط status=2 |
| صفحه‌بندی/جست‌وجوی قوانین | POST /rules — rules.ajax | AJAX؛ فقط status=1 |
| عملیات جزئیات مسابقه | POST /t/AT{id}/action | CommandHandler؛ جزئیات مجوز در مرحله 03/07 |
| کنترل شناسه پلتفرم | POST /t/AT{id}/platform-id-check | برای ثبت‌نام مسابقه |
| عملیات پروفایل | POST /u/{id}/action | کنترلر ProfileController؛ مجموعه actionهای پروفایل |
| بلاک/رفع بلاک | GET /u/block/{user} و /u/unblock/{user} | middleware auth |
| ثبت دیدگاه مقاله | POST /blog/{slug}/comments | middleware auth |
| دریافت دیدگاه | GET /blog/{slug}/comments | JSON |
| حذف دیدگاه | GET /blog/delete/{commentId} | کنترلر بررسی مالکیت/دسترسی؛ آزمون عملیاتی نشده |
| پرسیدن سؤال FAQ | GET /faq/create و POST /faq/create | کنترلر کاربر واردشده را مطالبه می‌کند؛ مهمان به login هدایت می‌شود |
| ثبت رأی/لایک/ذخیره/دنبال‌کردن | routeهای api.* در routes/web.php | اسکریپت‌های مشترک؛ دسترسی دقیق در مرحله 05/09 |
| امتیازدهی مسابقه | GET /competition-rating/pending و POST /competition-rating | در global-scripts فقط برای auth فعال می‌شود |

## ۳. مسیرهای عمومی با اتصال به ورود
- ثبت‌نام و ورود استاندارد و OTP: Auth::routes و routeهای register/login؛ جریان کامل در AUTH-FLOWS.md.
- ایجاد تورنمنت: CTA مهمان به login با مقصد ایجاد مسابقه هدایت می‌شود.
- ثبت‌نام در مسابقه: مهمان از صفحه جزئیات به login با redirect همان صفحه هدایت می‌شود.
- دیدگاه مقاله: مهمان لینک ورود با بازگشت به بخش comments می‌بیند.
- تعامل پروفایل: دنبال‌کردن، پیام، بلاک و گزارش در رابط نمایش داده می‌شود؛ بعضی عملیات برای کاربر واردشده فعال‌اند.

## ۴. مسیرهای خارج از محدوده عمومی
| مسیر | دلیل خروج از دامنه |
|---|---|
| /dashboard و /dashboard/* | داشبورد کاربر؛ مرحله 05 |
| /profile-wizard/* | تکمیل حساب؛ مرحله 03 |
| /onboarding/* | انتخاب بازی/بازیکن پس از ثبت‌نام؛ مرحله 05 |
| /@{username} | نمای جدید پروفایل با middleware auth |
| /chats، /chat | پیام‌رسان؛ مرحله 05/09 |
| /admin/* | پنل مدیریت؛ مرحله 06 |
| /api/* | قرارداد API؛ مرحله 09 |

## ۵. موارد قابل توجه در route inventory
1. GET /moderators در line 271 با Route::view و سپس در گروه /moderators در line 473 با کنترلر تعریف شده است؛ نام route moderators نیز تکرار می‌شود. ترتیب نهایی routeها باید با route:list در محیط مجاز تأیید شود.
2. routeهای /t/AT{id} و /t/at{id} رفتار یکسان ندارند: اولی redirect به URL مسابقه و دومی رندر مستقیم جزئیات از شناسه/نامک است.
3. route fallback /{slug} برای صفحات CMS در انتهای تعریف مسیرهای عمومی قرار دارد.
4. routeهای ورود و OTP در مرحله 03 مستند شده‌اند و در این فهرست برای کامل بودن پیوند مسیر ذکر شده‌اند.
5. این فهرست استخراج از routes/web.php است؛ route:list اجرا نشده و alias، route cache یا تفاوت محیط تولید بررسی نشده است.
