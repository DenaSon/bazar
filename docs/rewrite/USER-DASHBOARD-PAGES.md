# فهرست صفحات و عملیات پنل کاربران آتوریت

شناسه: AT-RW-USER-PAGES-005 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
مرحله: 05 — پنل کاربران  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
مرجع تفصیلی: [USER-DASHBOARD.md](USER-DASHBOARD.md)

## ۱. مسیرهای ورود به محیط کاربر

| روش | مسیر | کنترلر/مقصد | وضعیت دسترسی مشاهده‌شده |
|---|---|---|---|
| GET | /dashboard | Dashboard\HomeController@index | احراز هویت در سازنده کنترلر |
| GET | /dashboard/tweets/{id} | Dashboard\HomeController@showTweet | احراز هویت در سازنده کنترلر |
| GET | /dashboard/suggested-users | closure در routes/web.php | auth |
| GET | /@{username} | Dashboard\UserProfileController@show | auth |
| GET | /onboarding | OnboardingController@start | auth |
| GET/POST | /onboarding/games | OnboardingController@games/storeGames | auth |
| GET | /onboarding/players | OnboardingController@players | auth |
| GET | /onboarding/done | OnboardingController@done | auth |
| GET | /chats | Frontend\ChatController@index | auth |
| GET | /chat-media/{message}/{variant} | api\ChatController@media | auth و کنترل عضویت در چت |
| GET | /private/{user_id}/{file_name} | PrivateStorageController@index | auth؛ سیاست دسترسی در مرحله 09/11 |

## ۲. گروه مسیرهای routes/dashboard.php

فایل با پیشوند /dashboard و میان‌افزارهای web، auth و Privileges بارگذاری می‌شود. مسیرهای زیر بر اساس گروه‌های تعریف‌شده در فایل خلاصه شده‌اند؛ ترتیب و route نهایی با route:list تأیید نشده است.

| دامنه | مسیرها و عملیات اصلی |
|---|---|
| وضعیت حساب و بلاک | PATCH /dashboard/status؛ GET /dashboard/block/list |
| اعلان‌ها | GET /dashboard/notifications؛ GET /dashboard/notifications/ajax؛ GET /dashboard/notifications/menu؛ GET/POST /dashboard/notifications/readAll؛ PATCH /dashboard/notifications/mark؛ POST پاسخ follow request، دعوت شرکت‌کننده و دعوت مدیر |
| کیف پول | GET /dashboard/wallet؛ GET /dashboard/checkoff؛ GET /dashboard/remove-off |
| روابط | GET /dashboard/followings و /ajax؛ POST /dashboard/followings/remove-follower |
| محرومیت مسابقه | GET /dashboard/ban-users و /ajax؛ GET /dashboard/ban-users/delete/{id} |
| سوابق مالی | GET /dashboard/payments؛ GET /dashboard/payments/walletTransactions؛ GET /dashboard/payments/checkouts؛ GET /dashboard/payments/ajax؛ POST /dashboard/payments/check؛ POST /dashboard/payments/checkAddGift؛ POST /dashboard/payments/checkopt؛ GET /dashboard/payments/cancelWithdraws |
| تنظیمات | GET /dashboard/settings؛ ANY /dashboard/settings/games؛ POST update، updateUsernameGames، identify، update-password، verify-data، verify-token و deactivateAccount؛ GET set-token/{type} |
| برنامه بازی‌ها | GET /dashboard/matches؛ GET /dashboard/matches/ajax؛ GET pending-time-offer؛ POST respond؛ POST /dashboard/matches/{competition_id} |
| تیکت‌ها | GET /dashboard/tickets؛ GET ajax؛ GET create؛ POST store؛ GET/POST/DELETE /dashboard/tickets/{ticket_id} |
| اعتراض مسابقه | GET /dashboard/complaint؛ GET ajax؛ GET /dashboard/complaint/{complaint_id}؛ POST پاسخ |
| کد تخفیف مسابقه | GET /dashboard/competitionCoupon؛ GET/POST add؛ GET ajax؛ GET /dashboard/competitionCoupon/{id} برای حذف |
| مسابقات ساخته‌شده | GET /dashboard/tournaments؛ GET ajax؛ GET /dashboard/tournaments/{id} برای ویرایش؛ POST همان مسیر برای عملیات؛ POST /dashboard/tournaments/{competition_id}/announcement و /terms؛ POST prepay و store |
| مسابقات شرکت‌کرده | GET /dashboard/tournaments/plays و ajax؛ GET /dashboard/tournaments/cansel/{id} برای انصراف |
| موارد دنبال‌شده/ذخیره‌شده | GET /dashboard/tournaments/followings؛ GET blogs؛ GET ajax، ajax/blogs و ajax/posts |
| طرح Pro | GET /dashboard/pro |
| خروج | GET /dashboard/logout |
| درخواست تسویه route-bound | GET /dashboard/checkout/request/{user} |

گروه /dashboard/tournaments در فایل، middleware اضافه auth و check.system.status دارد. فقط ۵ تعریف مسیر در فایل roleLabel دارند؛ ارجاع به SEC-002 مرحله 03.

## ۳. مسیرهای تعامل عمومی متصل به نشست کاربر

| دامنه | مسیرها | عملیات |
|---|---|---|
| پرداخت | /api/pay و /api/pay/{order_id}/complete | آغاز و تکمیل مجدد پرداخت |
| ذخیره و تعامل | /api/save، /api/vote، /api/rate، /api/toggleLike، /api/toggleDislike، /api/toggleFollow، /api/unfollow، /api/repost | ذخیره، رأی، امتیاز، لایک، دنبال‌کردن و بازنشر |
| امتیاز مسابقه | GET /api/competition-rating/pending؛ POST /api/competition-rating | خواندن مسابقه در انتظار امتیاز و ثبت امتیاز |
| پیام‌رسان | /api/chat/list، sendMessage، fetchMessages، deleteMessage، seenMessage، archive، create/{id} | فهرست، ارسال، دریافت، حذف، دیده‌شدن، آرشیو و ایجاد چت |
| گزارش | /api/reportcomment | گزارش دیدگاه |
| پروفایل | /u/{username} و /u/{id}/action | پروفایل عمومی و عملیات پست/دیوار؛ جزئیات در مرحله 04 و سند اجتماعی |

نکته: همه endpointهای بالا از نظر متد HTTP، احراز هویت، مالکیت و مجوز در این مرحله تست عملیاتی نشده‌اند. برای جزئیات کنترل دسترسی به مرحله 03 و 11 رجوع شود.

## ۴. تفاوت دامنه‌های مشابه

| نام در رابط | موجودیت/دامنه واقعی | توضیح |
|---|---|---|
| بلاک کاربران | Block | مسدودسازی شخصی دوطرفه در تجربه اجتماعی |
| محرومیت کاربران | CompetitionBan | محدودیت شرکت در مسابقه، با creator_id |
| اعتراض | Complaint | پرونده اختلاف درباره بازی/نتیجه مسابقه |
| تیکت | Ticket | درخواست عمومی پشتیبانی؛ تیکت‌های متصل به Complaint از فهرست عادی جدا می‌شوند |
| موارد ذخیره‌شده | Like/save relationship | پست‌های ذخیره‌شده؛ معادل دنبال‌کردن وبلاگ/نویسنده نیست |
| پروفایل /@username | پروفایل داخلی احراز‌شده | با پروفایل عمومی /u/{username} فرق دارد |
| مسابقات من | مدیریت/مالکیت مسابقه | مسابقات ساخته‌شده یا مدیریت‌شده |
| مسابقات شرکت‌کرده | مشارکت | مسابقاتی که کاربر به‌عنوان شرکت‌کننده در آن‌ها عضو است |

## ۵. صفحات و قالب‌های شاخص

- داشبورد: frontend/dashboard/dashboard.blade.php
- تنظیمات: frontend/dashboard/settings.blade.php
- پروفایل داخلی: frontend/dashboard/user-profile.blade.php
- خوراک: frontend/dashboard/partials/posts-feed.blade.php
- جزئیات پست: frontend/dashboard/tweet.blade.php
- فهرست مسابقات من: frontend/dashboard/myCompetitions.blade.php
- ایجاد مسابقه: frontend/dashboard/create-tournament-new.blade.php و create-tournament.blade.php
- ویرایش/پیش‌نویس مسابقه: edit-tournament.blade.php و draft-tournament.blade.php
- مدیریت مسابقه: frontend/dashboard/manage-tournament/*
- مشارکت‌ها: frontend/dashboard/history-game.blade.php
- برنامه بازی‌ها: frontend/dashboard/myMatches.blade.php
- جوایز: frontend/dashboard/awards.blade.php
- اعلان‌ها: frontend/dashboard/notifications.blade.php
- کیف پول: frontend/dashboard/wallet.blade.php
- سوابق مالی: frontend/dashboard/financial-records.blade.php و partialهای مرتبط
- تیکت: frontend/dashboard/tickets.blade.php و ticket.blade.php
- اعتراض: frontend/dashboard/Complaint/*
- پیام‌رسان: frontend/chats.blade.php و پنل شناور در dashboard/layouts/master.blade.php
- بلاک: frontend/dashboard/blockLists.blade.php
- محرومیت مسابقه: frontend/dashboard/ban-users.blade.php
- طرح Pro و تخفیف: frontend/dashboard/pro.blade.php و CompetitionDiscount/*

## ۶. نکات بررسی مسیر
1. route:list اجرا نشده؛ مسیرهای تکراری/ترتیب ثبت/route cache در runtime تأیید نشده‌اند.
2. /dashboard/tournament یک route مجزا از /dashboard است و در تعریف route احراز هویت ندارد؛ وضعیت استفاده آن باز است.
3. route آرشیو چت به archiveAction متصل است؛ متد در ChatController بررسی‌شده یافت نشد.
4. چند عملیات تغییردهنده با GET تعریف شده‌اند؛ فهرست و ریسک در USER-DASHBOARD.md و OPEN-QUESTIONS.md آمده است.
5. این فهرست از کد مرجع استخراج شده و دسترسی واقعی در محیط production را اثبات نمی‌کند.
