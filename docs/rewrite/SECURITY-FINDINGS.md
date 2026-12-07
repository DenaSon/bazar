# یافته‌های امنیتی — کاربران، احراز هویت و دسترسی‌ها

شناسه: AT-RW-SEC-003 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مبنای بررسی: کد ثابت [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
نوع ارزیابی: تحلیل ایستای مخزن؛ هیچ درخواست مخربی ارسال نشده، هیچ حسابی آزمایش نشده و هیچ داده تولیدی مشاهده نشده است.

> سطح‌بندی، اولویت اصلاح پیشنهادی است. «بحرانی» به معنی وجود مسیر خطرناک در کد است؛ بهره‌برداری واقعی، دسترسی اینترنتی، مقدار داده‌های در معرض خطر و وضعیت پایگاه داده باید جداگانه تأیید شوند. هیچ مقدار رمز یا اعتبارنامه‌ای در این سند بازنشر نشده است.

## خلاصه

| شناسه | شدت | موضوع | وضعیت شواهد |
|---|---|---|---|
| SEC-001 | بحرانی / P0 | گذرواژه ثابت مشترک برای حساب OTP | مسیر کد تأیید شد |
| SEC-002 | بحرانی / P0 | مجوز fail-open و امکان ارتقای مدیر | زنجیره کد تأیید شد؛ وضعیت Permission تولید نامعلوم |
| SEC-003 | بحرانی / P0 | سریال‌سازی مستقیم مدل User در API | مسیر پاسخ و hidden مدل تأیید شد |
| SEC-004 | زیاد / P1 | ذخیره مدارک هویتی در public disk | مسیر ذخیره و پیکربندی تأیید شد |
| SEC-005 | زیاد / P1 | دور زدن مسدودی از API | تفاوت گروه‌های middleware تأیید شد |
| SEC-006 | زیاد / P1 | endpointهای عملیاتی بدون auth | اعلان route و عملیات کد تأیید شد |
| SEC-007 | زیاد / P1 | ناسازگاری JWT/Sanctum و ثبت‌نام API | کد و مدل تأیید شد |
| SEC-008 | زیاد / P1 | پوشش ناقص محدودیت‌ها و fail-open محرومیت | رفتار middleware تأیید شد |
| SEC-009 | متوسط / P2 | تولید OTP با mt_rand و محدودیت ناکافی API | کد تأیید شد |
| SEC-010 | متوسط / P2 | redirect خارجی پس از ورود | ورودی و redirect تأیید شد |
| SEC-011 | متوسط / P2 | endpoint بارگذاری آزمایشی عمومی | route و ذخیره فایل تأیید شد |
| SEC-012 | زیاد / P1 | نمایش آشکار credential SMTP در پنل مدیریت و وجود داده credential-like در کامنت کنترلر | قالب و کنترلر بررسی شد؛ اعتبار secret در production نامشخص است |

---

## SEC-001 — گذرواژه ثابت مشترک برای حساب‌های ثبت‌شده با OTP

<badge color="danger">بحرانی · P0</badge>

**شواهد**
- [User.php#L57](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php#L57): ثابت Base_Pass در مدل User تعریف شده است.
- [User.php#L956](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php#L956): create_guest_user گذرواژه حساب جدید OTP را از همان ثابت تولید می‌کند.
- [ProfileWizardController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/ProfileWizardController.php): complete گذرواژه را عوض می‌کند؛ skip فقط کاربر را هدایت می‌کند و نه گذرواژه را تغییر می‌دهد و نه profile_wizard_required را حذف می‌کند.
- LoginController ورود با شماره/ایمیل و گذرواژه را پشتیبانی می‌کند.

**اثر**
کاربری که با OTP ایجاد شده اما گذرواژه‌اش را در Profile Wizard تغییر نداده، می‌تواند با گذرواژه مشترک اولیه همچنان قابل ورود باشد. چون ورود با شماره/ایمیل نیز ممکن است، دانستن نام کاربری تصادفی برای این سناریو ضروری نیست.

**اقدام فوری**
1. حذف کامل گذرواژه ثابت از منبع؛
2. حساب OTP تا تعیین گذرواژه شخصی فقط با OTP وارد شود یا گذرواژه تصادفی غیرقابل‌استفاده برای ورود گذرواژه‌ای داشته باشد؛
3. مسیر skip نباید مرحله تعیین گذرواژه را دور بزند؛
4. حساب‌های OTP موجود را بدون خواندن یا افشای رمز، با query امن شناسایی و تغییر گذرواژه اجباری/ابطال نشست اجرا کنید؛
5. اگر این ثابت در محیط واقعی فعال بوده، گذرواژه تمام حساب‌های مشمول را reset و نشست‌ها/توکن‌هایشان را revoke کنید.

**نیاز به داده تولید:** تعداد حساب‌های OTP که هنوز گذرواژه شخصی ثبت نکرده‌اند.

## SEC-002 — مجوز fail-open و امکان ارتقای سطح دسترسی مدیر

<badge color="danger">بحرانی · P0</badge>

**زنجیره شواهد**
1. [Privileges.php#L46-L61](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Middleware/Privileges.php#L46): مجوز route name بررسی می‌شود؛ اگر hasPermissionTo به دلیل نبود Permission استثنای PermissionDoesNotExist بدهد، خطا فقط log می‌شود و در پایان درخواست به next می‌رسد.
2. [SyncRoutesToTable.php#L58-L64](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Console/Commands/SyncRoutesToTable.php#L58): همگام‌سازی فقط routeهای دارای roleLabel را انتخاب می‌کند.
3. [routes/admin.php#L156](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L156)، [#L312](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L312) و [#L316](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L316): admin.users.update، admin.groups.permissions.store و admin.groups.adduser.store در نسخه مرجع roleLabel ندارند.
4. [Admin/UserController.php#L480-L540](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Admin/UserController.php#L480): در settingsForm مقدار type برای کاربر دیگر قابل تغییر است؛ اعتبارسنجی not_in:1 و min:0 دارد اما فقط مقادیر enum را محدود نمی‌کند و type=3 را می‌پذیرد.
5. [Admin/ACL/RoleController.php#L149-L175](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Admin/ACL/RoleController.php#L149): syncUserToRole در مسیر new_username کاربر type=2 را به type=3 تبدیل و به نقش تخصیص می‌دهد؛ کنترل صریح GOD-only در این متد دیده نشد.

**اثر**
اگر Permission متناظر با این routeها در پایگاه داده تولید وجود نداشته باشد، catch در Privileges درخواست را عبور می‌دهد. در آن وضعیت، یک مدیر نوع 3 می‌تواند به endpointهای تخصیص نقش/مجوز یا تغییر نوع حساب برسد و سطح دسترسی مدیریتی بیشتری بسازد. این مسیر حتی در صورت مخفی بودن دکمه در رابط کاربری قابل فراخوانی مستقیم است.

**تعدادهای استخراج‌شده**
- admin.php: 26 از 102 اعلان مستقیم فاقد roleLabel؛
- dashboard.php: 77 از 82 اعلان مستقیم فاقد roleLabel.
این اعداد استخراج ایستا هستند. Permission دستی/قدیمی در تولید هنوز بررسی نشده است.

**اقدام**
1. در نبود Permission همیشه 403؛ catch نباید درخواست را عبور دهد.
2. پیش‌فرض deny برای routeهای مدیریتی و API.
3. routeهای حساس را به مجوز صریح متصل و فهرست مجوزها را با route:list مقایسه کنید.
4. ارتقای type به ADMIN و تخصیص نقش/مجوز را فقط به GOD یا فرایند تأییدشده محدود کنید.
5. type فقط از enum مجاز [0,1,2,3] پذیرفته شود؛ بهتر است تغییر نوع حساب از فرم عمومی ویرایش کاربر حذف شود.
6. برای تغییر نقش/مجوز audit log، ثبت عامل، مقدار قبل/بعد و تأیید دومرحله‌ای مدیریتی در نظر بگیرید.
7. تست‌های منفی برای route فاقد Permission، مدیر بدون نقش، مدیر محدود و ارتقای type اضافه کنید.

**نیاز به داده تولید:** وجود Permission برای routeهای فاقد roleLabel، نقش‌های فعلی، کاربران type=3 و تاریخچه تغییر نقش.

## SEC-003 — سریال‌سازی مستقیم User و افشای فیلدهای حساس

<badge color="danger">بحرانی · P0</badge>

**شواهد**
- [User.php#L96](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php#L96): hidden فقط remember_token را حذف می‌کند.
- [api/LoginController.php#L49-L52](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/api/LoginController.php#L49): پاسخ login مدل auth()->user() را مستقیم برمی‌گرداند.
- [api/RegisterController.php#L132-L141](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/api/RegisterController.php#L132): پاسخ ثبت‌نام مدل $user را مستقیم برمی‌گرداند.

**اثر**
در صورت سریال‌سازی مستقیم Eloquent User، فیلدهایی مانند password hash، شماره تماس، ایمیل، کد ملی، شماره کارت، wallet، نوع حساب و سایر attributeهای مدل می‌توانند در JSON ظاهر شوند؛ زیرا hidden آن‌ها را مستثنا نکرده است. هش گذرواژه نیز داده محرمانه است و نباید به کلاینت برسد.

**اقدام**
- پاسخ API را با Resource/DTO صریح بسازید؛
- هیچ‌گاه مدل کامل User را از endpoint عمومی برنگردانید؛
- password، code_melli، cart_number، wallet، provider و سایر فیلدهای داخلی را از پاسخ عمومی حذف کنید؛
- قرارداد پاسخ هر endpoint و تست عدم حضور فیلدهای حساس اضافه شود؛
- لاگ‌ها و نمونه پاسخ‌های قدیمی را از نظر ثبت داده حساس بررسی کنید.

## SEC-004 — مدارک هویتی روی فضای عمومی

<badge color="danger">زیاد · P1</badge>

**شواهد**
- [SettingController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Dashboard/SettingController.php): uploadDocument فایل‌ها را در disk public و پوشه identify/{userId} ذخیره می‌کند.
- [filesystems.php#L41-L49](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/config/filesystems.php#L41): public disk به public_path('uploads') اشاره می‌کند و visibility آن public است.
- [Identity.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Identity.php): مسیر فایل در value نگهداری می‌شود.

**اثر**
تصویر کارت ملی، سلفی و مدارک باشگاه در مسیری قرار می‌گیرند که برای فایل‌های عمومی طراحی شده است. اگر وب‌سرور مسیر uploads را سرو کند، دانستن مسیر فایل می‌تواند برای مشاهده مستقیم کافی باشد؛ احراز هویت برنامه روی فایل استاتیک اعمال نمی‌شود.

**اقدام**
- انتقال مدارک به private disk یا object storage خصوصی؛
- تحویل فایل از endpoint دارای auth و بررسی مالک/بازبین مجاز؛
- لینک موقت امضاشده با عمر کوتاه؛
- عدم ذخیره مسیر public در رکوردهای جدید؛
- بررسی دسترسی و لاگ‌های قبلی، سیاست retention و حذف نسخه‌های عمومی پس از انتقال و تأیید checksum.

نکته مثبت: PrivateStorageController مالک فایل یا مدیر سراسری را کنترل می‌کند و ChatController برای رسانه چت عضویت در چت را می‌سنجد؛ همین الگو باید برای مدارک هویتی نیز اعمال شود.

## SEC-005 — دور زدن مسدودی از مسیر API

<badge color="danger">زیاد · P1</badge>

**شواهد**
- [Kernel.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Kernel.php): CheckBanned در گروه web است؛ گروه api فقط SubstituteBindings دارد.
- [JwtMiddleware.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Middleware/JwtMiddleware.php): اعتبار توکن و authenticate را بررسی می‌کند، نه User.type یا FULL_BLOCK.
- [api/LoginController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/api/LoginController.php): ورود JWT کنترل صریح حساب BANED ندارد.

**اثر**
کاربر type=0 یا دارای FULL_BLOCK ممکن است از وب خارج شود اما با JWT معتبر همچنان به endpointهای API برسد. این موضوع به‌ویژه برای مسدودی، محرومیت و محدودیت‌های سراسری مهم است.

**اقدام**
یک middleware مشترک AccountStatus/Restriction برای تمام guardها بسازید و در وب و API اجرا کنید. وضعیت حساب را هم هنگام صدور توکن و هم در هر درخواست محافظت‌شده بررسی کنید؛ توکن کاربران مسدودشده را revoke کنید.

## SEC-006 — endpointهای عملیاتی بدون احراز هویت

<badge color="danger">زیاد · P1</badge>

**شواهد**
در [routes/web.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php):
- /ca فرمان‌های cache:clear، config:clear، route:clear، view:clear و optimize:clear را اجرا می‌کند؛
- /sync-route فرمان sync:routes را اجرا می‌کند؛
- /mm فرمان ساخت migration اجرا می‌کند؛
- /crq/{any?} از ورودی مسیر برای ساخت Form Request استفاده می‌کند.
این routeها در گروه web عمومی تعریف شده‌اند و middleware auth یا محدودیت محیطی روی آن‌ها دیده نشد.

در کد کامنت‌شده همین فایل، مقادیر اتصال پایگاه داده نیز وجود دارند. مقادیر در این گزارش تکرار نشده‌اند.

**اثر**
در صورت دسترسی از اینترنت، کاربر ناشناس می‌تواند عملیات مدیریتی/تغییردهنده وضعیت برنامه را تحریک کند و endpoint تولید فایل را فراخوانی کند. اطلاعات اتصال موجود در تاریخچه مخزن نیز در صورت واقعی بودن باید افشاشده تلقی شوند.

**اقدام**
- حذف routeهای عملیاتی از web؛
- اجرای فرمان‌ها فقط از CLI/CI با دسترسی محدود؛
- اگر ابزار مدیریتی لازم است، احراز هویت قوی، نقش ویژه، allowlist شبکه و audit log؛
- بررسی تاریخچه Git و rotate اعتبارنامه‌های واقعی یا قبلاً استفاده‌شده؛
- route /dev-login با app()->isLocal() محدود شده است؛ این guard را حفظ و محیط production را کنترل کنید.

## SEC-007 — ناسازگاری JWT و Sanctum در API

<badge color="danger">زیاد · P1</badge>

**شواهد**
- api/LoginController با JWTAuth::attempt توکن JWT صادر می‌کند.
- api/RegisterController از Session برای بازیابی OTP استفاده می‌کند و سپس $user->createToken() را برای صدور Sanctum token صدا می‌زند.
- User فقط HasFactory، Notifiable، SoftDeletes و HasRoles را استفاده می‌کند؛ HasApiTokens در traitهای مدل دیده نشد.
- Kernel گروه api فاقد StartSession است؛ OTPService در Session::put ذخیره می‌کند و verifyOtp از Session::get می‌خواند.
- routes/api.php مسیر /user را با auth:sanctum محافظت می‌کند، درحالی‌که سایر مسیرهای محافظت‌شده از jwt.verify استفاده می‌کنند.

**اثر**
ثبت‌نام API به متد createToken وابسته است که در مدل فعلی trait لازم را ندارد. علاوه بر آن، نشست OTP در گروه API پایدار نمی‌شود و دو نوع توکن بین login و register با middlewareهای متفاوت مصرف می‌شوند.

**اقدام**
یک قرارداد واحد برای API انتخاب کنید (JWT یا Sanctum)، مدل و guard را با آن هماهنگ کنید، OTP را با challenge ID و رکورد سمت سرور/کش به نشست وب وابسته نکنید و تست end-to-end برای register → verify → login → me → logout بنویسید.

## SEC-008 — پوشش ناقص محدودیت‌ها و محرومیت

<badge color="danger">زیاد · P1</badge>

**شواهد**
- CheckBanned فقط type=0 و FULL_BLOCK را بررسی می‌کند؛ شرط is_active در query وجود ندارد.
- UserRestrictionType پنج نوع محدودیت تعریف می‌کند؛ اعمال یکپارچه COMMENT_BLOCK، POST_ON_WALL_BLOCK، POST_ON_ANY_WALL_BLOCK و COMPETITION_BLOCK در مسیرهای بررسی‌شده اثبات نشد.
- CheckParticipantIsBan هنگام Exception درخواست را به next می‌فرستد.
- fetchCompetitionID فقط route('id') و route('competition_id') را می‌خواند؛ در مسیر فاقد این پارامتر Exception ایجاد می‌شود و بررسی محرومیت دور زده می‌شود.

**اقدام**
- یک سرویس مرکزی تصمیم دسترسی برای همه نوع محدودیت؛
- لحاظ is_active و زمان شروع/پایان؛
- fail-closed در صورت ناتوانی در تعیین مسابقه؛
- بررسی route-by-route و تست API/web برای هر restriction type؛
- ثبت دلیل رد دسترسی و audit trail.

## SEC-009 — تولید OTP با مولد غیررمزنگاری‌شده

<badge color="warning">متوسط · P2</badge>

**شواهد**
- generateNDigitRandomNumber در Helpers.php از mt_rand استفاده می‌کند.
- OTP ثبت‌نام چهاررقمی است.
- OTPService تعداد درخواست را برای هر گیرنده محدود می‌کند؛ گروه API throttle:api ندارد.

**اقدام**
از random_int یا مولد امن استفاده کنید؛ نرخ درخواست را هم بر اساس IP، گیرنده، دستگاه و حساب محدود کنید؛ تلاش‌های ناموفق، ارسال مجدد، قفل موقت و ابطال challenge قبلی را ثبت کنید. محدودیت فعلی per-recipient به‌تنهایی در برابر توزیع درخواست از IPهای متعدد کافی نیست.

## SEC-010 — redirect خارجی پس از ورود

<badge color="warning">متوسط · P2</badge>

**شواهد**
LoginController مقدار redirect را از query می‌گیرد و پس از ورود موفق به Redirect::to($redirect) می‌فرستد. بررسی same-host فقط در مسیر ساخت redirect از URL قبلی و زمانی انجام می‌شود که پارامتر redirect وجود نداشته باشد.

**اثر**
پارامتر redirect دلخواه می‌تواند به مقصد خارجی منتهی شود و برای فیشینگ پس از ورود استفاده شود.

**اقدام**
redirect را فقط به route nameهای مجاز یا مسیر نسبی هم‌مبدأ محدود کنید؛ URL مطلق را با host و scheme مجاز اعتبارسنجی کنید.

## SEC-011 — endpoint بارگذاری آزمایشی عمومی

<badge color="warning">متوسط · P2</badge>

**شواهد**
routes/api.php مسیر POST /upload را با توضیح TODO: Remove this route ثبت کرده است. TestAPI فایل تا 10MB را با فهرست MIME محدود می‌پذیرد و در public disk ذخیره می‌کند. مسیر احراز هویت یا throttle ندارد.

**اثر**
مصرف فضای ذخیره‌سازی، توزیع فایل عمومی ناخواسته و افزایش سطح حمله آپلود.

**اقدام**
حذف endpoint آزمایشی؛ اگر آپلود لازم است، auth، rate limit، quota، بررسی محتوا، نام‌گذاری امن، ذخیره خصوصی و سیاست پاک‌سازی اعمال شود.

---


## SEC-012 — نمایش آشکار credential SMTP در پنل مدیریت

<badge color="danger">زیاد · P1</badge>

**شواهد**
- [settings.blade.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/resources/views/admin/settings/settings.blade.php): فیلد smtp_pass با نوع text و مقدار ذخیره‌شده در Options در فرم تنظیمات نمایش داده می‌شود.
- [Admin/SettingController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Admin/SettingController.php): مقدار smtp_pass در تنظیمات ذخیره می‌شود؛ کامنت همین فایل نیز حاوی داده‌ای شبیه مشخصات ورود SMTP است. مقادیر حساس در این گزارش بازنشر نمی‌شوند.

**اثر**
مدیری که مجوز مشاهده صفحه تنظیمات را دارد، می‌تواند secret SMTP را به‌صورت متن آشکار ببیند؛ دسترسی خواندن تنظیمات از دسترسی تغییر آن جداست، اما فیلد رمز در فرم خواندن ماسک نشده است. اگر داده کامنت‌شده معتبر یا قبلاً فعال بوده باشد، تاریخچه مخزن نیز محل افشای credential محسوب می‌شود.

**اقدام**
1. بررسی اعتبار secretهای موجود در کد و Options بدون نمایش یا کپی آن‌ها؛ در صورت معتبر بودن، rotation فوری؛
2. حذف داده credential-like از کد و بررسی تاریخچه Git؛
3. در صفحه خواندن، secret را نمایش ندهید؛ فیلد را masked/write-only کنید و در صورت عدم تغییر، مقدار فعلی را حفظ کنید؛
4. جداسازی permission مشاهده تنظیمات از permission تغییر تنظیمات؛
5. بررسی رمزنگاری در storage یا انتقال secretها به secret manager؛
6. تست عدم حضور secret در HTML، JSON، log و پاسخ خطا.

**محدودیت:** فعال یا معتبر بودن credentialهای مشاهده‌شده و پیکربندی SMTP محیط production بررسی نشده است.

## ترتیب اصلاح پیشنهادی

### فوری — پیش از هر توسعه جدید
1. SEC-001 گذرواژه مشترک و حساب‌های OTP مشمول؛
2. SEC-002 fail-open و مسیرهای ارتقای مدیر؛
3. SEC-003 سریال‌سازی مدل User؛
4. SEC-006 endpointهای عملیاتی و اعتبارنامه‌های کامنت‌شده؛
5. SEC-004 خصوصی‌سازی مدارک هویتی.

### پیش از انتشار نسخه بعد
6. SEC-005 اعمال مسدودی در API؛
7. SEC-007 یکپارچه‌سازی JWT/Sanctum و OTP API؛
8. SEC-008 پوشش کامل محدودیت‌ها؛
9. SEC-009 OTP امن و rate limit؛
10. SEC-010 redirect امن؛
11. SEC-011 حذف آپلود آزمایشی.

## کنترل پس از اصلاح
- تست دسترسی منفی برای هر نوع حساب و هر route حساس؛
- تست مدیر بدون Permission و route ناشناخته باید 403 بدهد؛
- تست عدم امکان تغییر type/role توسط مدیر محدود؛
- تست API برای کاربر BANED و FULL_BLOCK؛
- تست عدم حضور password/code_melli/cart_number در همه پاسخ‌های User؛
- تست عدم دسترسی ناشناس/کاربر دیگر به مدارک هویتی؛
- تست end-to-end ثبت‌نام OTP در وب و API؛
- تست redirect خارجی؛
- تست عدم وجود route عملیاتی عمومی؛
- آزمون بازیابی نسخه پشتیبان و revoke توکن‌ها.

**محدودیت:** این گزارش هیچ‌یک از endpointها را اجرا یا exploit نکرده است. وضعیت واقعی deployment، Permissionهای موجود در DB، مسیرهای سرو فایل و تعداد حساب‌های OTP مشمول باید در محیط مجاز و کنترل‌شده بررسی شوند.
