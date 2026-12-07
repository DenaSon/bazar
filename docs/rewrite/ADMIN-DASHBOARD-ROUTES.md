# فهرست مسیرها و قابلیت‌های پنل مدیریت آتوریت

شناسه: AT-RW-ADMIN-ROUTES-006 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مرحله: 06 — پنل مدیریت  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
مرجع تفصیلی: [ADMIN-DASHBOARD.md](ADMIN-DASHBOARD.md)

## ۱. ثبت مسیر و آمار

- فایل منبع: routes/admin.php
- پیشوند ثبت‌شده در RouteServiceProvider: /admin
- میان‌افزارهای ثبت‌شده: web، admin، auth، Privileges
- تعداد تعریف مستقیم Route: ۱۰۲
- دارای roleLabel: ۷۶
- فاقد roleLabel: ۲۶

این تعداد، شمار تعریف‌های مستقیم Route در فایل است؛ نه تعداد routeهای resolve‌شده در runtime. route:list اجرا نشده است.

## ۲. مسیرها به تفکیک دامنه

| دامنه | مسیرهای اصلی | عملیات |
|---|---|---|
| ورودی و ابزار | GET /admin/؛ POST /admin/optimize؛ POST /admin/icons | انتقال به داشبورد، بهینه‌سازی cache، فهرست آیکن |
| داشبورد | GET /admin/home | شاخص‌ها، کاربران اخیر، صف‌های مالی/مدارک/تیکت/گزارش |
| آمار بازدید | GET /admin/visits | آمار بازدید و صفحه‌نمایش |
| مالی | GET /admin/financial؛ /admin/frozenAssets؛ /admin/wallTransactions؛ /admin/income | سفارش، دارایی مسدود، تراکنش کیف پول، درآمد |
| تسویه | GET /admin/checkouts؛ POST /admin/checkouts/action | فهرست برداشت و تأیید/رد |
| اعلان | GET /admin/notifications؛ GET /admin/notifications/add؛ POST /admin/notifications/add؛ GET /admin/notifications/read-all؛ POST /admin/notifications/read | فهرست، ساخت، ارسال سراسری، خواندن |
| احراز هویت | GET /admin/identify | صف مدارک و کارت‌های بانکی در انتظار |
| کاربران | GET /admin/users؛ GET /admin/users/{id}/edit؛ POST /admin/users/add؛ POST /admin/users/{id}/edit؛ POST /admin/users/{id}/delete | فهرست، ایجاد، ویرایش، حذف، مالی، مدارک و محدودیت |
| گروه‌ها | GET /admin/groups؛ POST /admin/groups/categories؛ GET /admin/groups/permissions/{roleId}؛ GET /admin/groups/adduser/{roleId}؛ POST /admin/groups/syncPermissionsToRole؛ POST /admin/groups/syncUserToRole | نقش، Permission و تخصیص مدیر |
| مسابقات | GET /admin/tournaments؛ GET /admin/tournaments/{id}/review؛ POST /admin/tournaments/{id}/approval؛ POST /admin/tournaments/{id}/slider؛ GET /admin/tournaments/{id} | فهرست، بررسی، تأیید/رد، اسلایدر و حذف |
| تیکت | GET /admin/tickets؛ GET /admin/tickets/{id}؛ POST /admin/tickets/*؛ GET/POST /admin/tickets/categories | فهرست، مشاهده، پیام، وضعیت و دسته‌بندی |
| گزارش کاربر | GET /admin/reports؛ GET /admin/reports/{id}؛ PATCH /admin/reports/{id} | مشاهده و تغییر وضعیت |
| دیدگاه | GET /admin/comments؛ POST /admin/comments/action؛ GET /admin/comments/reports | بررسی، انتشار/حذف و گزارش |
| بازی | GET /admin/games؛ GET /admin/games/add؛ GET /admin/games/{id}/edit؛ POST /admin/games/add؛ POST /admin/games/{id}/edit؛ GET/POST categories و consoles | کاتالوگ بازی، دسته و کنسول |
| وبلاگ و تگ | GET /admin/blog؛ GET /admin/blog/add؛ GET /admin/blog/post/{id}/edit؛ POST /admin/blog/add؛ POST /admin/blog/post/{id}/edit؛ GET/POST /admin/blog/categories؛ تگ‌ها در /admin/tags/* | مدیریت پست، دسته و تگ |
| برگه | GET /admin/pages؛ GET /admin/pages/add؛ GET /admin/pages/{id}/edit؛ POST /admin/pages/add؛ POST /admin/pages/{id}/edit | مدیریت برگه و انتشار |
| منو | GET/POST /admin/nav-menus | مدیریت منوی والد/فرزند |
| تعرفه و تخفیف | GET/POST/PATCH/DELETE /admin/plans/*؛ GET/POST/PATCH/DELETE /admin/discount/* | طرح و کد تخفیف |
| FAQ و قوانین | GET/POST /admin/faq/*؛ GET/POST /admin/rules | پرسش، پاسخ، دسته و قوانین |
| واژه ممنوع | GET/POST /admin/badwords؛ POST /admin/badwords/destroy/{badWord} | افزودن و حذف |
| لوکیشن | GET/POST /admin/locations | کشور، استان و شهر |
| تنظیمات | GET/POST /admin/settings؛ GET/POST /admin/theme-options | تنظیمات اصلی و قالب |
| رسانه | POST /admin/media/uploadImages | آپلود تصویر برای بازی، وبلاگ و برگه |

## ۳. مسیرهای فاقد roleLabel

SyncRoutesToTable مسیرهای فاقد roleLabel را وارد فهرست Permissionهای تولیدشده از route نمی‌کند. فهرست کامل مشاهده‌شده:

| خط تقریبی | متد | نام route | مسیر نسبی در routes/admin.php |
|---:|---|---|---|
| 33 | GET | بدون نام | / |
| 35 | POST | admin.optimize | /optimize |
| 36 | POST | admin.icons | /icons |
| 38 | GET | admin.visits.all | /visits/ |
| 96 | GET | admin.notification.add | /notifications/add |
| 97 | POST | admin.notifications.read | /notifications/read |
| 127 | PATCH | admin.plans.update | /plans/update/{plan} |
| 141 | PATCH | admin.discount.update | /discount/update/{plan} |
| 156 | POST | admin.users.update | /users/{id}/edit |
| 160 | POST | admin.games.store | /games/add |
| 161 | POST | admin.games.update | /games/{id}/edit |
| 180 | POST | admin.blog.post.store | /blog/add |
| 181 | POST | admin.blog.post.update | /blog/post/{id}/edit |
| 198 | GET | admin.tags.load | /tags/load |
| 199 | POST | admin.tags.add | /tags/tags |
| 200 | GET | admin.tags.loadByIds | /tags/ |
| 212 | POST | admin.pages.store | /pages/add |
| 213 | POST | admin.pages.update | /pages/{id}/edit |
| 254 | POST | admin.tickets.list | /tickets/ |
| 255 | POST | admin.tickets.messages | /tickets/messages |
| 259 | POST | admin.tickets.deleteMessage | /tickets/deleteMessage |
| 260 | POST | admin.tickets.editMessage | /tickets/editMessage |
| 261 | POST | admin.tickets.create | /tickets/createTicket |
| 312 | POST | admin.groups.permissions.store | /groups/syncPermissionsToRole |
| 316 | POST | admin.groups.adduser.store | /groups/syncUserToRole |
| 359 | POST | api.upload.images | /media/uploadImages |

**ریسک:** Privileges در صورت نبود Permission استثنای PermissionDoesNotExist را می‌گیرد و درخواست را ادامه می‌دهد. بنابراین نبود roleLabel به‌تنهایی اثبات دسترسی نیست؛ Permission دستی/قدیمی باید در پایگاه داده واقعی بررسی شود. با این حال، رفتار fail-open و نبود برچسب برای مسیرهای ارتقای مدیر و تغییر مجوز، نیازمند رسیدگی اولویت‌دار است.

## ۴. عملیات تغییردهنده با GET

| نام route | مسیر | اثر مشاهده‌شده |
|---|---|---|
| admin.competitions.delete | GET /admin/tournaments/{id} | لغو مسابقه، بازپرداخت برخی دارایی‌ها، حذف روابط و خود مسابقه |
| admin.notifications.read.all | GET /admin/notifications/read-all | تغییر read_at اعلان‌های مدیر جاری |

مسیر اول در صفحه مسابقات با لینک «حذف» فراخوانی می‌شود؛ تأیید جاوااسکریپت جایگزین متد امن HTTP و حفاظت مناسب نیست.

## ۵. تفاوت دامنه‌ها

- احراز مدارک: صف در admin.identify است؛ تصمیم وضعیت از فرم ویرایش کاربر اعمال می‌شود.
- اعتراض مسابقه: شکایت تا مرحله ADMIN_CHECK در فهرست تیکت عمومی مدیریت پنهان می‌ماند.
- گزارش کاربر: UserReport از گزارش دیدگاه/پست (ReportComment) جداست.
- تسویه: وضعیت موفقیت در FrozenAssets ثبت و snapshot حساب بانکی ذخیره می‌شود؛ انتقال بانکی در متد بررسی‌شده انجام نمی‌شود.
- نقش مدیر: role و users.type مستقل‌اند؛ تبدیل کاربر به ADMIN در مسیر تخصیص role رخ می‌دهد.

## ۶. محدودیت‌ها
1. route:list اجرا نشده و نام/متد resolve‌شده در runtime تأیید نشده است.
2. Permissionهای دستی/قدیمی برای ۲۶ مسیر بدون roleLabel بررسی نشده‌اند.
3. دسترسی واقعی کاربران ADMIN به مسیرها در production آزموده نشده است.
4. لینک‌های قالب با درخواست HTTP اجرا نشده‌اند.
5. وضعیت EventController و TariffController در routeهای خارج از routes/admin.php نامشخص است.
