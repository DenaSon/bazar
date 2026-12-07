# گزارش مرحله 03 — کاربران، نقش‌ها و دسترسی‌ها

شناسه: AT-RW-REV-03 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](../ANALYSIS-GUIDE.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای کد تکمیل؛ رفع آسیب‌پذیری و اعتبارسنجی production باز.

## دامنه بررسی
- UserTypes، مدل User، وضعیت‌های حساب، احراز هویت و اشتراک؛
- Auth::routes، ثبت‌نام استاندارد، ثبت‌نام OTP، ورود با گذرواژه/OTP و Socialite؛
- Profile Wizard، مدارک Identity، کارت بانکی و شرایط ایجاد مسابقه؛
- Spatie Roles/Permissions، Privileges، ACLService، RoleController و همگام‌سازی routeها؛
- AdminMiddleware، Privileges، CheckBanned، CheckParticipantIsBan و JWT middleware؛
- مدیر مسابقه، مجوزهای دامنه‌ای، دعوت، پذیرش و محدودیت سه مدیر؛
- API JWT/Sanctum، کنترل مسدودی، فایل‌های عمومی/خصوصی و endpointهای عملیاتی.

## یافته‌های اصلی
1. مدل امنیتی از نوع حساب، نقش سراسری، مدیر مسابقه، پرو و احراز هویت مستقل تشکیل شده است.
2. در Privileges، نبود Permission با عبور درخواست تمام می‌شود؛ این رفتار همراه routeهای فاقد roleLabel و endpointهای تغییر نوع/نقش یک زنجیره ارتقای دسترسی ایجاد می‌کند.
3. create_guest_user گذرواژه ثابت تعریف‌شده در مدل User را برای حساب‌های OTP hash می‌کند؛ مسیر skip پروفایل آن را تغییر نمی‌دهد.
4. API مدل کامل User را برمی‌گرداند، درحالی‌که hidden فقط remember_token را حذف کرده است.
5. مدارک Identity روی public disk ذخیره می‌شوند.
6. CheckBanned در web است و گروه API از آن استفاده نمی‌کند.
7. ورود API با JWT و ثبت‌نام API با Sanctum توکن می‌سازند؛ مدل User trait HasApiTokens ندارد و API OTP نیز به Session وابسته است.
8. محدودیت‌های user و competition در همه مسیرها fail-closed نیستند.
9. endpointهای عملیاتی /ca، /sync-route، /mm و /crq بدون auth در routes/web.php ثبت شده‌اند.
10. چند کنترل مثبت نیز وجود دارد: مالکیت فایل خصوصی، عضویت در چت برای رسانه، و مجوزهای مستقل مدیر مسابقه.

## مستندات تحویل
| سند | محتوا |
|---|---|
| [ACCESS-CONTROL.md](../ACCESS-CONTROL.md) | معماری هویت، RBAC، میان‌افزار، مدیر مسابقه و شرایط احراز |
| [ACCESS-MATRIX.md](../ACCESS-MATRIX.md) | ماتریس نوع حساب، عملیات سراسری و دسترسی دامنه‌ای |
| [SECURITY-FINDINGS.md](../SECURITY-FINDINGS.md) | 11 یافته امنیتی SEC-001 تا SEC-011 و برنامه اصلاح |
| [AUTH-FLOWS.md](../data/AUTH-FLOWS.md) | جریان‌های ورود/ثبت‌نام وب، OTP، Socialite، API و Profile Wizard |
| [OPEN-QUESTIONS.md](../OPEN-QUESTIONS.md) | پرسش‌های Q-028 تا Q-042 و وضعیت آزمون |

## پوشش و کنترل
- [x] استخراج چهار مفهوم جدا: User Type، RBAC، Competition Admin، entitlement/identity
- [x] بررسی middleware و route access
- [x] استخراج اعلان‌های route: admin 102 و dashboard 82
- [x] شناسایی مسیرهای فاقد roleLabel
- [x] بررسی ورود/ثبت‌نام وب و API
- [x] بررسی OTP، Profile Wizard، Socialite و وضعیت احراز
- [x] بررسی محدودیت کاربر و محرومیت مسابقه
- [x] بررسی مسیر فایل خصوصی و مدارک هویتی
- [x] ثبت 11 یافته امنیتی و 15 پرسش تکمیلی (Q-028–042)
- [ ] تطبیق permissionها و role assignmentهای واقعی پایگاه داده
- [ ] شمارش حساب‌های OTP با گذرواژه اولیه و reset امن
- [ ] بررسی public uploads و endpointهای عملیاتی در production
- [ ] انتخاب قرارداد واحد API authentication و اجرای آزمون end-to-end
- [ ] تست منفی برای routeهای فاقد مجوز، حساب مسدود و محدودیت‌ها
- [ ] رفع و بازآزمایی یافته‌های P0/P1

## آزمون‌های موجود
tests/Feature/CompetitionAdminTest.php سناریوهای مدیر مسابقه را به‌طور نسبتاً گسترده پوشش می‌دهد؛ از جمله سقف سه دعوت، pending/accepted، پاسخ فقط توسط کاربر دعوت‌شده، دسترسی‌های جزئی، full و Pro بودن برگزارکننده. این تست‌ها در مرحله 03 اجرا نشدند. در مجموعه فایل‌های tests بررسی‌شده، تست متناظر برای fail-open سراسری، ارتقای مدیر، گذرواژه OTP، serialization User، API token contract و حریم خصوصی مدارک مشاهده نشد.

## محدودیت‌ها
- نسخه production و داده واقعی نقش/مجوز مشاهده نشده‌اند.
- وجود Permissionهای دستی یا قدیمی برای routeهای فاقد roleLabel معلوم نیست.
- دسترسی واقعی فایل‌ها به تنظیم وب‌سرور و symlink وابسته است.
- هیچ endpoint، migration، job یا عملیات تولید اجرا نشده است.
- هیچ کد اجرایی تغییر نکرده؛ فقط مستندات در شاخه مستقل نوشته شده‌اند.

## انتقال به مرحله 04 — تحلیل رابط عمومی
بررسی صفحه‌به‌صفحه مسیرهای عمومی، صفحات اصلی، بازی‌ها، مسابقات، جزئیات مسابقه، پروفایل عمومی، وبلاگ، جست‌وجو، دسته‌بندی، SEO و اجزای مشترک. خروجی: PUBLIC-FRONTEND.md، route/page inventory، رفتارهای تعاملی، وابستگی داده/دسترسی و گزارش reviews/04-public-frontend.md. یافته‌های امنیتی P0/P1 مرحله 03 به‌عنوان ریسک باز در طراحی صفحات و APIها لحاظ شوند؛ این مرحله به معنی اجازه انتشار نسخه فعلی نیست.
