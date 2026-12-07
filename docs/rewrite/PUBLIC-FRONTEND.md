# تحلیل رابط عمومی آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-PUB-004 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مرحله: 04 — رابط عمومی  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
شاخه مستندات: docs/rewrite-analysis  
روش: تحلیل ایستای routeها، کنترلرها، قالب‌های Blade، اسکریپت‌ها و پیکربندی ساخت. هیچ کد اجرایی یا داده‌ای تغییر نکرده است.

## ۱. خلاصه اجرایی

رابط عمومی آتوریت در نسخه مرجع، عمدتاً یک وب‌سایت Laravel با رندر سمت سرور (Blade) است که با JavaScript/jQuery، درخواست‌های AJAX، اسلایدرها و اجزای تعاملی تکمیل شده است. این رابط یک SPA مستقل نیست؛ در عین حال وجود وابستگی React در package.json به‌تنهایی اثبات نمی‌کند که React در صفحات عمومی استفاده می‌شود.

ویژگی‌های قابل مشاهده در کد:
- زبان فارسی و جهت راست‌به‌چپ؛
- قالب مشترک برای هدر، فوتر، متادیتا، بارگذاری اسکریپت‌ها و اعلان پیام‌ها؛
- هدر و منوهای متفاوت برای مهمان و کاربر واردشده؛
- چیدمان واکنش‌گرا با منوی موبایل، نوار اقدام شناور و اسلایدر؛
- حالت تیره/روشن؛
- صفحات کشف مسابقه و بازی، رتبه‌بندی بازیکنان و برگزارکنندگان، پروفایل عمومی، وبلاگ، FAQ، قوانین و صفحات محتوایی؛
- تعامل‌های ورود، دنبال‌کردن، پسندیدن، امتیازدهی، ثبت‌نام مسابقه و نظرگذاری که بخشی از آن‌ها به ورود کاربر وابسته‌اند.

**محدودیت:** این گزارش از روی کد است؛ ظاهر واقعی در مرورگر، رفتار موبایل، وضعیت داده‌های تولید، ترتیب نهایی routeها، SEO عملیاتی و مسیرهای واقعی کاربران در محیط زنده بررسی نشده‌اند.

## ۲. معماری رندر و دارایی‌های فرانت‌اند

### ۲.۱ قالب مشترک
قالب اصلی صفحات عمومی:
- resources/views/frontend/layouts/master.blade.php
- resources/views/frontend/layouts/helmet.blade.php
- resources/views/frontend/layouts/header2.blade.php
- resources/views/frontend/layouts/footer.blade.php
- resources/views/frontend/global-scripts.blade.php

master سند HTML را با lang=fa و dir=rtl می‌سازد، helmet و header2 را بارگذاری می‌کند، محتوای هر صفحه را در yield قرار می‌دهد و footer، نشانگر بارگذاری، TinyMCE، app.js، اسکریپت‌های سراسری و بخش script صفحه را اضافه می‌کند.

header2 هدر فعال در master است. فایل frontend/layouts/header.blade.php نیز در مخزن موجود است، اما master آن را include نمی‌کند؛ بنابراین آن فایل را باید قالب قدیمی/جایگزین احتمالی دانست، نه هدر قطعی صفحات فعلی.

صفحه iframe مسابقه از قالب HTML مستقل استفاده می‌کند و header/footer عمومی را ندارد؛ helmet و global-scripts را همچنان وارد می‌کند.

### ۲.۲ ساخت و ابزارهای رابط
شواهد package.json و webpack.mix.js:
- Laravel Mix 6 و Webpack برای ساخت؛
- Sass از resources/sass/styles.scss به public/assets/css/style.css؛
- ساخت header.js و app.js؛
- منابع JavaScript شامل jQuery، Swiper، Popper، Tippy، AOS، Selectize، SweetAlert2، Persian Date/Datepicker، noUiSlider، Plyr، GLightbox، Dropzone، QR Code و اسکریپت‌های اختصاصی؛
- source map و نسخه‌گذاری دارایی‌ها در Mix فعال است.
- اسکریپت‌های npm از mix استفاده می‌کنند؛ در درخت فایل مرجع vite.config.js مشاهده نشد.

در قالب‌های بررسی‌شده، Blade مسئول HTML و داده اولیه است و jQuery/AJAX برای فیلتر، صفحه‌بندی و تعامل استفاده می‌شود. وجود React و react-router-dom در dependencyها ثبت می‌شود، اما در صفحات عمومی بررسی‌شده مسیر رندر React یا SPA routing شناسایی نشد.

### ۲.۳ هدر، منو و فوتر
**مهمان**
- لوگو و صفحه اصلی؛
- جست‌وجو در نسخه دسکتاپ و موبایل؛
- ورود/ثبت‌نام؛
- اقدام ایجاد تورنمنت که به ورود هدایت می‌شود؛
- منوی موبایل و نوار شناور پایین برای ایجاد تورنمنت/پیوستن به مسابقات.

**کاربر واردشده**
- ایجاد تورنمنت؛
- منوی پروفایل با پیشخوان، پروفایل، کیف پول/سوابق مالی، برنامه مسابقات، پشتیبانی و تنظیمات؛
- اعلان‌ها و نشان تعداد خوانده‌نشده؛
- منوی موبایل با لینک‌های حساب، اعلان، تنظیمات، مسابقات و شبکه اجتماعی؛
- نوار اقدام پایین نسخه موبایل.

**پیوندهای عمومی منوی موبایل**
راهنمای مسابقات، مجریان، بلاگ، حریم خصوصی، تعرفه‌ها، درباره ما و تماس با ما. فوتر نیز بخشی از لینک‌ها را از app.nav-menu و تنظیمات پیکربندی می‌گیرد.

### ۲.۴ حالت نمایش
- کلاس light-mode از مقدار localStorage با کلید site_theme در master خوانده می‌شود.
- header2 کنترل تغییر تم دسکتاپ و موبایل را ارائه می‌کند.
- تصاویر دارای نسخه روشن/تیره در برخی اجزای هدر و رابط استفاده می‌شوند.
- جزئیات دقیق رفتار گزینه «خودکار» و همگام‌سازی تم در همه صفحات در مرورگر آزموده نشده است.

## ۳. کاتالوگ صفحات عمومی

فهرست مسیرها و کنترلر/قالب در [PUBLIC-PAGES.md](PUBLIC-PAGES.md) ثبت شده است. خلاصه دامنه:

| دامنه | مسیر اصلی | کنترلر/قالب | هدف |
|---|---|---|---|
| خانه | / | Frontend/HomeController و frontend.home | معرفی و نقطه شروع کشف |
| مسابقات | /tournaments | Frontend/CompetitionController و frontend.competitions | فهرست و فیلتر مسابقات |
| جزئیات مسابقه | /t/{slug} | CompetitionController و frontend.single-tournament | اطلاعات، ثبت‌نام و نتایج |
| iframe مسابقه | /t/AT{id}/iframe | CompetitionController و frontend.iframe-tournament | نمایش توکار مسابقه |
| بازی | /g/{slug} | GameController و frontend.single-game | معرفی بازی و محتوای مرتبط |
| بازیکنان بازی | /g/{slug}/players | GameController و frontend.single-game-players | فهرست بازیکنان بازی |
| رتبه‌بندی | /rankings | RankingController و frontend.leaderboard.index | رتبه کلی/بازی |
| مجریان | /moderators | ModeratorController و frontend.moderators | معرفی برگزارکنندگان |
| پروفایل عمومی | /u/{username} | ProfileController و frontend.profile | معرفی و دیوار کاربر |
| جست‌وجو | /search و /search/{slug} | SearchController و frontend.search | جست‌وجوی چنددسته‌ای |
| برچسب | /tag/{slug} | TagController و frontend.blog-tags | محتوای مرتبط با هشتگ |
| وبلاگ | /blog | BlogController و frontend.blog | صفحه اصلی محتوای تحریریه |
| آرشیو وبلاگ | queryهای /blog | BlogController و frontend.blog-archive | فیلتر و صفحه‌بندی |
| مقاله | /blog/{slug} | BlogController و frontend.single-blog | مطالعه، دیدگاه و امتیاز |
| FAQ | /faq و /faq/{slug} | FAQController و frontend.faq-list/faq | راهنمای کاربران |
| قوانین | /rules و /rules/{slug} | RuleController و frontend.rules/rule | قوانین خدمات |
| صفحات ثابت | /about-us، /contact-us، /tariffs | PageController | معرفی، تماس و تعرفه |
| صفحات CMS | /{slug} | PageController و frontend.page یا خروجی سفارشی | صفحات منتشرشده |
| لینک کوتاه | /r/{code} | ShortLinkController | هدایت به مقصد ذخیره‌شده |

### مرز صفحات عمومی با پنل‌ها
- /u/{username} پروفایل عمومی است.
- /@{username} با middleware auth به نمای جدید پروفایل در داشبورد می‌رود؛ در دامنه عمومی این مرحله محسوب نمی‌شود.
- /profile-wizard، /onboarding، /dashboard، /chats و بخش‌های مدیریتی در مراحل هویت، پنل کاربر و پنل مدیریت بررسی می‌شوند.
- ورود، ثبت‌نام، OTP و ورود اجتماعی در AUTH-FLOWS.md مرحله 03 بررسی شده‌اند؛ در این سند فقط نقاط اتصال آن‌ها به رابط عمومی ثبت می‌شود.

## ۴. صفحه خانه

HomeController داده‌های صفحه را از Options، FrozenAssets، Competition، Game، BlogPost، Console و User می‌سازد.

اجزای اصلی قالب frontend.home:
1. اسلایدر مسابقات؛
2. بازی‌های پرطرفدار، در صورت تعریف در تنظیمات قالب؛
3. برترین بازیکنان بر اساس بازی‌های انتخاب‌شده در تنظیمات؛
4. برترین برگزارکنندگان؛
5. بخش معرفی مزیت‌های آتوریت؛
6. بخش نمایشی جامعه گیمرها؛
7. آخرین مطالب وبلاگ؛
8. دعوت به اقدام.

رفتار داده‌ای:
- حداکثر 12 کنسول دارای icon به قالب فرستاده می‌شود.
- اسلایدر مسابقات فقط موارد visible و is_public را می‌گیرد و مسابقات لغوشده را کنار می‌گذارد؛ ابتدا موارد show_in_slider و در نبود آن‌ها جدیدترین موارد، تا 7 مورد.
- بخش برترین بازیکنان به بازی‌های تنظیم‌شده وابسته است؛ برای هر بازی 10 بازیکن و سکوی سه نفر اول نمایش داده می‌شود.
- برترین برگزارکنندگان از کاربران با تعداد مسابقات بیشتر ساخته می‌شود و حداکثر 8 مورد نمایش می‌دهد.
- وبلاگ صفحه خانه حداکثر 7 مطلب منتشرشده دریافت می‌کند.

نکته نمایشی: بخش community hero دارای کارت‌های نمونه ثابت و waveform تزئینی در قالب است؛ نباید آن را بدون بررسی منبع داده، فید زنده کاربران تلقی کرد.

## ۵. فهرست مسابقات و جزئیات

### ۵.۱ فهرست مسابقات
CompetitionController::index فقط مسابقات visible و is_public را در فهرست قرار می‌دهد. تعداد پایه هر صفحه 16 است. فیلترها:
- عبارت جست‌وجو در عنوان، نامک و متن؛
- بازی؛
- نوع مسابقه؛
- دسته/ژانر بازی؛
- بازه هزینه ورودی؛
- وضعیت؛
- کنسول/پلتفرم.

فیلتر و صفحه‌بندی با POST به competitions.ajax انجام می‌شود و پاسخ، HTML کارت‌ها و صفحه‌بندی را برمی‌گرداند. قالب دارای فیلتر وضعیت برای عضوگیری، زنگ تفریح، در حال برگزاری و تمام‌شده است؛ همچنین کنترل بازه قیمت و فیلترهای Selectize دارد.

### ۵.۲ صفحه جزئیات مسابقه
CompetitionController::single داده‌های زیر را آماده می‌کند:
- مسابقه، سازنده، بازی، کنسول‌ها و دسته‌ها؛
- شرکت‌کنندگان، مسابقات/بازی‌ها و رتبه‌بندی؛
- تب‌های براکت، نتایج و رتبه؛
- قوانین، اطلاعیه‌ها، گالری، گزارش تغییرات و اطلاعات پشتیبانی؛
- مسابقات پیشنهادی، امتیازها و تعداد دنبال‌کنندگان؛
- برای کاربر واردشده، مانده کیف پول و هدیه، نیاز به تکمیل نام نمایشی و شناسه بازی.

قالب single-tournament شامل وضعیت و اطلاعات مسابقه، جایزه، ظرفیت، برگزارکننده، شرکت‌کنندگان، تب‌ها، اشتراک‌گذاری، گزارش و modal ثبت‌نام است. ثبت‌نام کاربر واردشده می‌تواند شامل کنترل شناسه پلتفرم، کد تخفیف، کیف پول، تعداد جایگاه و جمع هزینه باشد. مهمان برای ادامه به ورود با redirect صفحه هدایت می‌شود. مسابقه غیررسمی و پایان مهلت ثبت‌نام حالت‌های جدا دارند.

مسیر iframe همان داده مسابقه را در قالب سبک‌تر و بدون هدر/فوتر اصلی نمایش می‌دهد.

### ۵.۳ وضعیت انتشار و عمومی بودن
در فهرست، scope visible (publish=1 و approval_status=APPROVED) و is_public=1 اعمال می‌شود. اما CompetitionService::getCompetition برای صفحه جزئیات و iframe، publish و approval را کنترل می‌کند و شرط is_public را در همان متد ندارد. اینکه is_public=0 به معنی «خصوصی با دسترسی محدود» یا صرفاً «غیرقابل کشف در فهرست» است، در کد بررسی‌شده روشن نیست. این اختلاف به‌عنوان پرسش محصول/دسترسی ثبت شده و در این مرحله نتیجه قطعی درباره دسترسی مورد انتظار صادر نمی‌شود.

## ۶. بازی، رتبه‌بندی و برگزارکنندگان

### صفحه بازی
GameController فقط بازی منتشرشده را بر اساس slug پیدا می‌کند. صفحه بازی حداکثر 4 مسابقه visible و عمومی، 4 بازیکن و 3 مطلب مرتبط را به قالب می‌دهد. صفحه بازیکنان بازی 15 نفر در هر صفحه دارد و در صورت خالی بودن فهرست، 404 می‌دهد. رابطه بازیکنان بازی بر اساس وجود meta با کلید Game_Rank_{game_id} و مقدار رتبه مثبت ساخته می‌شود.

### رتبه‌بندی بازیکنان
- صفحه‌بندی 20 نفره؛
- جست‌وجوی نام کاربری/نام نمایشی؛
- فیلتر بازی، استان، شهر و جنسیت؛
- رتبه کلی از users.rank و رتبه بازی از meta مربوط به بازی؛
- در صفحه اول و بدون عبارت جست‌وجو، سه نفر اول به‌صورت podium جدا می‌شوند.
- فیلتر و صفحه‌بندی AJAX از rankings.ajax استفاده می‌کند.

### فهرست مجریان مسابقات
- کاربران دارای حداقل یک رابطه مسابقه در فهرست قرار می‌گیرند.
- مرتب‌سازی بر اساس میانگین امتیاز مسابقات، تعداد رأی، تعداد مسابقات و شناسه؛
- فیلتر نام، بازی، کشور، استان، شهر و جنسیت؛
- صفحه‌بندی 20 موردی و اسلایدر مسابقات پیشنهادی.
- در صفحه اولیه و مسیر AJAX، شرط نوع حساب یکسان نیست؛ جزئیات در بخش یافته‌ها آمده است.

## ۷. پروفایل عمومی کاربر

صفحه /u/{username} اطلاعات زیر را نمایش می‌دهد:
- نام نمایشی، نام کاربری، آواتار، بنر، وضعیت، آنلاین بودن؛
- تعداد دنبال‌کنندگان و دنبال‌شوندگان، آخرین بازدید و تاریخ عضویت؛
- شبکه‌های اجتماعی، بازی‌های کاربر و مدال‌ها؛
- مسابقات شرکت‌کرده و مسابقات ساخته‌شده؛
- دیوار و پست‌های کاربر.

تب‌های قالب شامل مرور کلی، مسابقات شرکت‌کرده، بیوگرافی، مسابقات ساخته‌شده و دیوار است. مالک حساب می‌تواند آواتار/بنر را بارگذاری و پست منتشر کند. بازدیدکننده واردشده می‌تواند دنبال‌کردن، بلاک، گزارش یا ارسال پیام را انجام دهد؛ برخی عملیات به تأیید شماره موبایل وابسته‌اند.

منطق حریم خصوصی در ProfileController:
- مهمان برای بخش‌های خصوصی، private در نظر گرفته می‌شود؛
- مالک حساب و مدیرکل از محدودیت private profile مستثنا هستند؛
- اگر پروفایل خصوصی باشد، دنبال‌کننده نبودن باعث پنهان شدن بخش‌های مشخصی از پروفایل می‌شود؛
- کاربری که توسط صاحب پروفایل بلاک شده باشد، با محدودیت نمایش/بازگشت مواجه می‌شود؛
- پست‌های عمومی دیگران فقط با publish=1 خوانده می‌شوند؛ مالک می‌تواند پست‌های منتشرنشده خودش را نیز ببیند.

این منطق در قالب به بخش‌های مختلف اعمال شده و معادل «کل صفحه کاملاً مخفی است» نیست.

## ۸. جست‌وجو

ورودی جست‌وجوی هدر به /search?s= می‌رود و در صورت وجود عبارت، به /search/{slug} هدایت می‌شود. صفحه نتایج سه دسته اصلی دارد:
- کاربران؛
- مسابقات؛
- مطالب وبلاگ.

در هر دسته حداکثر 4 نتیجه اولیه نمایش داده می‌شود و تب‌های سمت کاربر برای همه/مسابقات/کاربران/اخبار و مقالات وجود دارند. لینک «مشاهده بیشتر» به فهرست مسابقات، رتبه‌بندی یا وبلاگ با همان عبارت هدایت می‌شود.

عبارت جست‌وجو در کنترلر:
- کاربر: username، fname، lname و displayName؛
- مسابقه: title، content و slug با visible و is_public؛
- وبلاگ: title، content و user_tags.

در SearchController متد ajaxSearch برای بازگرداندن فهرست بازیکنان با فیلتر بازی/موقعیت/جنسیت وجود دارد؛ اما در routes/web.php و routes/api.php بررسی‌شده route مستقیمی به این متد متصل نیست. صفحه search بررسی‌شده نتایج اولیه را از رندر سرور می‌گیرد و تعامل دنبال‌کردن را با AJAX انجام می‌دهد.

## ۹. وبلاگ و محتوا

### صفحه اصلی وبلاگ
BlogController::index دسته‌ها، اسلایدرها، مطالب جدید، منتخب، محبوب، ویدئوها و مسابقات پیشنهادی را آماده می‌کند. فیلترهای آرشیو از عبارت جست‌وجو، دسته، بازی، مرتب‌سازی و صفحه استفاده می‌کنند. قالب blog بخش‌های featured، carousel، دسته‌های منتخب، ویدئو، پیشنهادها و شبکه آخرین مطالب را دارد.

### صفحه مقاله
BlogController::single فقط مطلب publish=1 را می‌خواند و بازدید را ثبت می‌کند. قالب مقاله شامل:
- محتوای مقاله، دسته‌ها، تگ‌ها و کاربران اشاره‌شده؛
- نویسنده، زمان مطالعه، تاریخ به‌روزرسانی، تعداد بازدید و دیدگاه؛
- ذخیره در علاقه‌مندی، امتیازدهی 1 تا 5 و اشتراک‌گذاری؛
- پنل دیدگاه‌ها با پاسخ تو در تو، واکنش، گزارش، حذف و بارگذاری بیشتر؛
- مطالب مرتبط و جایگاه تبلیغات.

ثبت دیدگاه جدید در route وبلاگ با auth محافظت شده است. برای مهمان، لینک ورود با redirect به بخش دیدگاه نمایش داده می‌شود. نمایش/ثبت دیدگاه نیز به تنظیم commentsActivate و active_comments وابسته است.

### دسته و برچسب
دسته‌بندی و صفحه ویدئو فقط مطالب منتشرشده را در queryهای بررسی‌شده انتخاب می‌کنند. TagController نیز پست‌های publish=1 مربوط به برچسب را نمایش می‌دهد.

## ۱۰. FAQ، قوانین و صفحات محتوایی

### FAQ
- فهرست، دسته، جست‌وجو، صفحه جزئیات و رأی مفید بودن؛
- AJAX برای صفحه‌بندی و جست‌وجو؛
- ثبت سؤال کاربر با وضعیت اولیه 1؛ محتوای منتشرشده با status=2 نمایش داده می‌شود؛
- صفحه «سؤالات من» و ثبت سؤال در کنترلر، کاربر واردشده را مطالبه می‌کنند؛ مهمان به login هدایت می‌شود.

### قوانین
- فهرست قوانین با status=1، جست‌وجو، آکاردئون و بارگذاری بیشتر؛
- صفحه جزئیات هر قانون؛
- جست‌وجو/صفحه‌بندی AJAX در rules.ajax.

### صفحات ثابت و CMS
- about-us و contact-us به قالب‌های ثابت می‌روند؛ صفحه تماس در قالب بررسی‌شده اطلاعات تماس و لینک FAQ دارد و فرم ارسال پیام در آن مشاهده نشد.
- tariffs به قالب ثابت می‌رود؛ کنترلر داده طرح‌ها/قیمت‌ها را به view ارسال نمی‌کند و متن صفحه در قالب تعریف شده است.
- /{slug} از Page منتشرشده می‌خواند؛ محتوا می‌تواند JSON بخش‌بندی‌شده یا متن باشد. اگر is_custom باشد، short codeها پردازش و پاسخ مستقیم برگردانده می‌شود؛ در غیر این صورت frontend.page نمایش داده می‌شود.
- /r/{code} به ShortLinkController واگذار شده است؛ مقصد و سیاست انقضا در این مرحله ردیابی نشده است.

## ۱۱. تعامل‌های مشترک و اتصال به API
global-scripts در قالب master عملیات عمومی زیر را به routeهای وب/AJAX متصل می‌کند:
- امتیازدهی و رأی؛
- ذخیره محتوا؛
- گزارش دیدگاه؛
- پسندیدن/نپسندیدن؛
- دنبال‌کردن/لغو دنبال‌کردن؛
- امتیازدهی مسابقه برای کاربر واردشده؛
- پیشنهاد زمان/نتیجه بازی در صورت نشست معتبر.

تعامل‌های اختصاصی هر صفحه:
- مسابقات: competitions.ajax؛
- رتبه‌بندی: rankings.ajax؛
- مجریان: moderators.ajax و api.cities؛
- FAQ: faq.ajax؛
- قوانین: rules.ajax؛
- دیدگاه وبلاگ: blog.single.comments و blog.single.comments.new؛
- پروفایل: users.profile.action و routeهای follow/block/chat؛
- جزئیات مسابقه: competitions.single.action و platform-id-check.

این گزارش مسیرهای رابط را شناسایی می‌کند؛ قرارداد کامل API و احراز هر عملیات در مرحله 09 و پنل کاربر در مرحله 05 تکمیل می‌شود.

## ۱۲. یافته‌ها و اختلاف‌های مشاهده‌شده

موارد زیر یافته‌های کد هستند، نه حکم قطعی درباره وضعیت تولید یا تصمیم محصول. جزئیات پیگیری در OPEN-QUESTIONS.md ثبت شده است.

| شناسه | مشاهده | اثر احتمالی/پرسش | وضعیت |
|---|---|---|---|
| PUB-001 | فهرست مسابقات visible و is_public را مطالبه می‌کند؛ getCompetition برای صفحه جزئیات و iframe شرط is_public ندارد | اگر is_public=0 به معنی خصوصی باشد، لینک مستقیم ممکن است جزئیات را نشان دهد؛ معنای محصول باید تأیید شود | نیازمند تصمیم/آزمون |
| PUB-002 | SearchController برای BlogPost در جست‌وجوی اولیه شرط publish ندارد؛ مدل BlogPost نیز global scope انتشار ندارد | اگر رکورد پیش‌نویس وجود داشته باشد، امکان نمایش آن در نتایج جست‌وجوی عمومی وجود دارد | تأیید در query؛ اثر وابسته به داده |
| PUB-003 | جست‌وجوی اولیه کاربران در SearchController شرط type<>0 ندارد | ممکن است حساب‌های مسدود/غیرفعال در نتایج اولیه دیده شوند؛ تعریف نمایش کاربران باید روشن شود | تأیید در query |
| PUB-004 | ModeratorController::index کاربران دارای مسابقه را بدون شرط type<>0 می‌گیرد؛ ajaxSearch همین شرط را دارد | تفاوت نتیجه رندر اولیه با نتیجه پس از فیلتر/صفحه‌بندی | تأیید در query |
| PUB-005 | BlogController::index اسلایدرهای active_slider را بدون شرط publish می‌خواند؛ queryهای اصلی خبرها شرط publish دارند | رکورد فعال در اسلایدر ممکن است پیش‌نویس باشد؛ داده واقعی باید بررسی شود | تأیید در query |
| PUB-006 | GET /moderators با Route::view و سپس در گروه /moderators با کنترلر تعریف شده؛ route name نیز تکرار می‌شود | مسیر و نام تکراری؛ برنده نهایی بدون route:list/runtime تأیید نشده است | تأیید در تعریف |
| PUB-007 | helmet عنوان و description پایه و OG عمومی را از config می‌گیرد؛ og:title و og:url برای کل سایت عمومی‌اند | متادیتای اشتراک‌گذاری صفحات ممکن است اختصاصی هر صفحه نباشد؛ canonical در بخش بررسی‌شده دیده نشد | نیازمند بررسی SEO |
| PUB-008 | SearchController::ajaxSearch وجود دارد ولی در routes/web.php و routes/api.php بررسی‌شده route متصل به آن یافت نشد | احتمال متد بلااستفاده یا مسیر اتصال از بیرون دامنه بررسی | نامشخص |
| PUB-009 | tariffs به view بدون داده پویا می‌رود؛ تماس نیز فرم ارسال پیام در قالب بررسی‌شده ندارد | باید مشخص شود متن تعرفه منبع حقیقت فعلی است و آیا فرم تماس نیازمندی محصول است | نیازمند تأیید محصول |
| PUB-010 | frontend/layouts/header.blade.php و frontend/rankings.blade.php در مخزن وجود دارند، اما master از header2 استفاده می‌کند و RankingController قالب leaderboard.index را برمی‌گرداند | نامزدهای قالب قدیمی/غیرفعال؛ بدون بررسی سایر فراخوانی‌ها حذف‌شده فرض نشوند | مشاهده ساختاری |

## ۱۳. موارد خارج از دامنه این مرحله
- ثبت‌نام، ورود، OTP و Socialite: AUTH-FLOWS.md در مرحله 03؛
- نقش‌ها و دسترسی endpointها: ACCESS-MATRIX.md در مرحله 03؛
- صفحات و عملیات داشبورد کاربر: مرحله 05؛
- مدیریت سایت: مرحله 06؛
- منطق ثبت‌نام، پرداخت، نتیجه، رتبه و گردش‌های انتها به انتها: مرحله 07/08؛
- قرارداد کامل API، اعلان، فایل، سرویس و صف: مرحله 09؛
- آزمون مرورگر/داده تولید/route:list و تأیید محتوا: انجام نشده.

## ۱۴. منابع اصلی
- [routes/web.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php)
- [HomeController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/HomeController.php)
- [CompetitionController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/CompetitionController.php)
- [GameController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/GameController.php)
- [ProfileController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/ProfileController.php)
- [SearchController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/SearchController.php)
- [RankingController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/RankingController.php)
- [ModeratorController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/ModeratorController.php)
- [BlogController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/BlogController.php)
- [FAQController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/FAQController.php)
- [RuleController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/RuleController.php)
- [TagController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/TagController.php)
- [PageController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Frontend/PageController.php)
- [master layout](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/resources/views/frontend/layouts/master.blade.php)
- [header2](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/resources/views/frontend/layouts/header2.blade.php)
- [helmet](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/resources/views/frontend/layouts/helmet.blade.php)
- [global scripts](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/resources/views/frontend/global-scripts.blade.php)
- [package.json](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/package.json)
- [webpack.mix.js](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/webpack.mix.js)
