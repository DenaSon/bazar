# پیوست ردیابی — اعلان‌های مسیر و کانال

AT-RW-TRC-ROUTES-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع: [TRACEABILITY.md](../TRACEABILITY.md)، [SRS.md](../SRS.md)، [SOURCE-INVENTORY.md](../SOURCE-INVENTORY.md) §4؛ کد ثابت 0a262abae578a272d10572332393ee8e72bf4a49.

هر ردیف دقیقاً یک اعلان موجودی است؛ مسیر نسبی، نه URL کامل. شمارش static، بدون route:list؛ macro، گروه، route تکراری و any/match ممکن است چند مسیر runtime ایجاد کنند. خط پیوند به کد مرجع است. FR مرتبط، پیوند تحلیلی (نه اثبات پیاده‌سازی همه FR یا یکسانی endpoint مقصد) است. برای dispatcher چند FR نامزد است؛ فرمان‌های خرد جدا در پیوست عملیات و مرحله backlog باید تطبیق یابند. وضعیت «نامزد حفظ»، «بازطراحی»، «بررسی»، «مشروط» یا «بررسی خارج از محصول» تصمیم قطعی نیست. هیچ URL نگهداری/تستی به عنوان قرارداد عمومی مقصد تصویب نمی‌شود. مجوز و محیط انتشار همگی در انتظار تصمیم، با NFR-001…005 و NFR-019 در موارد مرتبط.

## routes/web.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-WEB-041 | [41](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L41) | `AUTH::ROUTES macro` | FR-006، FR-008، FR-010 | بازطراحی | Auth macro؛ مسیرهای تولیدشده مستقل شمارش نشده |
| RT-WEB-043 | [43](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L43) | `GET /refresh-captcha` | FR-008 | بازطراحی | کپچا |
| RT-WEB-046 | [46](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L46) | `GET /dev-login/{id}` | FR-129 | بررسی خارج از محصول | ابزار توسعه/آزمایشی؛ تصمیم صریح درباره عدم انتشار |
| RT-WEB-052 | [52](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L52) | `GET test` | FR-129 | بررسی خارج از محصول | ابزار توسعه/آزمایشی؛ تصمیم صریح درباره عدم انتشار |
| RT-WEB-175 | [175](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L175) | `GET /ca` | FR-129، FR-123، FR-134 | بازطراحی عملیاتی | ابزار نگهداری؛ SEC-006؛ حفظ URL عمومی پیشنهاد نمی‌شود |
| RT-WEB-206 | [206](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L206) | `GET /sync-route` | FR-129، FR-123، FR-134 | بازطراحی عملیاتی | ابزار نگهداری؛ SEC-006؛ حفظ URL عمومی پیشنهاد نمی‌شود |
| RT-WEB-211 | [211](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L211) | `GET /test-email` | FR-129 | بررسی خارج از محصول | ابزار توسعه/آزمایشی؛ تصمیم صریح درباره عدم انتشار |
| RT-WEB-221 | [221](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L221) | `GET /run-schedule` | FR-129، FR-123، FR-134 | بازطراحی عملیاتی | ابزار نگهداری؛ SEC-006؛ حفظ URL عمومی پیشنهاد نمی‌شود |
| RT-WEB-229 | [229](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L229) | `GET /mm` | FR-129، FR-123، FR-134 | بازطراحی عملیاتی | ابزار نگهداری؛ SEC-006؛ حفظ URL عمومی پیشنهاد نمی‌شود |
| RT-WEB-233 | [233](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L233) | `GET /crq/{any?}` | FR-129، FR-123، FR-134 | بازطراحی عملیاتی | ابزار نگهداری؛ SEC-006؛ حفظ URL عمومی پیشنهاد نمی‌شود |
| RT-WEB-248 | [248](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L248) | `GET /VerifyToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-252 | [252](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L252) | `POST /ConfirmToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-256 | [256](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L256) | `POST /WithToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-257 | [257](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L257) | `GET /WithToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-262 | [262](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L262) | `GET /SendToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-265 | [265](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L265) | `POST /SendToken` | FR-007 | بازطراحی | OTP |
| RT-WEB-269 | [269](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L269) | `GET /user-suggestions` | FR-013 | نامزد حفظ | پیشنهاد کاربر |
| RT-WEB-271 | [271](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L271) | `VIEW /moderators` | FR-005، FR-077 | بازطراحی | تعریف تکراری moderators؛ تعیین مسیر مرجع |
| RT-WEB-275 | [275](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L275) | `GET /` | FR-001 | نامزد حفظ | خانه |
| RT-WEB-277 | [277](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L277) | `GET /dashboard` | FR-019 | نامزد حفظ | خوراک/داشبورد |
| RT-WEB-279 | [279](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L279) | `GET /` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-280 | [280](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L280) | `POST /username` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-281 | [281](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L281) | `POST /name` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-282 | [282](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L282) | `POST /avatar` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-283 | [283](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L283) | `POST /complete` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-284 | [284](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L284) | `POST /skip` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-285 | [285](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L285) | `GET /username/check` | FR-012 | بازطراحی | wizard؛ SEC-001 |
| RT-WEB-287 | [287](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L287) | `GET /dashboard/tournament` | FR-046، FR-047 | بررسی | مسیر قدیمی؛ رفتار/نیاز نگهداری باز |
| RT-WEB-327 | [327](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L327) | `GET /dashboard/tweets/{id}` | FR-019، FR-022 | نامزد حفظ | جزئیات پست |
| RT-WEB-328 | [328](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L328) | `GET /dashboard/suggested-users/` | FR-013 | نامزد حفظ | پیشنهاد کاربر |
| RT-WEB-434 | [434](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L434) | `GET /` | FR-013 | نامزد حفظ | onboarding |
| RT-WEB-435 | [435](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L435) | `GET /games` | FR-013 | نامزد حفظ | onboarding |
| RT-WEB-436 | [436](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L436) | `POST /games` | FR-013 | نامزد حفظ | onboarding |
| RT-WEB-437 | [437](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L437) | `GET /players` | FR-013 | نامزد حفظ | onboarding |
| RT-WEB-438 | [438](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L438) | `GET /done` | FR-013 | نامزد حفظ | onboarding |
| RT-WEB-444 | [444](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L444) | `GET /category/{slug}` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-445 | [445](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L445) | `GET /` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-446 | [446](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L446) | `POST /` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-447 | [447](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L447) | `GET /create` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-448 | [448](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L448) | `POST /create` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-449 | [449](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L449) | `GET /{slug}` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-454 | [454](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L454) | `GET /` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-455 | [455](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L455) | `POST /` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-456 | [456](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L456) | `GET /{slug}` | FR-118 | نامزد حفظ | FAQ/قوانین |
| RT-WEB-462 | [462](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L462) | `GET /` | FR-036 | نامزد حفظ | فهرست رقابت |
| RT-WEB-463 | [463](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L463) | `POST /` | FR-036 | نامزد حفظ | فهرست رقابت |
| RT-WEB-468 | [468](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L468) | `GET /` | FR-073 | نامزد حفظ | رتبه |
| RT-WEB-469 | [469](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L469) | `POST /` | FR-073 | نامزد حفظ | رتبه |
| RT-WEB-473 | [473](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L473) | `GET /` | FR-005، FR-077 | بازطراحی | تعریف تکراری moderators؛ تعیین مسیر مرجع |
| RT-WEB-474 | [474](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L474) | `POST /` | FR-005، FR-077 | بازطراحی | تعریف تکراری moderators؛ تعیین مسیر مرجع |
| RT-WEB-481 | [481](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L481) | `GET /` | FR-037 | بازطراحی | جزئیات/redirect؛ حفظ لینک تصمیم باز |
| RT-WEB-491 | [491](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L491) | `GET /iframe` | FR-038 | نامزد حفظ | iframe |
| RT-WEB-494 | [494](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L494) | `POST /action` | FR-037، FR-039، FR-048، FR-049، FR-050، FR-051، FR-052، FR-053، FR-057، FR-066، FR-068، FR-069، FR-070، FR-078 | بازطراحی | dispatcher؛ قرارداد action و مجوز؛ تطبیق خرد لازم |
| RT-WEB-495 | [495](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L495) | `POST /platform-id-check` | FR-035، FR-048 | نامزد حفظ | شناسه پلتفرم |
| RT-WEB-499 | [499](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L499) | `GET /at{id}` | FR-037 | بازطراحی | جزئیات/redirect؛ حفظ لینک تصمیم باز |
| RT-WEB-504 | [504](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L504) | `GET /` | FR-037 | بازطراحی | جزئیات/redirect؛ حفظ لینک تصمیم باز |
| RT-WEB-511 | [511](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L511) | `GET /{slug}` | FR-033، FR-073 | نامزد حفظ | بازی و بازیکنان |
| RT-WEB-512 | [512](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L512) | `GET /{slug}/players` | FR-033، FR-073 | نامزد حفظ | بازی و بازیکنان |
| RT-WEB-516 | [516](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L516) | `GET /` | FR-003 | نامزد حفظ | جست‌وجو |
| RT-WEB-521 | [521](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L521) | `GET /{slug}` | FR-003 | نامزد حفظ | جست‌وجو |
| RT-WEB-526 | [526](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L526) | `GET /{slug}` | FR-115 | نامزد حفظ | تگ وبلاگ |
| RT-WEB-533 | [533](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L533) | `GET /{username}` | FR-014 | بازطراحی | پروفایل عمومی/داخلی |
| RT-WEB-534 | [534](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L534) | `POST /{id}/action` | FR-020، FR-021، FR-022، FR-023، FR-106 | بازطراحی | dispatcher پروفایل |
| RT-WEB-536 | [536](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L536) | `GET block/{user}` | FR-025 | بازطراحی | تغییر وضعیت با GET؛ قرارداد مقصد باز |
| RT-WEB-537 | [537](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L537) | `GET unblock/{user}` | FR-025 | بازطراحی | تغییر وضعیت با GET؛ قرارداد مقصد باز |
| RT-WEB-543 | [543](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L543) | `GET /` | FR-115 | نامزد حفظ | وبلاگ |
| RT-WEB-544 | [544](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L544) | `GET /videos` | FR-115 | نامزد حفظ | وبلاگ |
| RT-WEB-545 | [545](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L545) | `GET /{slug}/comments` | FR-116 | بازطراحی | دیدگاه و حذف با GET |
| RT-WEB-546 | [546](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L546) | `GET /delete/{commentId}` | FR-116 | بازطراحی | دیدگاه و حذف با GET |
| RT-WEB-548 | [548](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L548) | `POST /{slug}/comments` | FR-116 | بازطراحی | دیدگاه و حذف با GET |
| RT-WEB-549 | [549](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L549) | `GET /{slug}` | FR-115 | نامزد حفظ | وبلاگ |
| RT-WEB-550 | [550](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L550) | `GET /category/{slug}` | FR-115 | نامزد حفظ | وبلاگ |
| RT-WEB-555 | [555](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L555) | `ANY /callback/{payment_id}` | FR-091 | بازطراحی | callback مالی |
| RT-WEB-560 | [560](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L560) | `GET /confirm` | FR-007، FR-008 | بازطراحی | تأیید ورود |
| RT-WEB-562 | [562](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L562) | `POST /confirm` | FR-007، FR-008 | بازطراحی | تأیید ورود |
| RT-WEB-564 | [564](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L564) | `ANY /google` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-565 | [565](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L565) | `ANY /google/callback` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-567 | [567](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L567) | `ANY /facebook` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-568 | [568](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L568) | `ANY /facebook/callback` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-570 | [570](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L570) | `ANY /discord` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-571 | [571](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L571) | `ANY /discord/callback` | FR-009 | مشروط | provider فعال نامعلوم |
| RT-WEB-578 | [578](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L578) | `GET /private/{user_id}/{file_name}` | FR-132 | بازطراحی | فایل خصوصی |
| RT-WEB-579 | [579](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L579) | `GET /chat-media/{message}/{variant}` | FR-029، FR-132 | بازطراحی | رسانه چت |
| RT-WEB-580 | [580](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L580) | `GET /chats` | FR-028 | نامزد حفظ | چت |
| RT-WEB-587 | [587](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L587) | `ANY /` | FR-087، FR-088، FR-089، FR-090، FR-091 | بازطراحی | درخواست و تلاش مجدد پرداخت |
| RT-WEB-590 | [590](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L590) | `ANY /complete` | FR-087، FR-088، FR-089، FR-090، FR-091 | بازطراحی | درخواست و تلاش مجدد پرداخت |
| RT-WEB-595 | [595](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L595) | `ANY /reportcomment` | FR-106، FR-116 | نامزد حفظ | گزارش دیدگاه |
| RT-WEB-605 | [605](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L605) | `ANY /save` | FR-027 | نامزد حفظ | ذخیره |
| RT-WEB-606 | [606](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L606) | `ANY /vote` | FR-026 | نامزد حفظ | واکنش و رأی |
| RT-WEB-607 | [607](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L607) | `ANY /rate` | FR-026 | نامزد حفظ | واکنش و رأی |
| RT-WEB-608 | [608](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L608) | `GET /competition-rating/pending` | FR-026، FR-039 | نامزد حفظ | امتیاز رقابت |
| RT-WEB-609 | [609](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L609) | `POST /competition-rating` | FR-026، FR-039 | نامزد حفظ | امتیاز رقابت |
| RT-WEB-610 | [610](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L610) | `ANY /toggleLike` | FR-026 | نامزد حفظ | واکنش و رأی |
| RT-WEB-611 | [611](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L611) | `ANY /toggleDislike` | FR-026 | نامزد حفظ | واکنش و رأی |
| RT-WEB-612 | [612](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L612) | `ANY /toggleFollow` | FR-024، FR-027 | نامزد حفظ | دنبال‌کردن |
| RT-WEB-613 | [613](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L613) | `ANY /unfollow` | FR-024، FR-027 | نامزد حفظ | دنبال‌کردن |
| RT-WEB-614 | [614](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L614) | `POST /repost` | FR-022 | نامزد حفظ | بازنشر |
| RT-WEB-618 | [618](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L618) | `ANY /list` | FR-028 | نامزد حفظ | چت |
| RT-WEB-619 | [619](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L619) | `ANY /sendMessage` | FR-029 | نامزد حفظ | پیام |
| RT-WEB-620 | [620](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L620) | `ANY /fetchMessages` | FR-029 | نامزد حفظ | پیام |
| RT-WEB-621 | [621](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L621) | `ANY /deleteMessage` | FR-030 | نامزد حفظ | حذف/خواندن |
| RT-WEB-622 | [622](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L622) | `ANY /seenMessage` | FR-030 | نامزد حفظ | حذف/خواندن |
| RT-WEB-623 | [623](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L623) | `ANY /archive` | FR-032 | بررسی | archiveAction؛ متد/قرارداد تأیید نشده |
| RT-WEB-624 | [624](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L624) | `ANY /create/{id}` | FR-028 | نامزد حفظ | چت |
| RT-WEB-630 | [630](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L630) | `GET /participate` | FR-048 | نامزد حفظ | مشارکت |
| RT-WEB-635 | [635](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L635) | `GET /about-us` | FR-004 | نامزد حفظ | صفحات معرفی |
| RT-WEB-636 | [636](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L636) | `GET /contact-us` | FR-004 | نامزد حفظ | صفحات معرفی |
| RT-WEB-637 | [637](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L637) | `GET /tariffs` | FR-004، FR-097 | نامزد حفظ | تعرفه |
| RT-WEB-638 | [638](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L638) | `GET /@{username}` | FR-014 | بازطراحی | پروفایل عمومی/داخلی |
| RT-WEB-640 | [640](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L640) | `GET /{slug}` | FR-118، FR-004 | نامزد حفظ | CMS |
| RT-WEB-642 | [642](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/web.php#L642) | `GET r/{code}` | FR-005 | نامزد حفظ | لینک کوتاه |

## routes/dashboard.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-DASHBOARD-022 | [22](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L22) | `GET /checkout/request/{user}` | FR-083، FR-084 | بررسی | مسیر قدیمی تسویه؛ FIN-WF-012 |
| RT-DASHBOARD-024 | [24](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L24) | `PATCH /status` | FR-015 | نامزد حفظ | وضعیت حساب |
| RT-DASHBOARD-025 | [25](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L25) | `GET /block/list` | FR-025 | نامزد حفظ | بلاک |
| RT-DASHBOARD-028 | [28](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L28) | `GET /` | FR-075، FR-076 | نامزد حفظ | مدال/جوایز |
| RT-DASHBOARD-029 | [29](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L29) | `GET /ajax` | FR-075، FR-076 | نامزد حفظ | مدال/جوایز |
| RT-DASHBOARD-033 | [33](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L33) | `GET /` | FR-111 | نامزد حفظ | اعلان |
| RT-DASHBOARD-034 | [34](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L34) | `MATCH /readAll` | FR-111 | نامزد حفظ | اعلان |
| RT-DASHBOARD-035 | [35](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L35) | `GET /ajax` | FR-111 | نامزد حفظ | اعلان |
| RT-DASHBOARD-036 | [36](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L36) | `GET /menu` | FR-111 | نامزد حفظ | اعلان |
| RT-DASHBOARD-038 | [38](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L38) | `PATCH /mark` | FR-111 | نامزد حفظ | اعلان |
| RT-DASHBOARD-039 | [39](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L39) | `POST /followRequestResponse` | FR-024، FR-112 | نامزد حفظ | پاسخ follow |
| RT-DASHBOARD-040 | [40](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L40) | `POST /inviteResponse` | FR-050، FR-112 | بازطراحی | پاسخ دعوت/شرایط |
| RT-DASHBOARD-041 | [41](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L41) | `POST /adminInviteResponse` | FR-055، FR-112 | نامزد حفظ | پاسخ دعوت مدیر |
| RT-DASHBOARD-044 | [44](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L44) | `GET /wallet` | FR-081 | نامزد حفظ | کیف پول |
| RT-DASHBOARD-046 | [46](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L46) | `GET /checkoff` | FR-083، FR-084 | بررسی | checkoff قدیمی؛ تطبیق با برداشت جدید |
| RT-DASHBOARD-048 | [48](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L48) | `GET /remove-off` | FR-083، FR-084 | بررسی | checkoff قدیمی؛ تطبیق با برداشت جدید |
| RT-DASHBOARD-051 | [51](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L51) | `GET /` | FR-024 | نامزد حفظ | روابط |
| RT-DASHBOARD-052 | [52](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L52) | `GET /ajax` | FR-024 | نامزد حفظ | روابط |
| RT-DASHBOARD-053 | [53](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L53) | `POST /remove-follower` | FR-024 | نامزد حفظ | روابط |
| RT-DASHBOARD-058 | [58](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L58) | `GET /` | FR-052 | بازطراحی | محرومیت و GET تغییر وضعیت |
| RT-DASHBOARD-059 | [59](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L59) | `GET /delete/{id}` | FR-052 | بازطراحی | محرومیت و GET تغییر وضعیت |
| RT-DASHBOARD-060 | [60](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L60) | `GET /ajax` | FR-052 | بازطراحی | محرومیت و GET تغییر وضعیت |
| RT-DASHBOARD-067 | [67](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L67) | `GET /` | FR-081 | نامزد حفظ | سوابق مالی |
| RT-DASHBOARD-068 | [68](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L68) | `GET /walletTransactions` | FR-081 | نامزد حفظ | سوابق مالی |
| RT-DASHBOARD-070 | [70](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L70) | `GET /checkouts` | FR-081 | نامزد حفظ | سوابق مالی |
| RT-DASHBOARD-073 | [73](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L73) | `GET /ajax` | FR-081 | نامزد حفظ | سوابق مالی |
| RT-DASHBOARD-076 | [76](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L76) | `POST /check` | FR-083 | بازطراحی | برداشت |
| RT-DASHBOARD-077 | [77](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L77) | `POST /checkAddGift` | FR-085 | بازطراحی | هدیه |
| RT-DASHBOARD-078 | [78](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L78) | `POST /checkopt` | FR-083، FR-085 | بازطراحی | OTP عملیات مالی |
| RT-DASHBOARD-079 | [79](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L79) | `GET /cancelWithdraws` | FR-084 | بازطراحی | لغو برداشت |
| RT-DASHBOARD-084 | [84](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L84) | `GET /` | FR-015، FR-016 | نامزد حفظ | تنظیمات |
| RT-DASHBOARD-085 | [85](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L85) | `ANY /games` | FR-016، FR-035 | نامزد حفظ | شناسه بازی |
| RT-DASHBOARD-086 | [86](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L86) | `POST /update` | FR-015، FR-016 | نامزد حفظ | تنظیمات |
| RT-DASHBOARD-087 | [87](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L87) | `POST /updateUsernameGames` | FR-016، FR-035 | نامزد حفظ | شناسه بازی |
| RT-DASHBOARD-088 | [88](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L88) | `POST /identify` | FR-017 | بازطراحی | احراز |
| RT-DASHBOARD-089 | [89](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L89) | `POST /update-password` | FR-010، FR-015 | بازطراحی | رمز |
| RT-DASHBOARD-090 | [90](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L90) | `POST /verify-data` | FR-010، FR-015، FR-007 | بازطراحی | تأیید داده |
| RT-DASHBOARD-091 | [91](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L91) | `GET /set-token/{type}` | FR-010، FR-015، FR-007 | بازطراحی | تأیید داده |
| RT-DASHBOARD-092 | [92](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L92) | `POST /verify-token` | FR-010، FR-015، FR-007 | بازطراحی | تأیید داده |
| RT-DASHBOARD-093 | [93](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L93) | `POST /deactivateAccount` | FR-018 | بازطراحی | حذف/غیرفعال |
| RT-DASHBOARD-100 | [100](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L100) | `GET /` | FR-066 | نامزد حفظ | بازی‌ها |
| RT-DASHBOARD-103 | [103](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L103) | `GET /ajax` | FR-066 | نامزد حفظ | بازی‌ها |
| RT-DASHBOARD-104 | [104](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L104) | `GET /pending-time-offer` | FR-068، FR-071 | نامزد حفظ | پیشنهاد زمان |
| RT-DASHBOARD-105 | [105](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L105) | `POST /respond` | FR-068، FR-069، FR-078 | بازطراحی | پاسخ و شکایت |
| RT-DASHBOARD-106 | [106](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L106) | `POST /{competition_id}` | FR-066، FR-067، FR-068، FR-069، FR-070، FR-072 | بازطراحی | dispatcher بازی؛ تطبیق عمل خرد |
| RT-DASHBOARD-112 | [112](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L112) | `GET /` | FR-102 | نامزد حفظ | تیکت |
| RT-DASHBOARD-113 | [113](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L113) | `GET /ajax` | FR-102 | نامزد حفظ | تیکت |
| RT-DASHBOARD-114 | [114](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L114) | `GET /create` | FR-102 | نامزد حفظ | تیکت |
| RT-DASHBOARD-115 | [115](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L115) | `POST /store` | FR-102 | نامزد حفظ | تیکت |
| RT-DASHBOARD-116 | [116](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L116) | `GET /{ticket_id}` | FR-102 | نامزد حفظ | تیکت |
| RT-DASHBOARD-117 | [117](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L117) | `DELETE /{ticket_id}` | FR-104 | بازطراحی | حذف طبق retention |
| RT-DASHBOARD-118 | [118](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L118) | `POST /{ticket_id}` | FR-103 | بازطراحی | پاسخ و فایل |
| RT-DASHBOARD-122 | [122](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L122) | `GET /` | FR-078، FR-079، FR-080 | بازطراحی | شکایت |
| RT-DASHBOARD-124 | [124](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L124) | `GET /ajax` | FR-078، FR-079، FR-080 | بازطراحی | شکایت |
| RT-DASHBOARD-125 | [125](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L125) | `GET /{complaint_id}` | FR-078، FR-079، FR-080 | بازطراحی | شکایت |
| RT-DASHBOARD-127 | [127](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L127) | `POST /{complaint_id}` | FR-078، FR-079، FR-080 | بازطراحی | شکایت |
| RT-DASHBOARD-132 | [132](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L132) | `GET /` | FR-101 | بازطراحی | تخفیف رقابت |
| RT-DASHBOARD-133 | [133](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L133) | `GET /add` | FR-101 | بازطراحی | تخفیف رقابت |
| RT-DASHBOARD-134 | [134](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L134) | `POST /add` | FR-101 | بازطراحی | تخفیف رقابت |
| RT-DASHBOARD-135 | [135](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L135) | `GET /ajax` | FR-101 | بازطراحی | تخفیف رقابت |
| RT-DASHBOARD-136 | [136](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L136) | `GET /{id}` | FR-101 | بازطراحی | تخفیف رقابت |
| RT-DASHBOARD-147 | [147](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L147) | `GET /` | FR-046 | نامزد حفظ | رقابت من |
| RT-DASHBOARD-148 | [148](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L148) | `GET /cansel/{id}` | FR-053، FR-095 | بازطراحی | انصراف |
| RT-DASHBOARD-152 | [152](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L152) | `GET /ajax` | FR-046 | نامزد حفظ | رقابت من |
| RT-DASHBOARD-154 | [154](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L154) | `GET /` | FR-054 | نامزد حفظ | سوابق مشارکت |
| RT-DASHBOARD-155 | [155](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L155) | `GET /ajax` | FR-054 | نامزد حفظ | سوابق مشارکت |
| RT-DASHBOARD-158 | [158](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L158) | `GET /` | FR-027 | نامزد حفظ | موارد ذخیره |
| RT-DASHBOARD-159 | [159](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L159) | `GET /blogs` | FR-027 | نامزد حفظ | موارد ذخیره |
| RT-DASHBOARD-160 | [160](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L160) | `GET /ajax` | FR-027 | نامزد حفظ | موارد ذخیره |
| RT-DASHBOARD-161 | [161](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L161) | `GET /ajax/blogs` | FR-027 | نامزد حفظ | موارد ذخیره |
| RT-DASHBOARD-162 | [162](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L162) | `GET /ajax/posts` | FR-027 | نامزد حفظ | موارد ذخیره |
| RT-DASHBOARD-164 | [164](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L164) | `GET /create` | FR-040، FR-041، FR-059 | نامزد حفظ | فرم ایجاد |
| RT-DASHBOARD-165 | [165](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L165) | `GET /create/{type}` | FR-040، FR-041، FR-059 | نامزد حفظ | فرم ایجاد |
| RT-DASHBOARD-166 | [166](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L166) | `GET /ajaxForm` | FR-040، FR-041، FR-059 | نامزد حفظ | فرم ایجاد |
| RT-DASHBOARD-167 | [167](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L167) | `POST /prepay` | FR-042، FR-092 | بازطراحی | پیش‌پرداخت |
| RT-DASHBOARD-168 | [168](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L168) | `POST /store` | FR-041، FR-042، FR-043 | بازطراحی | ذخیره/انتشار |
| RT-DASHBOARD-169 | [169](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L169) | `POST /announcement` | FR-046، FR-058، FR-112 | نامزد حفظ | اعلان/قانون |
| RT-DASHBOARD-170 | [170](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L170) | `POST /terms` | FR-046، FR-058، FR-112 | نامزد حفظ | اعلان/قانون |
| RT-DASHBOARD-172 | [172](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L172) | `GET /` | FR-044، FR-046 | بازطراحی | ویرایش |
| RT-DASHBOARD-175 | [175](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L175) | `POST /` | FR-044، FR-045، FR-046، FR-050، FR-051، FR-052، FR-055، FR-056، FR-057، FR-058، FR-060، FR-061، FR-062، FR-063، FR-064، FR-065، FR-067، FR-070، FR-076، FR-094، FR-095 | بازطراحی | dispatcher مدیریت رقابت؛ نیازمند inventory فرمان |
| RT-DASHBOARD-179 | [179](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L179) | `GET /pro` | FR-097، FR-098، FR-099 | نامزد حفظ | Pro |
| RT-DASHBOARD-182 | [182](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/dashboard.php#L182) | `GET /logout` | FR-010 | بازطراحی | خروج |

## routes/admin.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-ADMIN-033 | [33](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L33) | `GET /` | FR-121 | نامزد حفظ | داشبورد |
| RT-ADMIN-035 | [35](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L35) | `POST /optimize` | FR-129 | بازطراحی عملیاتی | بهینه‌سازی؛ مجوز |
| RT-ADMIN-036 | [36](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L36) | `POST /icons` | FR-119 | بررسی | فهرست آیکن، جزئیات UI نه الزام مستقل |
| RT-ADMIN-038 | [38](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L38) | `GET /` | FR-126، FR-127 | نامزد حفظ | بازدید |
| RT-ADMIN-043 | [43](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L43) | `GET /home` | FR-121 | نامزد حفظ | داشبورد |
| RT-ADMIN-047 | [47](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L47) | `GET /financial` | FR-081، FR-082، FR-086 | بازطراحی | سوابق مالی |
| RT-ADMIN-051 | [51](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L51) | `GET /frozenAssets` | FR-081، FR-082، FR-086 | بازطراحی | سوابق مالی |
| RT-ADMIN-055 | [55](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L55) | `GET /wallTransactions` | FR-081، FR-082، FR-086 | بازطراحی | سوابق مالی |
| RT-ADMIN-060 | [60](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L60) | `GET /income` | FR-096، FR-127 | بازطراحی | درآمد |
| RT-ADMIN-066 | [66](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L66) | `GET /` | FR-108 | نامزد حفظ | واژه ممنوع |
| RT-ADMIN-070 | [70](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L70) | `POST /` | FR-108 | نامزد حفظ | واژه ممنوع |
| RT-ADMIN-074 | [74](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L74) | `POST /destroy/{badWord}` | FR-108 | نامزد حفظ | واژه ممنوع |
| RT-ADMIN-079 | [79](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L79) | `GET /` | FR-084، FR-086 | بازطراحی | تسویه |
| RT-ADMIN-083 | [83](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L83) | `POST /action` | FR-084، FR-086 | بازطراحی | تسویه |
| RT-ADMIN-088 | [88](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L88) | `GET /` | FR-111 | بازطراحی | صندوق اعلان |
| RT-ADMIN-091 | [91](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L91) | `POST /add` | FR-114 | بازطراحی | ارسال سراسری |
| RT-ADMIN-093 | [93](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L93) | `GET /read-all` | FR-111 | بازطراحی | صندوق اعلان |
| RT-ADMIN-096 | [96](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L96) | `GET /add` | FR-114 | بازطراحی | ارسال سراسری |
| RT-ADMIN-097 | [97](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L97) | `POST /read` | FR-111 | بازطراحی | صندوق اعلان |
| RT-ADMIN-101 | [101](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L101) | `GET /` | FR-110 | بازطراحی | صف احراز |
| RT-ADMIN-105 | [105](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L105) | `GET /` | FR-107، FR-106 | بازطراحی | نظارت محتوا |
| RT-ADMIN-108 | [108](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L108) | `POST /action` | FR-107، FR-106 | بازطراحی | نظارت محتوا |
| RT-ADMIN-111 | [111](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L111) | `GET /reports` | FR-107، FR-106 | بازطراحی | نظارت محتوا |
| RT-ADMIN-116 | [116](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L116) | `GET /` | FR-097، FR-099 | بازطراحی | تعرفه |
| RT-ADMIN-119 | [119](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L119) | `POST /store` | FR-097، FR-099 | بازطراحی | تعرفه |
| RT-ADMIN-121 | [121](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L121) | `DELETE /destroy/{id}` | FR-097، FR-099 | بازطراحی | تعرفه |
| RT-ADMIN-123 | [123](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L123) | `GET /edit/{plan}` | FR-097، FR-099 | بازطراحی | تعرفه |
| RT-ADMIN-127 | [127](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L127) | `PATCH /update/{plan}` | FR-097، FR-099 | بازطراحی | تعرفه |
| RT-ADMIN-132 | [132](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L132) | `GET /` | FR-100 | نامزد حفظ | تخفیف |
| RT-ADMIN-134 | [134](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L134) | `POST /store` | FR-100 | نامزد حفظ | تخفیف |
| RT-ADMIN-136 | [136](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L136) | `DELETE /destroy/{id}` | FR-100 | نامزد حفظ | تخفیف |
| RT-ADMIN-138 | [138](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L138) | `GET /edit/{plan}` | FR-100 | نامزد حفظ | تخفیف |
| RT-ADMIN-141 | [141](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L141) | `PATCH /update/{plan}` | FR-100 | نامزد حفظ | تخفیف |
| RT-ADMIN-144 | [144](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L144) | `GET /` | FR-122، FR-110، FR-109، FR-086، FR-123 | بازطراحی | کاربر؛ تغییر نقش/مالی/مدارک؛ SEC-002 |
| RT-ADMIN-147 | [147](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L147) | `POST /{id}/delete` | FR-122، FR-110، FR-109، FR-086، FR-123 | بازطراحی | کاربر؛ تغییر نقش/مالی/مدارک؛ SEC-002 |
| RT-ADMIN-150 | [150](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L150) | `GET /{id}/edit` | FR-122، FR-110، FR-109، FR-086، FR-123 | بازطراحی | کاربر؛ تغییر نقش/مالی/مدارک؛ SEC-002 |
| RT-ADMIN-153 | [153](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L153) | `POST /add` | FR-122، FR-110، FR-109، FR-086، FR-123 | بازطراحی | کاربر؛ تغییر نقش/مالی/مدارک؛ SEC-002 |
| RT-ADMIN-156 | [156](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L156) | `POST /{id}/edit` | FR-122، FR-110، FR-109، FR-086، FR-123 | بازطراحی | کاربر؛ تغییر نقش/مالی/مدارک؛ SEC-002 |
| RT-ADMIN-160 | [160](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L160) | `POST /add` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-161 | [161](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L161) | `POST /{id}/edit` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-164 | [164](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L164) | `GET /` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-166 | [166](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L166) | `GET /add` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-168 | [168](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L168) | `GET /{id}/edit` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-170 | [170](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L170) | `GET /categories` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-172 | [172](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L172) | `POST /categories` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-174 | [174](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L174) | `GET /consoles` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-176 | [176](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L176) | `POST /consoles` | FR-034 | نامزد حفظ | بازی |
| RT-ADMIN-180 | [180](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L180) | `POST /add` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-181 | [181](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L181) | `POST /post/{id}/edit` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-184 | [184](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L184) | `GET /` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-186 | [186](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L186) | `GET /add` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-188 | [188](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L188) | `GET /post/{id}/edit` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-191 | [191](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L191) | `GET /categories` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-194 | [194](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L194) | `POST /categories` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-198 | [198](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L198) | `GET /load` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-199 | [199](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L199) | `POST /tags` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-200 | [200](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L200) | `GET /` | FR-117 | نامزد حفظ | بلاگ/تگ |
| RT-ADMIN-203 | [203](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L203) | `GET /` | FR-107 | نامزد حفظ | گزارش کاربر |
| RT-ADMIN-205 | [205](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L205) | `GET /{id}` | FR-107 | نامزد حفظ | گزارش کاربر |
| RT-ADMIN-207 | [207](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L207) | `PATCH /{id}` | FR-107 | نامزد حفظ | گزارش کاربر |
| RT-ADMIN-212 | [212](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L212) | `POST /add` | FR-118 | نامزد حفظ | برگه |
| RT-ADMIN-213 | [213](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L213) | `POST /{id}/edit` | FR-118 | نامزد حفظ | برگه |
| RT-ADMIN-216 | [216](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L216) | `GET /` | FR-118 | نامزد حفظ | برگه |
| RT-ADMIN-218 | [218](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L218) | `GET /add` | FR-118 | نامزد حفظ | برگه |
| RT-ADMIN-220 | [220](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L220) | `GET /{id}/edit` | FR-118 | نامزد حفظ | برگه |
| RT-ADMIN-225 | [225](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L225) | `GET /` | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | بازطراحی | بررسی/حذف مسابقه؛ حذف GET و اثر مالی |
| RT-ADMIN-228 | [228](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L228) | `POST /{id}/slider` | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | بازطراحی | بررسی/حذف مسابقه؛ حذف GET و اثر مالی |
| RT-ADMIN-231 | [231](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L231) | `GET /{id}/review` | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | بازطراحی | بررسی/حذف مسابقه؛ حذف GET و اثر مالی |
| RT-ADMIN-234 | [234](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L234) | `POST /{id}/approval` | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | بازطراحی | بررسی/حذف مسابقه؛ حذف GET و اثر مالی |
| RT-ADMIN-237 | [237](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L237) | `GET /{id}` | FR-124، FR-043، FR-044، FR-045، FR-095، FR-119 | بازطراحی | بررسی/حذف مسابقه؛ حذف GET و اثر مالی |
| RT-ADMIN-242 | [242](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L242) | `GET /` | FR-119 | نامزد حفظ | منو |
| RT-ADMIN-244 | [244](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L244) | `POST /` | FR-119 | نامزد حفظ | منو |
| RT-ADMIN-250 | [250](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L250) | `GET /` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-254 | [254](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L254) | `POST /` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-255 | [255](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L255) | `POST /messages` | FR-103، FR-104 | بازطراحی | پیام و حذف/ویرایش |
| RT-ADMIN-256 | [256](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L256) | `POST /sendMessage` | FR-103، FR-104 | بازطراحی | پیام و حذف/ویرایش |
| RT-ADMIN-259 | [259](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L259) | `POST /deleteMessage` | FR-103، FR-104 | بازطراحی | پیام و حذف/ویرایش |
| RT-ADMIN-260 | [260](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L260) | `POST /editMessage` | FR-103، FR-104 | بازطراحی | پیام و حذف/ویرایش |
| RT-ADMIN-261 | [261](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L261) | `POST /createTicket` | FR-102، FR-104، FR-105 | نامزد حفظ | ساخت تیکت |
| RT-ADMIN-265 | [265](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L265) | `POST /setStatus` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-268 | [268](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L268) | `GET /categories` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-271 | [271](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L271) | `POST /categories` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-274 | [274](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L274) | `GET /{id}` | FR-104 | نامزد حفظ | پشتیبانی |
| RT-ADMIN-280 | [280](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L280) | `GET /questions` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-283 | [283](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L283) | `POST /questions` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-286 | [286](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L286) | `GET /categories` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-289 | [289](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L289) | `POST /categories` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-297 | [297](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L297) | `GET /` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-299 | [299](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L299) | `POST /categories` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-302 | [302](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L302) | `GET /permissions/{roleId}` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-305 | [305](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L305) | `GET /adduser/{roleId}` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-312 | [312](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L312) | `POST /syncPermissionsToRole` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-316 | [316](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L316) | `POST /syncUserToRole` | FR-123 | بازطراحی | ACL؛ SEC-002 |
| RT-ADMIN-325 | [325](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L325) | `GET /` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-328 | [328](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L328) | `POST /` | FR-118 | نامزد حفظ | FAQ و قانون |
| RT-ADMIN-333 | [333](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L333) | `GET /` | FR-125 | نامزد حفظ | جغرافیا |
| RT-ADMIN-336 | [336](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L336) | `POST /` | FR-125 | نامزد حفظ | جغرافیا |
| RT-ADMIN-341 | [341](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L341) | `GET /` | FR-125، FR-131 | بازطراحی | تنظیمات و اسرار؛ SEC-012 |
| RT-ADMIN-344 | [344](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L344) | `POST /` | FR-125، FR-131 | بازطراحی | تنظیمات و اسرار؛ SEC-012 |
| RT-ADMIN-350 | [350](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L350) | `GET /` | FR-119 | نامزد حفظ | قالب |
| RT-ADMIN-353 | [353](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L353) | `POST /` | FR-119 | نامزد حفظ | قالب |
| RT-ADMIN-359 | [359](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/admin.php#L359) | `POST /uploadImages` | FR-120، FR-132 | بازطراحی | آپلود |

## routes/api.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-API-021 | [21](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L21) | `POST upload` | FR-132 | بررسی خارج از محصول | TestAPI؛ SEC-011؛ عدم انتشار ابزار آزمایشی پیشنهاد می‌شود |
| RT-API-022 | [22](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L22) | `GET /` | FR-001، FR-130 | نامزد حفظ | خانه |
| RT-API-024 | [24](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L24) | `GET /` | FR-036، FR-130 | نامزد حفظ | مسابقات |
| RT-API-025 | [25](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L25) | `GET /search` | FR-036، FR-130 | نامزد حفظ | مسابقات |
| RT-API-026 | [26](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L26) | `GET /{slug}` | FR-037، FR-130 | نامزد حفظ | جزئیات |
| RT-API-027 | [27](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L27) | `POST /{id}/action` | FR-037، FR-048، FR-130 | بررسی | actionHandler؛ تطبیق قرارداد/متد |
| RT-API-032 | [32](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L32) | `POST /register` | FR-011، FR-007، FR-130 | بازطراحی | JWT/Sanctum؛ SEC-003/007 |
| RT-API-033 | [33](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L33) | `POST /register/verify` | FR-011، FR-007، FR-130 | بازطراحی | JWT/Sanctum؛ SEC-003/007 |
| RT-API-036 | [36](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L36) | `POST /login` | FR-011، FR-007، FR-130 | بازطراحی | JWT/Sanctum؛ SEC-003/007 |
| RT-API-037 | [37](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L37) | `POST /logout` | FR-011، FR-007، FR-130 | بازطراحی | JWT/Sanctum؛ SEC-003/007 |
| RT-API-041 | [41](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L41) | `GET /user` | FR-011، FR-007، FR-130 | بازطراحی | JWT/Sanctum؛ SEC-003/007 |
| RT-API-046 | [46](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L46) | `ANY countries` | FR-125، FR-130 | نامزد حفظ | جغرافیا |
| RT-API-047 | [47](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L47) | `ANY provinces` | FR-125، FR-130 | نامزد حفظ | جغرافیا |
| RT-API-048 | [48](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L48) | `ANY cities` | FR-125، FR-130 | نامزد حفظ | جغرافیا |
| RT-API-051 | [51](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L51) | `GET search` | FR-003، FR-130 | نامزد حفظ | جست‌وجوی کاربر |
| RT-API-056 | [56](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L56) | `ANY /` | FR-033، FR-130 | بررسی | بازی/دسته؛ قرارداد single مشترک |
| RT-API-057 | [57](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L57) | `ANY /{game_id}` | FR-033، FR-130 | بررسی | بازی/دسته؛ قرارداد single مشترک |
| RT-API-058 | [58](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L58) | `ANY /{game_id}/categories/` | FR-033، FR-130 | بررسی | بازی/دسته؛ قرارداد single مشترک |
| RT-API-062 | [62](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L62) | `GET /` | FR-015، FR-130 | بررسی | تنظیمات API |
| RT-API-066 | [66](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L66) | `GET /` | FR-046، FR-054، FR-130 | بررسی | dashboard competition؛ قرارداد واقعی باز |
| RT-API-067 | [67](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L67) | `GET /{slug}` | FR-046، FR-054، FR-130 | بررسی | dashboard competition؛ قرارداد واقعی باز |
| RT-API-070 | [70](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L70) | `POST /blog/{slug}/comments` | FR-116، FR-130 | بازطراحی | دیدگاه |
| RT-API-071 | [71](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L71) | `ANY /blog/{slug}/report` | FR-106، FR-130 | بازطراحی | گزارش |
| RT-API-072 | [72](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L72) | `DELETE blog/delete/{commentId}` | FR-116، FR-130 | بازطراحی | دیدگاه |
| RT-API-077 | [77](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L77) | `GET /` | FR-115، FR-130 | نامزد حفظ | وبلاگ |
| RT-API-078 | [78](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L78) | `GET /{slug}/comments` | FR-116، FR-130 | بازطراحی | دیدگاه |
| RT-API-080 | [80](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L80) | `GET /{slug}` | FR-115، FR-130 | نامزد حفظ | وبلاگ |
| RT-API-084 | [84](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/api.php#L84) | `GET /{slug}` | FR-118، FR-130 | نامزد حفظ | برگه |

## routes/channels.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-CHANNELS-016 | [16](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/channels.php#L16) | `BROADCAST::CHANNEL App.Models.User.{id}` | FR-111، FR-133 | بازطراحی | کانال کاربر؛ مجوز |
| RT-CHANNELS-020 | [20](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/channels.php#L20) | `BROADCAST::CHANNEL iChat.{userId}` | FR-031، FR-133 | بازطراحی | چت خصوصی |
| RT-CHANNELS-025 | [25](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/channels.php#L25) | `BROADCAST::CHANNEL online` | FR-031، FR-133 | بازطراحی | حضور؛ حریم خصوصی |

## routes/console.php

| شناسه | خط شاهد | اعلان نسبی منبع | FR مرتبط | تصمیم پیشنهادی/وضعیت | توضیح |
|---|---:|---|---|---|---|
| RT-CONSOLE-017 | [17](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/routes/console.php#L17) | `ARTISAN::COMMAND inspire` | FR-134 | بررسی خارج از محصول | فرمان نمونه inspire؛ الزام کسب‌وکار مستقل نیست |

## کنترل
- routes/web.php: 111
- routes/dashboard.php: 82
- routes/admin.php: 102
- routes/api.php: 28
- routes/channels.php: 3
- routes/console.php: 1
- مجموع 327 اعلان، تطبیق یک‌به‌یک با موجودی؛ وضعیت عملیاتی باز.
