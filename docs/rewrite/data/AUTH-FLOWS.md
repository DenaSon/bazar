# جریان‌های ورود، ثبت‌نام و احراز هویت آتوریت

شناسه: AT-RW-AUTH-FLOWS-003 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)

## ۱. مسیرهای ورود وب

### ورود با گذرواژه
1. کاربر username، phone یا email را وارد می‌کند.
2. LoginController نوع شناسه را تشخیص می‌دهد.
3. اگر شماره/ایمیل در users وجود نداشته باشد، جریان به RegisterController::WithToken هدایت و OTP ارسال می‌شود.
4. اگر حساب وجود داشته باشد، داده ورود در session ذخیره و کاربر به login.confirm می‌رود.
5. در حالت password، Auth::attempt اعتبارنامه را بررسی می‌کند.
6. مدیرکل type=1 به admin.home و سایر انواع به dashboard هدایت می‌شوند؛ پارامتر redirect نیز در پاسخ موفق مصرف می‌شود.

### ورود با OTP
1. در صفحه تأیید، کاربر یکی از روش‌های password یا otp را انتخاب می‌کند.
2. کد OTP برای کاربر در meta با کلید otp_phone یا otp_email نگهداری می‌شود.
3. اعتبار زمانی OTP ورود وب در LoginController برابر 600 ثانیه است.
4. در موفقیت، Auth::login انجام، مقدار OTP پاک و session credentials حذف می‌شود.
5. redirect ورودی در حال حاضر به‌صورت مستقیم به Redirect::to می‌رسد؛ SEC-010.

### ورود اجتماعی
Socialite برای Google، Facebook و Discord استفاده شده است. در جریان callback، کاربر بر اساس شناسه/ایمیل ارائه‌دهنده پیدا یا ایجاد می‌شود. سیاست اتصال چند ارائه‌دهنده به یک حساب و قواعد اثبات مالکیت ایمیل باید جداگانه تأیید شود.

## ۲. ثبت‌نام وب

### ثبت‌نام استاندارد
Auth::routes() در routes/web.php ثبت شده است. RegisterController از RegistersUsers استفاده می‌کند و مسیر استاندارد:
- email_phone را دریافت می‌کند؛
- در صورت عددی بودن به phone و در غیر این صورت به email نگاشت می‌کند؛
- username یکتا و password حداقل 8 کاراکتری با تأیید گذرواژه می‌خواهد؛
- User::create را با گذرواژه‌ای که کاربر انتخاب کرده فراخوانی می‌کند.

در این مسیر، validator/create به‌تنهایی phone_verified_at یا email_verified_at را ثبت نمی‌کند. بنابراین وجود حساب و امکان ورود را نباید معادل تأیید شماره/ایمیل دانست.

### ثبت‌نام با OTP
1. WithToken شماره یا ایمیل را اعتبارسنجی می‌کند.
2. OTPService کد چهاررقمی تولید می‌کند و از SMS یا ایمیل استفاده می‌کند.
3. OTPService اطلاعات challenge و زمان انقضا را در session می‌گذارد؛ برای SMS، SmsToken نیز کد، گیرنده، شمارنده و exp_time را نگه می‌دارد.
4. ConfirmToken داده session را می‌خواند، SmsToken::check_active_token را صدا می‌زند و کد/روش دریافت را بررسی می‌کند.
5. check_active_token رکوردهای منقضی را حذف می‌کند؛ عمر رکورد SMS در store_token سه دقیقه تعیین شده است.
6. اگر حساب موجود نباشد، getExistOrCreateGuestUser از User::create_guest_user استفاده می‌کند.
7. در موفقیت، نشست ورود ایجاد می‌شود و کاربر دارای meta profile_wizard_required به Profile Wizard هدایت می‌شود.

**ریسک:** create_guest_user گذرواژه ثابت تعریف‌شده در مدل User را hash و ذخیره می‌کند. ProfileWizard::complete آن را با گذرواژه شخصی جایگزین می‌کند، اما skip فقط redirect می‌کند و نشانگر required را پاک نمی‌کند. جزئیات و اقدام فوری در [SEC-001](../SECURITY-FINDINGS.md) ثبت شده‌اند. مقدار گذرواژه در این سند بازنشر نمی‌شود.

## ۳. Profile Wizard

مسیرها در گروه auth قرار دارند:
- show: اگر meta profile_wizard_required وجود نداشته باشد، به تنظیمات هدایت می‌کند.
- checkUsername: اعتبارسنجی نام کاربری.
- username: ذخیره موقت username و password در session.
- name: ذخیره نام و نام خانوادگی در session.
- avatar: آپلود تصویر و نگهداری media ID.
- complete: اعتبارسنجی داده‌ها، ذخیره username/password/fname/lname/displayName، ثبت avatar در meta، حذف profile_wizard_required و پاک‌کردن داده موقت.
- skip: فقط ensureNewUser و redirectUrl را اجرا می‌کند؛ نه گذرواژه را تغییر می‌دهد و نه profile_wizard_required را حذف می‌کند.

این رفتار باید اصلاح شود؛ تکمیل مرحله تعیین گذرواژه نباید قابل دور زدن باشد.

## ۴. API authentication

### API Login
- POST /api/login اعتبارنامه phone/email/username و password می‌گیرد.
- JWTAuth::attempt توکن JWT صادر می‌کند.
- پاسخ access_token و user را برمی‌گرداند.
- logout با jwt.verify محافظت و توکن را invalidate می‌کند.

### API Register
- POST /api/register با OTPService کد ارسال می‌کند.
- POST /api/register/verify از Session::get برای خواندن OTP challenge استفاده می‌کند.
- در موفقیت Auth::loginUsingId اجرا و سپس $user->createToken('API Token') برای Sanctum صدا زده می‌شود.
- پاسخ token و مدل User را مستقیم برمی‌گرداند.

### اختلاف قرارداد
- Login توکن JWT صادر می‌کند.
- Register توکن Sanctum صادر می‌کند.
- فقط /api/user با auth:sanctum محافظت شده؛ مسیرهای دیگر dashboard و blog با jwt.verify.
- مدل User trait HasApiTokens ندارد؛ در نتیجه createToken در وضعیت فعلی مدل قابل اتکا نیست.
- گروه api در Kernel، StartSession ندارد؛ درحالی‌که OTPService و verifyOtp به Session متکی‌اند.
- throttle:api در گروه API کامنت شده است.
- JwtMiddleware فقط اعتبار توکن را بررسی می‌کند و وضعیت BANED/FULL_BLOCK را بررسی نمی‌کند.

این موارد در SEC-005، SEC-007 و SEC-009 ثبت شده‌اند. یک guard/token contract واحد انتخاب و جریان register/login/me/logout با تست end-to-end بازنویسی شود.

## ۵. OTP و کنترل نرخ

| مورد | وضعیت مشاهده‌شده |
|---|---|
| طول کد | 4 رقم |
| مولد | generateNDigitRandomNumber با mt_rand |
| انقضای SmsToken | سه دقیقه |
| سقف ارسال SMS | سه درخواست برای گیرنده در چرخه کنترل‌شده OTPService |
| OTP ورود وب | 600 ثانیه |
| Rate limit وب | LoginController از RateLimiter بر اساس IP استفاده می‌کند و پس از سه تلاش کپچا را الزامی می‌کند |
| Rate limit API | throttle:api کامنت است؛ محدودیت endpoint عمومی کامل نیست |

پیشنهاد: random_int، محدودیت ترکیبی IP/گیرنده/دستگاه، قفل موقت، جلوگیری از ارسال مجدد هم‌زمان، شناسه challenge مستقل و ابطال کد قبلی.

## ۶. احراز هویت کاربر و شرایط ایجاد مسابقه

- User::identified() وجود meta با key=identified و value=1 را می‌سنجد.
- Identity.status و Card.status وضعیت بررسی هر مدرک/کارت را جدا نگه می‌دارند.
- Admin IdentifyController فهرست کاربران دارای Identity یا Card با status=0 را نمایش می‌دهد.
- Admin UserController می‌تواند status مدارک/کارت و meta identified را تغییر دهد؛ این دو وضعیت به‌صورت خودکار معادل نیستند.
- allow_to_create_tournaments در حالت عادی identified و phone_verified_at را مطالبه می‌کند.
- اگر active_authentication فعال باشد، این helper شرط احراز هویت را به‌صورت سراسری bypass می‌کند.
- hasVerifiedPhone در User وجود دارد و phone را از ایمیل متمایز می‌کند؛ helper ایجاد مسابقه مستقیماً از phone_verified_at استفاده می‌کند.
- مدارک هویتی در uploadDocument روی disk public ذخیره می‌شوند؛ جزئیات در SEC-004.

## ۷. منابع کد
- [LoginController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Auth/LoginController.php)
- [RegisterController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/Auth/RegisterController.php)
- [OTPService](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Services/OTPService.php)
- [SmsToken](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/SmsToken.php)
- [ProfileWizardController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/ProfileWizardController.php)
- [API LoginController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/api/LoginController.php)
- [API RegisterController](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Http/Controllers/api/RegisterController.php)
- [User model](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php)
- [Helpers.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Helpers.php)
