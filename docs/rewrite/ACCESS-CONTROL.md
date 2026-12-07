# مدل دسترسی و هویت آتوریت (AS-IS)

شناسه: AT-RW-ACCESS-003 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مرحله: 03 — تحلیل کاربران، نقش‌ها و دسترسی‌ها  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
دامنه: تحلیل ایستای کد و پیکربندی؛ نه آزمون نفوذ، نه مشاهده داده تولید و نه تأیید رفتار runtime.

## ۱. نتیجه معماری

در آتوریت «نوع حساب»، «نقش سراسری»، «مدیر مسابقه»، «اشتراک پرو» و «وضعیت احراز هویت» پنج مفهوم جدا هستند. هیچ‌یک نباید به‌جای دیگری در طراحی جدید استفاده شود.

| مفهوم | محل/مبنای فعلی | کاربرد |
|---|---|---|
| نوع حساب | users.type و UserTypes | تعیین مدیرکل، مدیر، کاربر و حساب مسدود |
| نقش سراسری | Spatie roles و model_has_roles | گروه‌بندی کاربران مدیریتی |
| مجوز سراسری | permissions و role_has_permissions | اجازه دسترسی به نام مسیر مدیریتی |
| فراداده مسیر | privileges | برچسب، مسیر، متد، منو و پیوند به Permission |
| مدیر مسابقه | competition_admins.permissions/status | دسترسی محدود به یک مسابقه مشخص |
| پرو | users.is_VIP و منطق پایان اشتراک | قابلیت تجاری؛ نقش امنیتی نیست |
| احراز هویت | identity، cards و meta.identified | تأیید مدارک/بانکی و مجاز شدن بعضی فعالیت‌ها |
| محدودیت کاربر | users.type و user_restrictions | مسدودی کلی و محدودیت‌های جزئی |

مبنای نوع حساب: [UserTypes.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Enums/UserTypes.php) و [User.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php). مدل User از HasRoles استفاده می‌کند. مدل‌های نقش/مجوز از Spatie استفاده می‌کنند؛ مدیر مسابقه یک سیستم جدا و دامنه‌دار است.

## ۲. انواع حساب

| مقدار users.type | enum | معنای فعلی | دسترسی پایه |
|---:|---|---|---|
| 0 | BANED | مسدودشده | در درخواست‌های web توسط CheckBanned از نشست خارج می‌شود |
| 1 | GOD | مدیرکل | ورود به پنل مدیریت و عبور از کنترل مجوز مسیر |
| 2 | USER | کاربر | پنل شخصی و عملیات مجاز کاربر |
| 3 | ADMIN | مدیر | ورود به پنل مدیریت، سپس بررسی مجوز مسیر توسط Spatie |

- AdminMiddleware فقط نوع 1 و 3 را برای گروه مسیرهای admin می‌پذیرد.
- User::isAdmin() نیز هر دو نوع 1 و 3 را مدیر محسوب می‌کند؛ بنابراین بعضی منطق‌های دامنه، از جمله مدیریت مسابقه، به هر دو دسترسی سراسری می‌دهند.
- Privileges برای نوع GOD تمام مجوزهای مسیر را عبور می‌دهد؛ برای ADMIN نام مسیر جاری را با hasPermissionTo بررسی می‌کند.
- redirect پیش‌فرض ورود برای type=1 به admin.home و برای سایر انواع به dashboard است؛ type=3 از این جهت مانند کاربر عادی به dashboard هدایت می‌شود.
- نوع حساب، نقش Spatie و مجوزهای آن مستقل ذخیره می‌شوند. type=3 به‌تنهایی نقش Spatie ایجاد نمی‌کند.

شواهد: [AdminMiddleware.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Middleware/AdminMiddleware.php)، [Privileges.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Middleware/Privileges.php)، [User.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php).

## ۳. زنجیره اجرای میان‌افزارها

### ۳.۱ وب و پنل کاربران
گروه web شامل این اجزاست:
1. رمزنگاری کوکی و نشست؛
2. CSRF و SubstituteBindings؛
3. CheckBanned؛
4. UserActivity.

گروه dashboard با میان‌افزارهای web، auth و Privileges بارگذاری می‌شود. کاربر عادی پس از احراز نشست از Privileges عبور می‌کند؛ این میان‌افزار برای نوع 1 و 3 مجوز مسیر را بررسی می‌کند.

### ۳.۲ پنل مدیریت
RouteServiceProvider گروه admin را با web، admin، auth و Privileges بارگذاری می‌کند:
1. auth باید کاربر را احراز کند؛
2. AdminMiddleware نوع 1 یا 3 را مطالبه می‌کند؛
3. Privileges برای مدیر نوع 3 مجوز route name را بررسی می‌کند؛
4. GOD و admin.home از بررسی معمول مجوز مستثنا هستند.

نکته امنیتی: در Privileges استثنای PermissionDoesNotExist ثبت می‌شود، اما پس از catch درخواست به next می‌رسد. این سیاست در بخش ۸ با شواهد کامل تشریح شده است.

### ۳.۳ API
گروه api در Kernel فقط SubstituteBindings دارد؛ throttle:api کامنت شده است. CheckBanned عضو گروه API نیست. احراز JWT در گروه jwt.verify و یک مسیر جداگانه auth:sanctum انجام می‌شود. جزئیات و ناهماهنگی‌ها در AUTH-FLOWS و SECURITY-FINDINGS آمده‌اند.

شواهد: [Kernel.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Kernel.php)، [RouteServiceProvider.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Providers/RouteServiceProvider.php)، [JwtMiddleware.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Middleware/JwtMiddleware.php).

## ۴. نقش‌ها و مجوزهای سراسری

### ۴.۱ ساختار
- User از Spatie HasRoles استفاده می‌کند.
- جدول‌های roles، permissions، model_has_roles، model_has_permissions و role_has_permissions در migration اختصاصی ایجاد می‌شوند.
- نام Permission برابر نام route است؛ برای مثال admin.users.all.
- مدل Permission سفارشی App\Models\ACL\Permission از Spatie Permission ارث‌بری می‌کند و رابطه privilege دارد.
- مدل Privilege جدول privileges را نگاشت می‌کند و اطلاعات نمایشی مسیر را نگه می‌دارد.
- ACLService نقش‌ها را می‌خواند، مجوزها را به نقش متصل می‌کند و کاربران را به نقش‌ها تخصیص می‌دهد.
- AuthServiceProvider هیچ Policy اختصاصی ثبت نکرده است؛ در نتیجه در این نسخه، کنترل‌های اصلی در Middleware، Spatie و منطق Controller/Model قرار دارند.

### ۴.۲ همگام‌سازی مسیرها
SyncRoutesToTable فقط routeهایی را وارد فهرست مجوزها می‌کند که در defaults دارای roleLabel باشند. برای آن‌ها Permission با نام route و یک Privilege با برچسب/متد/URI ایجاد یا به‌روزرسانی می‌کند.

استخراج ایستای اعلان‌های Route در نسخه مرجع:
- routes/admin.php: از 102 اعلان مستقیم، 76 مورد roleLabel دارند و 26 مورد ندارند.
- routes/dashboard.php: از 82 اعلان مستقیم، 5 مورد roleLabel دارند و 77 مورد ندارند.

این اعداد شمارش اعلان‌های مستقیم Route در دو فایل‌اند؛ نه تعداد کل مسیرهای resolve‌شده در runtime. چون Privileges روی تمام مسیرهای admin و dashboard اجرا می‌شود، نبود Permission برای یک مسیر مستقیماً اهمیت امنیتی دارد.

مسیرهای حساس فاقد roleLabel در نسخه مرجع:
- admin.users.update
- admin.groups.permissions.store
- admin.groups.adduser.store
- admin.optimize و admin.icons
- چند مسیر ایجاد/ویرایش بازی، محتوا، برچسب و تیکت.

شواهد: [SyncRoutesToTable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Console/Commands/SyncRoutesToTable.php)، [routes/admin.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php)، [routes/dashboard.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php).

### ۴.۳ تخصیص نقش
- RoleController نقش‌ها و Permissionها را از ACLService می‌گیرد.
- syncPermissionsToRole مجوزهای ارسالی را به نقش متصل می‌کند.
- syncUserToRole کاربران انتخاب‌شده را به نقش متصل می‌کند.
- مسیر افزودن با new_username در صورت type=USER، نوع حساب را به ADMIN تغییر می‌دهد.
- ACLService هنگام حذف نقش، اگر مدیر نوع 3 هیچ نقشی نداشته باشد، نوع او را به USER برمی‌گرداند.
- مسیرهای POST مربوط به syncPermissionsToRole و syncUserToRole در نسخه مرجع roleLabel ندارند؛ این مسئله همراه رفتار fail-open در SECURITY-FINDINGS آمده است.
- در DatabaseSeeder فراخوانی seeder اختصاصی نقش/مجوز مشاهده نشد؛ ایجاد اولیه مجوزهای route به اجرای همگام‌سازی/مدیریت داده وابسته است.

## ۵. مدیر مسابقه — دسترسی دامنه‌ای

مدیر مسابقه یک کاربر عادی یا مدیر سراسری نیست که type حسابش تغییر کند؛ یک رکورد مجزا در competition_admins دارد.

### وضعیت دعوت
| status | مقدار | معنی |
|---|---:|---|
| لغو | 0 | دعوت لغو شده |
| در انتظار | 1 | دعوت ارسال شده و هنوز پاسخ نداده |
| رد | 2 | دعوت رد شده |
| پذیرفته | 3 | مدیر فعال مسابقه |

فقط رکورد پذیرفته‌شده در scope active و adminRecord برای دسترسی مدیریتی مسابقه استفاده می‌شود. دعوت در انتظار دسترسی مدیریتی نمی‌دهد.

### مجوزهای قابل تخصیص
| مقدار | عملیات |
|---|---|
| full | دسترسی کامل |
| set_time | تعیین زمان مسابقات |
| set_result | ثبت/مدیریت نتایج |
| description | توضیحات |
| start_end | شروع و پایان |
| draw | قرعه‌کشی و گروه‌بندی |
| postpone | تعویق |
| cancel | لغو |
| gallery | گالری |
| ban | محرومیت |
| invite | دعوت بازیکن |
| entry_prizes | ورودی و جوایز |
| complaints | اعتراضات |

- full به‌تنهایی ذخیره می‌شود و همه مجوزهای جزئی را پوشش می‌دهد.
- برای هر مسابقه حداکثر 3 دعوت در حال انتظار یا پذیرفته‌شده مجاز است.
- دعوت مدیر مسابقه قابلیت Pro برگزارکننده است؛ canUseAdminFeature مالک را بررسی می‌کند.
- فقط مالک، مدیر سراسری یا مدیر پذیرفته‌شده با مجوز متناظر می‌تواند عملیات را انجام دهد.
- ACTION_PERMISSIONS در Dashboard CompetitionController برای هر action مجوز موردنیاز را تعیین می‌کند؛ action ناشناخته به full نیاز دارد.
- set-result در جدول action map مقدار null دارد، اما خود SetResultCompetitionCommand شرکت‌کننده بودن/صلاحیت ثبت نتیجه را بررسی می‌کند؛ این مورد را نباید به‌عنوان عبور بدون کنترل تعبیر کرد.
- پذیرش/رد دعوت با user_id کاربر واردشده و وضعیت pending کنترل می‌شود؛ کاربر دیگر نمی‌تواند دعوت را پاسخ دهد.

شواهد: [CompetitionAdmin.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/CompetitionAdmin.php)، [CompetitionAdminPermission.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Enums/CompetitionAdminPermission.php)، [CompetitionController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Dashboard/CompetitionController.php)، [CompetitionAdminTest.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/tests/Feature/CompetitionAdminTest.php).

## ۶. احراز هویت و شرایط فعالیت

### ۶.۱ ثبت‌نام و ورود
- Auth::routes() ثبت‌نام استاندارد مبتنی بر گذرواژه را فعال می‌کند.
- مسیر WithToken ثبت‌نام/ورود OTP جداگانه دارد.
- برای حساب موجود، ورود وب می‌تواند با گذرواژه یا OTP انجام شود.
- Socialite برای Google، Facebook و Discord استفاده شده است.
- در مسیر OTP ثبت‌نام، create_guest_user حساب را ایجاد و profile_wizard_required را ثبت می‌کند.
- تکمیل Profile Wizard گذرواژه را عوض می‌کند؛ مسیر skip فقط هدایت انجام می‌دهد و نشانگر required را پاک نمی‌کند. UserActivity این نشانگر را enforce نمی‌کند و فقط last_seen را به‌روزرسانی می‌کند.
- OTP پیامکی چهاررقمی است؛ OTPService تعداد درخواست را برای هر گیرنده محدود می‌کند و SmsToken زمان انقضا دارد. تولید عدد با mt_rand انجام می‌شود و باید با مولد رمزنگاری‌شده جایگزین شود.

جزئیات: [AUTH-FLOWS.md](data/AUTH-FLOWS.md).

### ۶.۲ احراز هویت و مجاز بودن ایجاد مسابقه
- User::identified() فقط وجود meta با key=identified و value=1 را می‌سنجد.
- مدارک Identity و کارت‌های بانکی، رکوردها و status مستقل دارند.
- allow_to_create_tournaments() در حالت عادی identified و phone_verified_at را مطالبه می‌کند.
- گزینه active_authentication می‌تواند این کنترل را به‌صورت سراسری دور بزند؛ اثر دقیق مقدار/پیش‌فرض این گزینه باید با مالک محصول تأیید شود.
- تأیید مدرک، تأیید شماره، شناسه identified و وضعیت اشتراک، وضعیت‌های جدا هستند؛ نباید یک Boolean مشترک جایگزین آن‌ها شود.
- isVIP() برای مدیران سراسری true برمی‌گرداند؛ برای سایر کاربران وضعیت اشتراک و تاریخ انقضا را بررسی می‌کند.

### ۶.۳ محل نگهداری مدارک
SettingController فایل‌های احراز هویت را در disk public ذخیره می‌کند؛ public disk به public/uploads اشاره دارد و visibility=public است. در مقابل، فایل‌های چت در private ذخیره می‌شوند و ChatController عضویت کاربر در چت را پیش از تحویل فایل کنترل می‌کند. PrivateStorageController نیز مالک فایل یا مدیر سراسری را بررسی می‌کند. بنابراین حفاظت فایل‌های هویتی در حال حاضر با الگوی private chat یکسان نیست؛ جزئیات در SEC-004.

## ۷. محدودیت و محرومیت

### محدودیت کلی کاربر
UserTypes.BANED=0 و UserRestrictionType شامل این مقادیر است:
- FULL_BLOCK=0
- COMMENT_BLOCK=1
- POST_ON_WALL_BLOCK=2
- POST_ON_ANY_WALL_BLOCK=3
- COMPETITION_BLOCK=4

CheckBanned در گروه web، حساب type=0 یا دارای FULL_BLOCK را از نشست خارج می‌کند. در query آن شرط is_active وجود ندارد. اعمال محدودیت‌های جزئی در مسیرهای مربوطه نیازمند بررسی/آزمون تکمیلی است؛ تعریف enum یا ذخیره رکورد به‌تنهایی اثبات اجرای محدودیت نیست.

### محرومیت در سطح برگزارکننده
CompetitionBan به user_id و creator_id متصل است. CheckBanUser بر اساس مالک مسابقه و کاربر محروم‌شده رکورد را پیدا می‌کند؛ بنابراین دامنه فعلی محرومیت، مسابقات همان برگزارکننده است و نه فقط یک competition_id مشخص. محرومیت دائمی یا end_at بررسی می‌شود.

CheckParticipantIsBan در بعضی مسیرهای dashboard نصب شده است. اگر گرفتن شناسه مسابقه Exception ایجاد کند، خطا ثبت و درخواست به next سپرده می‌شود؛ این رفتار fail-open است. پوشش routeها و ورودی‌های شناسه باید آزمون شود.

## ۸. ماتریس تفصیلی
ماتریس قابل استفاده برای تصمیم طراحی در [ACCESS-MATRIX.md](ACCESS-MATRIX.md) قرار دارد. یافته‌های قابل اقدام و اولویت اصلاح در [SECURITY-FINDINGS.md](SECURITY-FINDINGS.md) ثبت شده‌اند.

## ۹. محدودیت شواهد
- تمام یافته‌ها از نسخه ثابت مخزن استخراج شده‌اند؛ نقش‌ها و مجوزهای واقعی پایگاه داده تولید خوانده نشده‌اند.
- وجود رکورد Permission دستی/قدیمی برای route فاقد roleLabel اثبات نشده است.
- هیچ درخواست مخربی اجرا نشده و هیچ کاربر/نقش/مجوزی در پایگاه داده تغییر نکرده است.
- تست‌های موجود CompetitionAdminTest سناریوهای دعوت، حداکثر مدیر، وضعیت pending و مرز مجوزهای مسابقه را پوشش می‌دهند؛ در این مرحله تست‌ها اجرا نشده‌اند.
- پوشش runtime برای ACL سراسری، API، OTP، محدودیت‌ها و حریم خصوصی مدارک هنوز لازم است.

## ۱۰. تحویل مرحله
- [ACCESS-MATRIX.md](ACCESS-MATRIX.md)
- [SECURITY-FINDINGS.md](SECURITY-FINDINGS.md)
- [AUTH-FLOWS.md](data/AUTH-FLOWS.md)
- [گزارش مرحله 03](reviews/03-identity-access.md)
- [پرسش‌های باز](OPEN-QUESTIONS.md)

مرحله 03 در سطح تحلیل ایستای کد تکمیل شده است. رفع ریسک‌های امنیتی، تطبیق با پایگاه داده عملیاتی و آزمون‌های کنترل‌شده، کارهای بعدی‌اند و در این مرحله انجام نشده‌اند.


## ۱۱. تکمیل تحلیل کنترل دسترسی — مرحله 06

تحلیل تفصیلی پنل مدیریت در [ADMIN-DASHBOARD.md](ADMIN-DASHBOARD.md) و فهرست مسیرها در [ADMIN-DASHBOARD-ROUTES.md](ADMIN-DASHBOARD-ROUTES.md) ثبت شد.

### ۱۱.۱ شواهد جدید
- routes/admin.php دارای ۱۰۲ تعریف مستقیم Route است؛ ۷۶ مورد roleLabel و ۲۶ مورد فاقد roleLabel هستند.
- SyncRoutesToTable در نبود roleLabel مسیر را از تولید Permission route-based رد می‌کند.
- Privileges در PermissionDoesNotExist فقط لاگ می‌کند و به return $next می‌رسد؛ یعنی در نبود رکورد Permission، مسیر fail-open است.
- وجود Permission دستی/قدیمی برای این مسیرها در DB production نامشخص است؛ بنابراین دسترسی عملیاتی اثبات نشده است.
- مسیرهای admin.users.update، admin.groups.permissions.store و admin.groups.adduser.store فاقد roleLabel هستند.
- UserController.update می‌تواند type کاربر دیگر را به 3 تغییر دهد؛ type=1 را منع می‌کند اما type=3 را می‌پذیرد.
- ACL RoleController::syncUserToRole کاربر عادی را هنگام تخصیص role به ADMIN تبدیل می‌کند؛ syncPermissionsToRole نیز مجوزهای role را تغییر می‌دهد.

### ۱۱.۲ نتیجه امنیتی
ترکیب مسیرهای حساس بدون roleLabel، تولید ناقص Permission و fail-open بودن رفتار missing Permission یک ریسک بالقوه افزایش سطح دسترسی است. شدت عملیاتی به وجود Permission دستی و وضعیت roleهای production وابسته است. تا زمان بررسی DB و آزمون کنترل‌شده، این مورد «ریسک تأییدشده در کد؛ بهره‌برداری عملیاتی تأییدنشده» طبقه‌بندی می‌شود.

### ۱۱.۳ ترتیب میان‌افزار
RouteServiceProvider گروه admin را با ترتیب web، admin، auth و Privileges ثبت می‌کند. AdminMiddleware بدون بررسی null، Auth::user()->type را می‌خواند. Kernel برنامه middlewarePriority اختصاصی تعریف نکرده است؛ ترتیب مؤثر Laravel و رفتار درخواست مهمان باید در runtime تأیید شود.

### ۱۱.۴ پیگیری
- Q-066: بررسی Permissionهای دستی/قدیمی و تصمیم fail-closed برای missing Permission.
- Q-067/Q-068: محدودکردن تغییر role، type و Permission به بازیگر مصوب و جلوگیری از ارتقای سطح دسترسی.
- Q-074: تأیید ترتیب middleware و رفتار مهمان.
