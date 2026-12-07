# موجودی منابع و پوشش بررسی — مرحله 01

شناسه: AT-RW-INV-001 | نسخه 0.1.0 | تاریخ 2026-12-04  
مخزن: DenaSon/atorit | شاخه مرجع: main | [commit مرجع] (https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49)  
SHA: `0a262abae578a272d10572332393ee8e72bf4a49`  
راهنما: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md)

## ۱. موجودی درخت کد

| شاخه/پوشه | تعداد blob | نوع پیمایش | وضعیت پاسخ | tree SHA |
|---|---:|---|---|---|
| root | 18 | فقط سطح اول | بدون truncation | `135e7b11f629ca7765db79a97299c043232dd7a9` |
| app | 570 | بازگشتی | بدون truncation | `2d259b0c388ff528b92a7e95aca8586c638ccd27` |
| routes | 6 | بازگشتی | بدون truncation | `52c4d0935be7d72fbfa810454a98943e67a1b79f` |
| database | 136 | بازگشتی | بدون truncation | `4a146683f5b4538c486bcf36459c0114dab7c198` |
| resources | 428 | بازگشتی | بدون truncation | `7c43c9bd797e7e4f7641889bd4b09ccdbdcd42df` |
| config | 22 | بازگشتی | بدون truncation | `d689d1600d81cd0a960b014cea9fa41a85eabf03` |
| tests | 15 | بازگشتی | بدون truncation | `a2b67b245a16b4a1534d3020d047803149da113c` |
| public | 9 | فقط سطح اول | بدون truncation | `cfffc4261f9d4202607a4df1f7a3228072525f4a` |

تعداد blob برابر تعداد فایل‌های فهرست‌شده است، نه کلاس، قابلیت، جدول یا صفحه مستقل. در app تعداد فایل‌های Models=93 (شامل Enum و Trait)، Http=130، Competition=66، Services=68، Notifications=51، Events=26، Listeners=24، Observers=17، Jobs=2. در resources تعداد قالب‌های blade.php=305 (شامل جزئیات/قالب‌های تکراری)، JS=22، Sass=86؛ database شامل 117 مهاجرت، 18 seeder و 1 factory. tests=15 شامل فایل‌های پایه و آزمون‌ها. فایل zip، فایل‌های upload، محتویات storage و فایل‌های پیکربندی حساس باز نشده‌اند. فهرست public و root تنها یک سطح است؛ محتوای دارایی‌های عمومی هنوز پیمایش نشده.

## ۲. نقاط ورود

| منبع | تعداد خطوط split | نامزدهای اعلان سطح خط | blob SHA |
|---|---:|---:|---|
| routes/web.php | 643 | 111 | `846e29088ddfbd2f0e0a9d782ae73af4dda577d3` |
| routes/dashboard.php | 183 | 82 | `d6790be2b83fa66451bb8b8f0a5412b9e4b4f403` |
| routes/admin.php | 361 | 102 | `a786f0b7be888385f2007ce28fc2b2cee9f4aa3d` |
| routes/api.php | 86 | 28 | `e2ddcf7ae9b4b77f5f633c961340948d52d740f1` |
| routes/channels.php | 28 | 3 | `cf18beb92cdeb0ee540de0e057cb4f67f0dbc8db` |
| routes/console.php | 20 | 1 | `e05f4c9a1b27a35c20ac897b44dfb7a9238ff9b7` |

روش شمارش: تطبیق اعلان Route::get/post/patch/put/delete/any/match/view/resource/... در ابتدای خطوط پس از حذف کامنت‌های خطی و بلوکی ساده و شناسایی Auth::routes، Broadcast::channel و Artisan::command. شمارش ایستا است، نه artisan route:list. پیشوند گروه‌ها، چند روش HTTP در any/match، ماکروها، مسیرهای شرطی، route cache، تکرار، نبود متد یا مسیرهای چندخطی ممکن است تعداد واقعی را تغییر دهند. مسیرهای زیر نسبی به گروه‌های تو در تو هستند و نباید به عنوان مسیر کامل عملیاتی استفاده شوند.

RouteServiceProvider.php: API → api؛ web → web؛ admin → admin + web/admin/auth/Privileges؛ dashboard → dashboard + web/auth/Privileges. برخی عملیات API نشست در web.php نیز ثبت شده‌اند. channels.php سه کانال (کاربر، چت، حضور)، console.php فرمان نمونه دارد؛ برنامه‌های عملیاتی در app/Console/Commands و Kernel هستند. فایل‌های کامل مسیرها در commit مرجع خوانده شده‌اند؛ تطبیق نهایی middleware و متدها در مراحل 03 تا 09.

## ۳. سطح پوشش و شواهد خوانده‌شده

| منبع | وضعیت |
|---|---|
| درخت app, routes, database, resources, config, tests | موجودی کامل در پاسخ tree؛ بدنه همه فایل‌ها خوانده نشده |
| root و public | سطح اول؛ public/assets و uploads پیمایش نشده |
| routes/web, dashboard, admin, api, channels, console | خواندن کامل برای شناسایی نقاط ورود؛ استخراج ایستا |
| composer.json, package.json, webpack.mix.js | خوانده‌شده؛ وابستگی‌های اعلام‌شده و ابزار ساخت |
| app/Providers/RouteServiceProvider.php, app/Http/Kernel.php, app/Console/Kernel.php | خوانده‌شده؛ مسیرها، گروه‌ها و وظایف زمان‌بندی |
| app/Enums/CompetitionTypes.php, app/Models/Enums/CompetitionTypes.php, app/Enums/CompetitionStatus.php, app/Models/Enums/CompetitionApprovalStatus.php, app/Enums/UserTypes.php | خوانده‌شده؛ انواع و وضعیت‌های اولیه |
| app/Competition/CompetitionStrategyFactory.php, Commands/CommandHandler.php و سه Strategy | خواندن factory/فرمان‌ها و نمای کلی متدهای strategy |
| Controllers/Dashboard/CompetitionController.php, MatchesController.php, PaymentsController.php, HomeController.php؛ Frontend/CompetitionController.php, ProfileController.php, RankingController.php؛ api/ChatController.php, LikeController.php (همه زیر app/Http/) | نمای کلی متدها و بخش‌های کلیدی انتخابی؛ رفتار کامل نیازمند تحلیل |
| Models/User.php, Models/Competition/Competition.php | نمای کلی متد و روابط؛ جزئیات مرحله 02/03/07/08 |
| Services/RankingService.php, Order/OrderHandlerFactory.php, Payment/PaymentService.php, Competition/CompetitionApprovalService.php, Vip/VIPFeatures.php | نمای کلی/بخش‌های انتخابی؛ اثبات اولیه جریان‌ها |
| app/Providers/EventServiceProvider.php | نمای کلی فایل؛ نگاشت رویداد/شنونده در 09 |
| محیط عملیاتی، پایگاه داده واقعی، نسخه نصب‌شده و route:list | بررسی نشده؛ نیازمند دسترسی مجاز/محیط ایمن |
| ترلو و تأیید کارفرما | خارج از محدوده این نوبت؛ در مرحله 10 بازخوانی شود |
| آزمون‌ها | موجودی فایل‌ها؛ هیچ آزمون یا فرمان پروژه اجرا نشده |

## ۴. پیوست: نامزدهای اعلان مسیر با شماره خط

### routes/web.php

```text
41 AUTH::ROUTES macro
43 GET /refresh-captcha
46 GET /dev-login/{id}
52 GET test
175 GET /ca
206 GET /sync-route
211 GET /test-email
221 GET /run-schedule
229 GET /mm
233 GET /crq/{any?}
248 GET /VerifyToken
252 POST /ConfirmToken
256 POST /WithToken
257 GET /WithToken
262 GET /SendToken
265 POST /SendToken
269 GET /user-suggestions
271 VIEW /moderators
275 GET /
277 GET /dashboard
279 GET /
280 POST /username
281 POST /name
282 POST /avatar
283 POST /complete
284 POST /skip
285 GET /username/check
287 GET /dashboard/tournament
327 GET /dashboard/tweets/{id}
328 GET /dashboard/suggested-users/
434 GET /
435 GET /games
436 POST /games
437 GET /players
438 GET /done
444 GET /category/{slug}
445 GET /
446 POST /
447 GET /create
448 POST /create
449 GET /{slug}
454 GET /
455 POST /
456 GET /{slug}
462 GET /
463 POST /
468 GET /
469 POST /
473 GET /
474 POST /
481 GET /
491 GET /iframe
494 POST /action
495 POST /platform-id-check
499 GET /at{id}
504 GET /
511 GET /{slug}
512 GET /{slug}/players
516 GET /
521 GET /{slug}
526 GET /{slug}
533 GET /{username}
534 POST /{id}/action
536 GET block/{user}
537 GET unblock/{user}
543 GET /
544 GET /videos
545 GET /{slug}/comments
546 GET /delete/{commentId}
548 POST /{slug}/comments
549 GET /{slug}
550 GET /category/{slug}
555 ANY /callback/{payment_id}
560 GET /confirm
562 POST /confirm
564 ANY /google
565 ANY /google/callback
567 ANY /facebook
568 ANY /facebook/callback
570 ANY /discord
571 ANY /discord/callback
578 GET /private/{user_id}/{file_name}
579 GET /chat-media/{message}/{variant}
580 GET /chats
587 ANY /
590 ANY /complete
595 ANY /reportcomment
605 ANY /save
606 ANY /vote
607 ANY /rate
608 GET /competition-rating/pending
609 POST /competition-rating
610 ANY /toggleLike
611 ANY /toggleDislike
612 ANY /toggleFollow
613 ANY /unfollow
614 POST /repost
618 ANY /list
619 ANY /sendMessage
620 ANY /fetchMessages
621 ANY /deleteMessage
622 ANY /seenMessage
623 ANY /archive
624 ANY /create/{id}
630 GET /participate
635 GET /about-us
636 GET /contact-us
637 GET /tariffs
638 GET /@{username}
640 GET /{slug}
642 GET r/{code}
```

### routes/dashboard.php

```text
22 GET /checkout/request/{user}
24 PATCH /status
25 GET /block/list
28 GET /
29 GET /ajax
33 GET /
34 MATCH /readAll
35 GET /ajax
36 GET /menu
38 PATCH /mark
39 POST /followRequestResponse
40 POST /inviteResponse
41 POST /adminInviteResponse
44 GET /wallet
46 GET /checkoff
48 GET /remove-off
51 GET /
52 GET /ajax
53 POST /remove-follower
58 GET /
59 GET /delete/{id}
60 GET /ajax
67 GET /
68 GET /walletTransactions
70 GET /checkouts
73 GET /ajax
76 POST /check
77 POST /checkAddGift
78 POST /checkopt
79 GET /cancelWithdraws
84 GET /
85 ANY /games
86 POST /update
87 POST /updateUsernameGames
88 POST /identify
89 POST /update-password
90 POST /verify-data
91 GET /set-token/{type}
92 POST /verify-token
93 POST /deactivateAccount
100 GET /
103 GET /ajax
104 GET /pending-time-offer
105 POST /respond
106 POST /{competition_id}
112 GET /
113 GET /ajax
114 GET /create
115 POST /store
116 GET /{ticket_id}
117 DELETE /{ticket_id}
118 POST /{ticket_id}
122 GET /
124 GET /ajax
125 GET /{complaint_id}
127 POST /{complaint_id}
132 GET /
133 GET /add
134 POST /add
135 GET /ajax
136 GET /{id}
147 GET /
148 GET /cansel/{id}
152 GET /ajax
154 GET /
155 GET /ajax
158 GET /
159 GET /blogs
160 GET /ajax
161 GET /ajax/blogs
162 GET /ajax/posts
164 GET /create
165 GET /create/{type}
166 GET /ajaxForm
167 POST /prepay
168 POST /store
169 POST /announcement
170 POST /terms
172 GET /
175 POST /
179 GET /pro
182 GET /logout
```

### routes/admin.php

```text
33 GET /
35 POST /optimize
36 POST /icons
38 GET /
43 GET /home
47 GET /financial
51 GET /frozenAssets
55 GET /wallTransactions
60 GET /income
66 GET /
70 POST /
74 POST /destroy/{badWord}
79 GET /
83 POST /action
88 GET /
91 POST /add
93 GET /read-all
96 GET /add
97 POST /read
101 GET /
105 GET /
108 POST /action
111 GET /reports
116 GET /
119 POST /store
121 DELETE /destroy/{id}
123 GET /edit/{plan}
127 PATCH /update/{plan}
132 GET /
134 POST /store
136 DELETE /destroy/{id}
138 GET /edit/{plan}
141 PATCH /update/{plan}
144 GET /
147 POST /{id}/delete
150 GET /{id}/edit
153 POST /add
156 POST /{id}/edit
160 POST /add
161 POST /{id}/edit
164 GET /
166 GET /add
168 GET /{id}/edit
170 GET /categories
172 POST /categories
174 GET /consoles
176 POST /consoles
180 POST /add
181 POST /post/{id}/edit
184 GET /
186 GET /add
188 GET /post/{id}/edit
191 GET /categories
194 POST /categories
198 GET /load
199 POST /tags
200 GET /
203 GET /
205 GET /{id}
207 PATCH /{id}
212 POST /add
213 POST /{id}/edit
216 GET /
218 GET /add
220 GET /{id}/edit
225 GET /
228 POST /{id}/slider
231 GET /{id}/review
234 POST /{id}/approval
237 GET /{id}
242 GET /
244 POST /
250 GET /
254 POST /
255 POST /messages
256 POST /sendMessage
259 POST /deleteMessage
260 POST /editMessage
261 POST /createTicket
265 POST /setStatus
268 GET /categories
271 POST /categories
274 GET /{id}
280 GET /questions
283 POST /questions
286 GET /categories
289 POST /categories
297 GET /
299 POST /categories
302 GET /permissions/{roleId}
305 GET /adduser/{roleId}
312 POST /syncPermissionsToRole
316 POST /syncUserToRole
325 GET /
328 POST /
333 GET /
336 POST /
341 GET /
344 POST /
350 GET /
353 POST /
359 POST /uploadImages
```

### routes/api.php

```text
21 POST upload
22 GET /
24 GET /
25 GET /search
26 GET /{slug}
27 POST /{id}/action
32 POST /register
33 POST /register/verify
36 POST /login
37 POST /logout
41 GET /user
46 ANY countries
47 ANY provinces
48 ANY cities
51 GET search
56 ANY /
57 ANY /{game_id}
58 ANY /{game_id}/categories/
62 GET /
66 GET /
67 GET /{slug}
70 POST /blog/{slug}/comments
71 ANY /blog/{slug}/report
72 DELETE blog/delete/{commentId}
77 GET /
78 GET /{slug}/comments
80 GET /{slug}
84 GET /{slug}
```

### routes/channels.php

```text
16 BROADCAST::CHANNEL App.Models.User.{id}
20 BROADCAST::CHANNEL iChat.{userId}
25 BROADCAST::CHANNEL online
```

### routes/console.php

```text
17 ARTISAN::COMMAND inspire
```

## ۵. پیوست: فهرست کامل فایل‌های شناسایی‌شده در محدوده پیمایش

### root

```text
.agents/
.claude/
.config/
.env.ex
.gemini/
.gitignore
AGENTS.md
CLAUDE.md
Procfile
README.md
app/
artisan
atorit.zip
bootstrap/
composer.json
composer.lock
config/
database/
guide.txt
liara.json
package-lock.json
package.json
phpunit.xml
public/
resources/
routes/
server.php
storage/
stubs/
styles.css
tests/
webpack.mix.js
```

### app

```text
CollectionHelper.php
Competition/Commands/AcceptMatchTimeCommand.php
Competition/Commands/AddMatchCompetitionCommand.php
Competition/Commands/Admin/AdminCommandHelpers.php
Competition/Commands/Admin/CancelAdminInviteCommand.php
Competition/Commands/Admin/InviteAdminCommand.php
Competition/Commands/Admin/RemoveAdminCommand.php
Competition/Commands/Admin/UpdateAdminPermissionsCommand.php
Competition/Commands/Admin/UpdateLimitedSettingsCommand.php
Competition/Commands/CancelCompetitionCommand.php
Competition/Commands/CancelInviteCompetitionCommand.php
Competition/Commands/CommandHandler.php
Competition/Commands/DrawLeagueCompetitionCommand.php
Competition/Commands/Frontend/AddNewCommentCommand.php
Competition/Commands/Frontend/AnnouncementsCommand.php
Competition/Commands/Frontend/BuyTicketCommand.php
Competition/Commands/Frontend/CommentsCommand.php
Competition/Commands/Frontend/DeleteCommentCommand.php
Competition/Commands/Frontend/GalleryCommand.php
Competition/Commands/Frontend/LogsCommand.php
Competition/Commands/InvitePlayerCommand.php
Competition/Commands/InviteUser/CompetitionValidator.php
Competition/Commands/InviteUser/Interfaces/Invitable.php
Competition/Commands/InviteUser/Interfaces/InviteStrategy.php
Competition/Commands/InviteUser/InviteRegisteredUserStrategy.php
Competition/Commands/InviteUser/InviteRequestValidator.php
Competition/Commands/InviteUser/InviteUnregisteredUserStrategy.php
Competition/Commands/InviteUser/Traits/UserInviter.php
Competition/Commands/MakeGroupsCompetitionCommand.php
Competition/Commands/MediaInfoCompetitionCommand.php
Competition/Commands/NewStepCompetitionCommand.php
Competition/Commands/RemoveMediaCompetitionCommand.php
Competition/Commands/RestrictCompetitionCommand.php
Competition/Commands/SetResultCompetitionCommand.php
Competition/Commands/SetTimeCompetitionCommand.php
Competition/Commands/SetTimeMatchCommand.php
Competition/Commands/ShowMatchesCompetitionCommand.php
Competition/Commands/ShuffleCompetitionCommand.php
Competition/Commands/StartCompetitionCommand.php
Competition/Commands/Traits/CompetitionCommandsTrait.php
Competition/Commands/Traits/CompetitionCrudTrait.php
Competition/Commands/Traits/CompetitionMatchesTrait.php
Competition/Commands/UnRestrictCompetitionCommand.php
Competition/Commands/UploadMediaCompetitionCommand.php
Competition/Commands/UploadSettingsCompetitionCommand.php
Competition/Commands/User/TournamentWithdrawalPolicyCommand.php
Competition/CompetitionDependencies.php
Competition/CompetitionLogLinkNormalizer.php
Competition/CompetitionStrategyFactory.php
Competition/GameOrganizer.php
Competition/Interfaces/Command.php
Competition/Interfaces/CompetitionBracketView.php
Competition/Interfaces/CompetitionStrategy.php
Competition/Interfaces/UserCommand.php
Competition/Strategies/EliminationBaseCompetitionStrategy.php
Competition/Strategies/GroupBaseCompetitionStrategy.php
Competition/Strategies/LeagueBaseCompetitionStrategy.php
Competition/Traits/CancekkationAssests.php
Competition/Traits/CancellationAssets.php
Competition/Traits/CompetitionDependencyGetters.php
Competition/Traits/CompetitionRequestCollection.php
Competition/Traits/CompetitionStore.php
Competition/Traits/CompetitionUpdate.php
Competition/Traits/Match/GroupRanking.php
Competition/Traits/SiteOptions.php
Competition/Validator.php
Competition/abstracts/BaseCompetitionStrategy.php
Console/Commands/AutoConfirmMatches.php
Console/Commands/GenerateSitemaps.php
Console/Commands/SyncRoutesToTable.php
Console/Kernel.php
Enums/CompetitionAdminPermission.php
Enums/CompetitionDiscountCodeStatus.php
Enums/CompetitionLogStatus.php
Enums/CompetitionStatus.php
Enums/CompetitionTypes.php
Enums/ComplaintStatus.php
Enums/FrozenAssetStatus.php
Enums/FrozenAssetTypes.php
Enums/MatchStatus.php
Enums/MatcheStatus.php
Enums/NotificationTypes.php
Enums/OrderTypes.php
Enums/ParticipantStatus.php
Enums/PaymentStatus.php
Enums/PaymentStatuses.php
Enums/ReportStatusEnum.php
Enums/SiteEarnEnum.php
Enums/SiteEarnTypesEnum.php
Enums/StatisticsReports.php
Enums/TicketStatus.php
Enums/TweetTypes.php
Enums/UserRestrictionType.php
Enums/UserTypes.php
Events/Competition/AnnouncementCompetitionEvent.php
Events/Competition/CompetitionSaved.php
Events/Competition/CompetitionUpdated.php
Events/Competition/InvitedToCompetitionEvent.php
Events/Competition/RegisterCompetition.php
Events/Competition/SetMedalEvent.php
Events/Competition/WithdrawCompetition.php
Events/CompetitionUpdated.php
Events/CreateEliminationMatches.php
Events/CreateParticipants.php
Events/LikeTableCreateNewActionEvent.php
Events/Match/MatchTimeConversationStatusUpdatedToAccept.php
Events/Match/SetFinalTimeForMatchEvent.php
Events/Match/SetMatchResult.php
Events/MessageSeen.php
Events/PostUserTaged.php
Events/TicketNewMessageAdded.php
Events/TicketSaved.php
Events/TweetTagedSendNotif.php
Events/User/ChangeSettings.php
Events/User/ChangeTicketStatusEvent.php
Events/User/FollowActions.php
Events/User/UserTweetTaged.php
Events/UserTaged.php
Events/messageSent.php
Events/updateBracket.php
Exceptions/Handler.php
Exceptions/MatchOrderException.php
Exceptions/OTPErrors.php
Exceptions/UserNotLoggedInException.php
Helpers.php
Http/Controllers/Admin/ACL/RolController.php
Http/Controllers/Admin/ACL/RoleController.php
Http/Controllers/Admin/BadWordsController.php
Http/Controllers/Admin/BlogController.php
Http/Controllers/Admin/CheckoutController.php
Http/Controllers/Admin/CommentController.php
Http/Controllers/Admin/CompetitionController.php
Http/Controllers/Admin/DiscountController.php
Http/Controllers/Admin/EventController.php
Http/Controllers/Admin/FAQController.php
Http/Controllers/Admin/FinancialController.php
Http/Controllers/Admin/GameController.php
Http/Controllers/Admin/HomeController.php
Http/Controllers/Admin/IconController.php
Http/Controllers/Admin/IconSelectorController.php
Http/Controllers/Admin/IdentifyController.php
Http/Controllers/Admin/IncomeController.php
Http/Controllers/Admin/LocationController.php
Http/Controllers/Admin/MediaController.php
Http/Controllers/Admin/MenuController.php
Http/Controllers/Admin/NotificationController.php
Http/Controllers/Admin/OptimizeController.php
Http/Controllers/Admin/PageController.php
Http/Controllers/Admin/PlanController.php
Http/Controllers/Admin/RoleController.php
Http/Controllers/Admin/RuleController.php
Http/Controllers/Admin/SettingController.php
Http/Controllers/Admin/TariffController.php
Http/Controllers/Admin/ThemeOptions.php
Http/Controllers/Admin/TicketController.php
Http/Controllers/Admin/UserController.php
Http/Controllers/Admin/UserReportController.php
Http/Controllers/Admin/UserRestrictionType.php
Http/Controllers/Admin/VisitController.php
Http/Controllers/Auth/ConfirmPasswordController.php
Http/Controllers/Auth/ForgotPasswordController.php
Http/Controllers/Auth/LoginController.php
Http/Controllers/Auth/RegisterController.php
Http/Controllers/Auth/ResetPasswordController.php
Http/Controllers/Auth/VerificationController.php
Http/Controllers/Controller.php
Http/Controllers/Dashboard/AwardsController.php
Http/Controllers/Dashboard/CheckoutController.php
Http/Controllers/Dashboard/CompetitionController.php
Http/Controllers/Dashboard/CompetitionCouponController.php
Http/Controllers/Dashboard/ComplaintController.php
Http/Controllers/Dashboard/CreateUserReportsTableController.php
Http/Controllers/Dashboard/FollowingController.php
Http/Controllers/Dashboard/HomeController.php
Http/Controllers/Dashboard/LogoutController.php
Http/Controllers/Dashboard/MatchesController.php
Http/Controllers/Dashboard/NotificationController.php
Http/Controllers/Dashboard/PaymentsController.php
Http/Controllers/Dashboard/ProController.php
Http/Controllers/Dashboard/SettingController.php
Http/Controllers/Dashboard/TicketController.php
Http/Controllers/Dashboard/UserBansController.php
Http/Controllers/Dashboard/UserProfileController.php
Http/Controllers/Dashboard/UserReportController.php
Http/Controllers/Dashboard/UserReportsController.php
Http/Controllers/Dashboard/WalletController.php
Http/Controllers/Frontend/BlogController.php
Http/Controllers/Frontend/CallbackController.php
Http/Controllers/Frontend/ChatController.php
Http/Controllers/Frontend/CompetitionController.php
Http/Controllers/Frontend/CreateUserReportsTableController.php
Http/Controllers/Frontend/EventController.php
Http/Controllers/Frontend/FAQController.php
Http/Controllers/Frontend/GameController.php
Http/Controllers/Frontend/HomeController.php
Http/Controllers/Frontend/ModeratorController.php
Http/Controllers/Frontend/PageController.php
Http/Controllers/Frontend/ProfileController.php
Http/Controllers/Frontend/RankingController.php
Http/Controllers/Frontend/RuleController.php
Http/Controllers/Frontend/SearchController.php
Http/Controllers/Frontend/TagController.php
Http/Controllers/OnboardingController.php
Http/Controllers/PrivateFileController.php
Http/Controllers/PrivateStorageController.php
Http/Controllers/Profile/BlockController.php
Http/Controllers/Profile/UserController.php
Http/Controllers/ProfileWizardController.php
Http/Controllers/ShortLinkController.php
Http/Controllers/TestAPI.php
Http/Controllers/api/BanksController.php
Http/Controllers/api/BlogController.php
Http/Controllers/api/ChatController.php
Http/Controllers/api/CitiesController.php
Http/Controllers/api/CompetitionController.php
Http/Controllers/api/CompetitionRatingController.php
Http/Controllers/api/CountriesController.php
Http/Controllers/api/Dashboard/CompetitionController.php
Http/Controllers/api/Dashboard/SettingController.php
Http/Controllers/api/GameController.php
Http/Controllers/api/HomeController.php
Http/Controllers/api/LikeController.php
Http/Controllers/api/LoginController.php
Http/Controllers/api/PageController.php
Http/Controllers/api/ProvincesController.php
Http/Controllers/api/RegisterController.php
Http/Controllers/api/UsersController.php
Http/Controllers/api/WalletController.php
Http/Controllers/suggestController.php
Http/Kernel.php
Http/Middleware/AdminMiddleware.php
Http/Middleware/Authenticate.php
Http/Middleware/CheckBanned.php
Http/Middleware/CheckParticipantIsBan.php
Http/Middleware/CheckSystemStatus.php
Http/Middleware/EncryptCookies.php
Http/Middleware/JwtMiddleware.php
Http/Middleware/PreventRequestsDuringMaintenance.php
Http/Middleware/Privileges.php
Http/Middleware/RedirectIfAuthenticated.php
Http/Middleware/TrimStrings.php
Http/Middleware/TrustHosts.php
Http/Middleware/TrustProxies.php
Http/Middleware/UserActivity.php
Http/Middleware/VerifyCsrfToken.php
Http/Middleware/canAddComment.php
Http/Requests/Dashboard/CompetitioanDiscountRequest.php
Http/Requests/Dashboard/CompetitionDiscountRequest.php
Http/Requests/Dashboard/ComplaintListRequest.php
Http/Requests/Dashboard/ComplaintReplyRequest.php
Http/Requests/Dashboard/TicketRequest.php
Http/Requests/PaymentRequest.php
Http/Requests/PrepayCompetitionRequest.php
Http/Requests/StoreCompetitionRequest.php
Http/Requests/ValidateAjaxRequestList.php
Jobs/SendInactiveUserNotificationJob.php
Jobs/UpdateCompetitionStatusJob.php
Listeners/ActiveUserAfterLogin.php
Listeners/Competition/AnnouncementCompetitionListener.php
Listeners/Competition/CapacityPercentageCompetitionListener.php
Listeners/Competition/HandleCompetitionUpdateNotification.php
Listeners/Competition/InvitedCompetitionListener.php
Listeners/Competition/MedalCompetitionListener.php
Listeners/Competition/RegisterCompetitionListener.php
Listeners/Competition/SendCompetitionNotification.php
Listeners/Competition/WithdrawCompetitionListener.php
Listeners/LikeTableListener.php
Listeners/Match/CreateEliminationMatch.php
Listeners/Match/CreateEliminationMatch.php.bak
Listeners/Match/SendNotificationAndSelCompetitionLogToParticipants.php
Listeners/Match/SetMatchResultListener.php
Listeners/Match/UpdateFinalTimeForMatch.php
Listeners/PostSendNotif.php
Listeners/SendNotif.php
Listeners/SendTicketMessageAdded.php
Listeners/SendTicketSavedNotification.php
Listeners/TweetTagedSendNotif.php
Listeners/User/SettingsUpdateListener.php
Listeners/User/TicketUpdateListener.php
Listeners/UserLoginLogoutListener.php
Listeners/test.php
Models/ACL/Permission.php
Models/ACL/Privilege.php
Models/Activity.php
Models/AdminNotifications.php
Models/Announcement.php
Models/BadWord.php
Models/Block.php
Models/BlogPost.php
Models/Card.php
Models/Categorizable.php
Models/Category.php
Models/ChartData.php
Models/Chat.php
Models/Chatable.php
Models/City.php
Models/Comment.php
Models/Competition/Competition.php
Models/Competition/CompetitionRevision.php
Models/Competition/Competition_logs.php
Models/Competition/Elimination/Matches.php
Models/Competition/Elimination/MatchesDeadLine.php
Models/Competition/Grouping/CompetitionGroup.php
Models/Competition/Grouping/GroupMatch.php
Models/Competition/Leauge/LeagueMatch.php
Models/Competition/Leauge/LeagueWeek.php
Models/CompetitionAdmin.php
Models/CompetitionBan.php
Models/CompetitionDiscountCode.php
Models/CompetitionRestriction.php
Models/Complaint.php
Models/ComplaintCategory.php
Models/Concerns/UsesUuid.php
Models/Console.php
Models/Country.php
Models/Discount.php
Models/Enums/CompetitionApprovalStatus.php
Models/Enums/CompetitionDiscountCodeStatus.php
Models/Enums/CompetitionLogStatus.php
Models/Enums/CompetitionStatus.php
Models/Enums/CompetitionTypes.php
Models/Enums/ComplaintStatus.php
Models/Enums/FrozenAssetStatus.php
Models/Enums/FrozenAssetTypes.php
Models/Enums/NotificationTypes.php
Models/Enums/OrderStatus.php
Models/Enums/ParticipantStatus.php
Models/Enums/PaymentStatus.php
Models/Enums/PaymentStatuses.php
Models/Enums/TicketStatus.php
Models/Event.php
Models/FAQ.php
Models/FakeMatch.php
Models/Financial.php
Models/FrozenAssets.php
Models/Game.php
Models/Identity.php
Models/Invite.php
Models/Like.php
Models/MatchResultProposal.php
Models/MatchTimeConversation.php
Models/Medal.php
Models/Media.php
Models/Menu.php
Models/Message.php
Models/Meta.php
Models/Options.php
Models/Order.php
Models/Page.php
Models/Participant.php
Models/PasswordReset.php
Models/Plan.php
Models/Privilege.php
Models/Province.php
Models/ReportComment.php
Models/Rule.php
Models/ShortLink.php
Models/SiteEarn.php
Models/SmsToken.php
Models/Tag.php
Models/Ticket.php
Models/TicketMessage.php
Models/Traits/CompetitionModelTrait.php
Models/Traits/MatchModelTrait.php
Models/Tweet.php
Models/Unregistered.php
Models/User.php
Models/UserProfileGame.php
Models/UserReport.php
Models/UserReportController.php
Models/User_logs.php
Models/View.php
Models/WalletTransaction.php
Models/userRestriction.php
Notifications/Admin/Identify.php
Notifications/Admin/IdentifyRequestAcceptedNotification.php
Notifications/Admin/Notice.php
Notifications/Admin/WithdrawRequest.php
Notifications/Channels/LogChannel.php
Notifications/Channels/SmsChannel.php
Notifications/EndCompetition.php
Notifications/InactiveUserNotification.php
Notifications/InvitedNotifications.php
Notifications/Match/DeadLineOfMatchesSet.php
Notifications/Match/MatchResultAnswered.php
Notifications/Match/MatchResultProposed.php
Notifications/Match/MatchTimeSet.php
Notifications/Match/SetMatchStartTimeByOwnerNotification.php
Notifications/Match/SetResultCompetitionNotification.php
Notifications/NewAnnouncement.php
Notifications/NewTweetProfile.php
Notifications/NewTweetProfileFlowers.php
Notifications/Payments.php
Notifications/Restricted.php
Notifications/SendToAll.php
Notifications/SetMatchStartTimeByCompetitor.php
Notifications/StartCompetition.php
Notifications/TweetReply.php
Notifications/UnRestricted.php
Notifications/User/AuthNotifications.php
Notifications/User/AwardsNotifications.php
Notifications/User/FAQChangedNotification.php
Notifications/User/FollowNotifications.php
Notifications/User/FollowRequestNotification.php
Notifications/User/LikeDislikeNotifications.php
Notifications/User/LoseTheMatchNotifications.php
Notifications/User/TicketChangedNotification.php
Notifications/User/UserIdentifiedNotification.php
Notifications/User/UserSettingsChangedNotification.php
Notifications/UserHashtag.php
Notifications/WithdrawFailed.php
Notifications/WithdrawSuccess.php
Notifications/competition/CapacityPercentageCompetitionNotification.php
Notifications/competition/CompetitionAdminInvitedNotification.php
Notifications/competition/CompetitionAdminRespondedNotification.php
Notifications/competition/CompetitionAnnouncements.php
Notifications/competition/CompetitionApprovalNotification.php
Notifications/competition/CompetitionChangedNotification.php
Notifications/competition/CompetitionLog.php
Notifications/competition/CompetitionReport.php
Notifications/competition/CreateCompetition.php
Notifications/competition/RegisteredCompetitionNotification.php
Notifications/competition/WithdrawCompetitionNotification.php
Notifications/ticket/MessageAddedNotification.php
Notifications/ticket/TicketSavedAnnouncement.php
Observers/ChangeTicketStatus.php
Observers/CommentObserver.php
Observers/CompetitionAdminObserver.php
Observers/CompetitionMetaObserver.php
Observers/CompetitionObserver.php
Observers/FrozenAssetsObserver.php
Observers/InviteObserver.php
Observers/LikeablesObserver.php
Observers/MatchTimeConversationObserver.php
Observers/MatchesObserver.php
Observers/MedalObserver.php
Observers/OrderObserver.php
Observers/ParticipateObserver.php
Observers/TweetObserver.php
Observers/UserObserver.php
Observers/WalletTransaction.php
Observers/WalletTransactionObserver.php
Providers/AgentServiceProvider.php
Providers/AppServiceProvider.php
Providers/AuthServiceProvider.php
Providers/BroadcastServiceProvider.php
Providers/CompetitionServiceProvider.php
Providers/CustomCommandServiceProvider.php
Providers/EventServiceProvider.php
Providers/RouteServiceProvider.php
Providers/UserReportServiceProvider.php
Providers/ViewComposerServiceProvider.php
Rules/ChatId.php
Rules/ChatTypes.php
Rules/CheckBanUser.php
Rules/CheckDisplayName.php
Rules/CleanHtml.php
Rules/EmailOrPhone.php
Rules/Filtering.php
Rules/HTMLContent.php
Rules/MaxTotalAwards.php
Rules/Media/GalleryFile.php
Rules/Media/GalleryLimit.php
Rules/NoNumbers.php
Rules/PhoneNumber.php
Rules/Restrictions.php
Rules/TimeStamps/AfterNow.php
Rules/TimeStamps/CompetitionTime.php
Rules/TimeStamps/MatchTime.php
Rules/TimeStamps/MatchTimeBeforeEndTime.php
Rules/Username.php
Rules/ValidateAdminDicounts.php
Rules/ValidateAdminDiscounts.php
Rules/Winner.php
Rules/api/CategoryValidation.php
Rules/api/isLikeable.php
Rules/api/isPublshed.php
Rules/api/itsFirstOrder.php
Rules/api/shebaValidation.php
Rules/isIdentified.php
Services/ACL/ACLService.php
Services/AntiSpamService.php
Services/AwardsManager.php
Services/Competition/CompetitionApprovalService.php
Services/Competition/LimitedSettingsService.php
Services/CompetitionLogger.php
Services/CompetitionService.php
Services/Complaint/ComplaintService.php
Services/Complaint/ComplaintServiceInterface.php
Services/DiscountService.php
Services/IncomeService.php
Services/LocationManager.php
Services/Match/ButtonRenderer.php
Services/Match/MatchDeadlineService.php
Services/Match/MatchFilter.php
Services/Match/MatchResponseService.php
Services/Match/MatchService.php
Services/OTPService.php
Services/Order/ActivateProAccountHandler.php
Services/Order/BuyCompetitionTicketHandler.php
Services/Order/IncreaseWalletHandler.php
Services/Order/OrderHandlerFactory.php
Services/Order/OrderHandlerInterface.php
Services/Order/OrderService.php
Services/Order/OrderValidate.php
Services/Order/OrderValidator.php
Services/Order/OrderableFactory.php
Services/OrderService.php
Services/Payment/BasePaymentStrategy.php
Services/Payment/CombinedPayment.php
Services/Payment/FinancialableInterface.php
Services/Payment/GatewayPayment.php
Services/Payment/PaymentDTO.php
Services/Payment/PaymentService.php
Services/Payment/PaymentStrategy.php
Services/Payment/WalletPayment.php
Services/PlatformManager.php
Services/RankingService.php
Services/RestrictionsManager.php
Services/RetryChancesManager.php
Services/SMSService.php
Services/SiteEarnService.php
Services/SitemapService.php
Services/Ticket/TicketService.php
Services/Ticket/TicketServiceInterface.php
Services/UserReport/Command/UserReportCommandService.php
Services/UserReport/DTO/UserReportDTO.php
Services/UserReport/DTO/UserReportFilterDTO.php
Services/UserReport/Exceptions/InvalidReportStatusException.php
Services/UserReport/Exceptions/UserReportCountNotFoundException.php
Services/UserReport/Exceptions/UserReportCountNotFountException.php
Services/UserReport/Exceptions/UserReportNotFoundException.php
Services/UserReport/Interfaces/UserReportCommandInterface.php
Services/UserReport/Interfaces/UserReportQueryInterface.php
Services/UserReport/Interfaces/UserReportRepositoryInterface.php
Services/UserReport/Query/UserReportQueryService.php
Services/UserReport/Repository/UserReportRepository.php
Services/UserReport/UserReportCommandService.php
Services/UserReport/UserReportDTO.php
Services/UserReport/UserReportFilterDTO.php
Services/UserReport/UserReportQueryService.php
Services/UserReport/UserReportRepository.php
Services/Vip/CompetitionVIPFeatures.php
Services/Vip/DiscountCodeService.php
Services/Vip/DiscountCodeVIPService.php
Services/Vip/VIPFeatures.php
Services/Vip/VIPService.php
Services/WinnerRulesManager.php
Support/CompetitionLive.php
Traits/CleanHtml.php
Traits/DataConverter.php
Traits/DateConverter.php
Traits/NotifiableSmsTrait.php
Traits/RegistersViews.php
UniversalRanking/Facades/UniversalRanking.php
UniversalRanking/GameConfig.php
UniversalRanking/GameMatch.php
UniversalRanking/MatchMode.php
UniversalRanking/Participant.php
UniversalRanking/UniversalRankingService.php
UniversalRanking/UniversalRankingServiceProvider.php
View/Components/MatchTimeConversationBTN.php
View/Components/Tournament/ResualtTab/ShowMatchesOfSeason.php
View/Components/TournamentAwardTab.php
View/Components/blog/BigPost.php
View/Components/blog/BigPostComponent.php
View/Components/blog/SmallPost.php
View/Components/blog/SmallPostComponent.php
View/Components/blog/itemList.php
View/Components/profile/reportBtn.php
```

### routes

```text
admin.php
api.php
channels.php
console.php
dashboard.php
web.php
```

### database

```text
factories/UserFactory.php
migrations/2014_10_12_100000_create_password_resets_table.php
migrations/2019_08_19_000000_create_failed_jobs_table.php
migrations/2021_05_20_071804_countries.php
migrations/2021_05_20_071835_provinces.php
migrations/2021_05_20_071843_cities.php
migrations/2021_05_22_074429_users.php
migrations/2021_05_22_083114_meta.php
migrations/2021_05_22_084429_unregistered_users.php
migrations/2021_05_22_101148_games.php
migrations/2021_05_22_102013_categories.php
migrations/2021_05_22_102014_categorizables.php
migrations/2021_05_22_124900_events.php
migrations/2021_05_22_125000_competitions.php
migrations/2021_05_22_125010_participants.php
migrations/2021_05_22_140000_orders.php
migrations/2021_05_23_034121_orderables.php
migrations/2021_05_23_044627_tickets.php
migrations/2021_05_23_052736_ticket_messages.php
migrations/2021_05_30_100146_clans.php
migrations/2021_05_30_103545_frozen_assets.php
migrations/2021_05_30_105304_email_feed.php
migrations/2021_05_30_112957_pages.php
migrations/2021_06_01_101926_options.php
migrations/2021_06_13_093144_chart_data.php
migrations/2021_07_15_053611_tags.php
migrations/2021_07_17_050840_taggables.php
migrations/2021_07_31_135626_chats.php
migrations/2021_08_29_074855_blog_posts.php
migrations/2021_08_29_074877_blog_postables.php
migrations/2021_08_29_075041_tweets.php
migrations/2021_08_29_114300_comments.php
migrations/2021_08_29_114556_commentables.php
migrations/2021_09_08_120251_lists.php
migrations/2021_09_13_105303_faq.php
migrations/2021_09_16_111409_consoles.php
migrations/2021_09_16_111422_consoleables.php
migrations/2021_10_30_065527_shortlinks.php
migrations/2021_10_30_123800_create_visits_table.php
migrations/2021_11_01_080224_create_notifications_table.php
migrations/2021_11_02_085114_likeables.php
migrations/2021_11_16_063703_rules.php
migrations/2021_12_07_085954_matches.php
migrations/2022_02_13_093157_invites.php
migrations/2022_03_28_095357_media.php
migrations/2022_05_07_145116_chatables.php
migrations/2022_05_08_151842_medals.php
migrations/2022_05_15_150935_updated_orders_table.php
migrations/2022_05_15_152610_create_plans_table.php
migrations/2022_05_21_155745_financials.php
migrations/2022_05_23_062300_messages.php
migrations/2022_05_26_113755_create_blocks_table.php
migrations/2022_05_30_143923_create_bad_words_table.php
migrations/2022_06_11_034637_cards.php
migrations/2022_06_11_034806_identity.php
migrations/2022_10_26_152017_create_sms_token.php
migrations/2022_11_14_220451_addclms_allow_permisions.php
migrations/2023_06_19_115440_add_receive_sms_field_to_users_table.php
migrations/2023_06_22_000658_add_code_melli_to_users_table.php
migrations/2023_09_16_232609_create_competition_restrictions_table.php
migrations/2023_09_22_052424_add_profile_visibility_to_users_table.php
migrations/2023_09_22_091057_create_user_profile_games_table.php
migrations/2023_09_25_065031_change_loc_age_gender.php
migrations/2023_09_25_074057_change_publish_column_in_tweets_table.php
migrations/2023_10_19_012645_create_admin_notifications_table.php
migrations/2023_10_27_215247_add_delete_log.php
migrations/2023_11_01_025126_create_site_earn_log.php
migrations/2023_11_01_060539_edit_blog_posts.php
migrations/2023_11_01_080927_create_comment_report.php
migrations/2023_11_02_045029_create_competition_logs.php
migrations/2023_11_02_073402_create_user_logs.php
migrations/2023_11_07_094859_create_discount.php
migrations/2024_03_02_034521_competition_groups.php
migrations/2024_03_06_034951_participant_group.php
migrations/2024_03_06_160340_competition_group_matchings.php
migrations/2024_03_23_040304_create_match_time_conversation_table.php
migrations/2024_03_25_191851_add_step_colum_to_competition_table.php
migrations/2024_03_28_174925_create_league_weeks.php
migrations/2024_03_28_183143_create_league_matches.php
migrations/2024_04_15_185207_create_competition_bans_table.php
migrations/2024_04_22_052805_add_allow_send_s_m_scloum.php
migrations/2024_04_25_182553_add_additional_data_to_competition_logs_table.php
migrations/2024_07_16_043459_add_new_fields_to_users_table.php
migrations/2024_07_16_055501_add_deleted_at_to_users_table.php
migrations/2024_07_26_042317_add__v_i_p_to__user_table.php
migrations/2024_08_14_113321_create_complaints_table.php
migrations/2024_08_18_033049_create_competition_admins_table.php
migrations/2024_09_02_020243_create_table_matches_step_dead_line.php
migrations/2024_09_10_022207_create_competition_discount_codes_table.php
migrations/2024_09_27_033807_create_wallet_transactions_table.php
migrations/2024_10_19_011106_create_user_restrictions_table.php
migrations/2024_11_09_161808_create_create_user_reports_tables_table.php
migrations/2024_11_17_011426_create_permission_tables.php
migrations/2024_11_17_040344_create_routes_table.php
migrations/2025_05_24_175920_make_report_comment_morph_able.php
migrations/2025_08_23_002203_add_start_at_update_count_to_competitions_table.php
migrations/2025_09_03_173114_add_registration_deadline_to_competitions_table.php
migrations/2025_09_13_221531_add_elimination_mode_to_competitions_table.php
migrations/2025_09_18_000001_add_bracket_columns_to_matches_table.php
migrations/2025_09_19_182025_create_competition_manual_entries_table.php
migrations/2026_02_08_011127_create_views_table.php
migrations/2026_09_09_014706_add_repost_id_to_tweets_table.php
migrations/2026_09_10_015035_add_morphable_to_comment_report_table.php
migrations/2026_09_11_025746_make_comment_id_nullable_in_comment_report.php
migrations/2026_09_11_112114_add_message_to_comment_report_table.php
migrations/2026_09_25_000001_add_missing_columns_to_competitions_table.php
migrations/2026_09_25_000002_add_is_third_place_to_matches_table.php
migrations/2026_09_26_000001_add_gift_withdraw_to_orders_table.php
migrations/2026_09_26_000002_add_wallet_share_to_orders_table.php
migrations/2026_10_17_000001_add_has_video_to_blog_posts_table.php
migrations/2026_11_06_000001_create_match_result_proposals_table.php
migrations/2026_11_06_000002_add_approval_and_slider_to_competitions_table.php
migrations/2026_11_06_000003_create_competition_revisions_table.php
migrations/2026_11_12_000001_make_fake_matches_scores_nullable.php
migrations/2026_11_13_000001_add_start_at_update_count_column_to_competitions_table.php
migrations/2026_11_14_000001_add_permissions_to_competition_admins_table.php
migrations/2026_11_14_000002_move_chat_media_to_private_disk.php
migrations/2026_11_25_000001_add_comments_closed_to_tweets_table.php
seeders/CardSeeder.php
seeders/ChatSeeder.php
seeders/CitiesSeeder.php
seeders/CommentsSeeder.php
seeders/CompetitionSeeder.php
seeders/CountriesSeeder.php
seeders/DatabaseSeeder.php
seeders/DemoValuesSeeder.php
seeders/FrozenAssetsSeeder.php
seeders/IdentitySeeder.php
seeders/MediaSeeder.php
seeders/MetaSeeder.php
seeders/NotificationsDemoSeeder.php
seeders/OptionsSeeder.php
seeders/PagesSeeder.php
seeders/PlanSeeder.php
seeders/ProvincesSeeder.php
seeders/UserSeeder.php
```

### resources

```text
css/custom.css
css/font.css
css/reset.css
js/about.js
js/blog.js
js/braket.js
js/cat-tournoment-script.js
js/chats.js
js/complaints.js
js/functions.js
js/header-and-footer-script.js
js/matches.js
js/profile.js
js/qrcode.min.js
js/responsive.js
js/script-404.js
js/script-games.js
js/script-index.js
js/script-login.js
js/script-panel.js
js/single-blog.js
js/support.js
js/tinymce.min.js
js/tournament-live.js
js/vanillaEmojiPicker.js
lang/en/auth.php
lang/en/pagination.php
lang/en/passwords.php
lang/en/payments.php
lang/en/validation.php
lang/fa/auth.php
lang/fa/pagination.php
lang/fa/passwords.php
lang/fa/payments.php
lang/fa/reminders.php
lang/fa/validation.php
sass/404/404.scss
sass/about-us.scss
sass/blog.scss
sass/chats.scss
sass/competition-card.scss
sass/components/_notification-menu.scss
sass/components/_verified-tick.scss
sass/contact-us.scss
sass/faq/faq-creat.scss
sass/faq/faq-list.scss
sass/faq/faq.scss
sass/footer.scss
sass/games.scss
sass/general.scss
sass/header.scss
sass/index/content-index.scss
sass/index/sponser.scss
sass/index/tournaments-in-progress.scss
sass/leaderboard.scss
sass/login/login.scss
sass/megamenu-responsive.scss
sass/moderators.scss
sass/onboarding.scss
sass/panel/_tweet-comments.scss
sass/panel/account-setting.scss
sass/panel/account-settings.scss
sass/panel/award-badges.scss
sass/panel/awards.scss
sass/panel/chat-widget.scss
sass/panel/complaints.scss
sass/panel/create-match.scss
sass/panel/create-tournament.scss
sass/panel/dash-lists.scss
sass/panel/dashboard.scss
sass/panel/discount-codes.scss
sass/panel/edit-tournament.scss
sass/panel/empty.scss
sass/panel/favorite-matches.scss
sass/panel/finance.scss
sass/panel/financial-records.scss
sass/panel/history-game.scss
sass/panel/manage-tournament.scss
sass/panel/matches.scss
sass/panel/message.scss
sass/panel/my-competitions.scss
sass/panel/my-matches.scss
sass/panel/new-ticket.scss
sass/panel/notifications.scss
sass/panel/panel.scss
sass/panel/payment-result.scss
sass/panel/pro.scss
sass/panel/reply-ticket.scss
sass/panel/right-sidebar.scss
sass/panel/support.scss
sass/panel/tickets.scss
sass/panel/tinymce-styles.scss
sass/panel/tweet-detail.scss
sass/panel/wallet-page.scss
sass/panel/wallet.scss
sass/profile/champion-post.scss
sass/profile/competition-post.scss
sass/profile/profile.scss
sass/rankings.scss
sass/responsive.scss
sass/rules/rules.scss
sass/search.scss
sass/select.scss
sass/shared/_dash-modal.scss
sass/shared/_dash-toast.scss
sass/shared/_pagination.scss
sass/single-blog/baner.scss
sass/single-blog/breadcrumb.scss
sass/single-blog/comments.scss
sass/single-blog/post-comments.scss
sass/single-blog/post-page.scss
sass/single-blog/post.scss
sass/single-blog/single-blog.scss
sass/single-blog/socials.scss
sass/styles.scss
sass/tiny-content.scss
sass/tiny-post.scss
sass/tournament/beraket-tournoment.scss
sass/tournament/cat-tournament.scss
sass/tournament/popup-buy-tickets.scss
sass/tournament/tournament.scss
sass/tournaments.scss
views/admin/ACL/permission/list.blade.php
views/admin/ACL/permission/visit.blade.php
views/admin/ACL/role/list.blade.php
views/admin/ACL/user/add.blade.php
views/admin/User/checkoutsTab.blade.php
views/admin/User/financialManagementTab.blade.php
views/admin/User/financialTab.blade.php
views/admin/User/financialTab.php
views/admin/User/walletReportTab.blade.php
views/admin/add_notif.blade.php
views/admin/badwords/index.blade.php
views/admin/blog/blog_posts.blade.php
views/admin/blog/edit_blog_post.blade.php
views/admin/blog_posts.blade.php
views/admin/checkouts.blade.php
views/admin/comments.blade.php
views/admin/commentsReports.blade.php
views/admin/competition-review.blade.php
views/admin/competitions.blade.php
views/admin/discount/edit.blade.php
views/admin/discount/index.blade.php
views/admin/edit_blog_post.blade.php
views/admin/edit_competitions.blade.php
views/admin/edit_games.blade.php
views/admin/edit_page.blade.php
views/admin/events.blade.php
views/admin/faq.blade.php
views/admin/financials/income.blade.php
views/admin/financials/index.blade.php
views/admin/financials/wallet.blade.php
views/admin/frozenAssets/index.blade.php
views/admin/game_categories.blade.php
views/admin/game_consoles.blade.php
views/admin/games.blade.php
views/admin/home.blade.php
views/admin/identify.blade.php
views/admin/layouts/footer.blade.php
views/admin/layouts/head.blade.php
views/admin/layouts/header.blade.php
views/admin/layouts/master.blade.php
views/admin/layouts/notifications/notice.blade.php
views/admin/layouts/pagination.blade.php
views/admin/layouts/scripts.blade.php
views/admin/layouts/sidemenu.blade.php
views/admin/layouts/switcher.blade.php
views/admin/lists.blade.php
views/admin/locations.blade.php
views/admin/notifications.blade.php
views/admin/pages.blade.php
views/admin/plans/edit.blade.php
views/admin/plans/index.blade.php
views/admin/report/list.blade.php
views/admin/report/visit.blade.php
views/admin/role/list.blade.php
views/admin/role/visit.blade.php
views/admin/rules.blade.php
views/admin/settings/Vip.blade.php
views/admin/settings/settings.blade.php
views/admin/themeOptions.blade.php
views/admin/ticket.blade.php
views/admin/ticket/list.blade.php
views/admin/ticket/lists.blade.php
views/admin/ticket/visit.blade.php
views/admin/tickets.blade.php
views/admin/user.blade.php
views/admin/users.blade.php
views/admin/visits/index.blade.php
views/auth/layouts/_design_styles.blade.php
views/auth/layouts/_success_modal.blade.php
views/auth/layouts/helmet.blade.php
views/auth/layouts/master.blade.php
views/auth/login-confirm.blade.php
views/auth/login.blade.php
views/auth/oldregister.blade.php
views/auth/passwords/confirm.blade.php
views/auth/passwords/email.blade.php
views/auth/passwords/reset.blade.php
views/auth/register.blade.php
views/auth/send_token.blade.php
views/auth/verify-Token-v2.blade.php
views/auth/verify-Token.blade.php
views/auth/verify.blade.php
views/components/blog/big-post-component.blade.php
views/components/blog/big-post.blade.php
views/components/blog/item-list.blade.php
views/components/blog/item.blade.php
views/components/blog/itemList.blade.php
views/components/blog/post-list-item.blade.php
views/components/blog/small-post-component.blade.php
views/components/blog/small-post.blade.php
views/components/blog/video-badge.blade.php
views/components/comment-item.blade.php
views/components/comments.blade.php
views/components/competition-card.blade.php
views/components/match-time-conversation-b-t-n.blade.php
views/components/moderator-card.blade.php
views/components/pagination.blade.php
views/components/profile/report-btn.blade.php
views/components/su-card.blade.php
views/components/tournament-award-tab.blade.php
views/components/tournament-card.blade.php
views/components/tournament/resualt-tab/show-matches-of-season.blade.php
views/errors/404.blade.php
views/frontend/about.blade.php
views/frontend/blog-archive.blade.php
views/frontend/blog-category.blade.php
views/frontend/blog-tags.blade.php
views/frontend/blog.blade.php
views/frontend/chat.blade.php
views/frontend/chats.blade.php
views/frontend/competitions.blade.php
views/frontend/contact.blade.php
views/frontend/dashboard/CompetitionCoupon/list.blade.php
views/frontend/dashboard/CompetitionCoupon/show.blade.php
views/frontend/dashboard/CompetitionDiscount/add.blade.php
views/frontend/dashboard/CompetitionDiscount/list.blade.php
views/frontend/dashboard/CompetitionDiscount/show.blade.php
views/frontend/dashboard/CompetitionsTypes/ExtraBtnActions.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/EliminationMatches.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/EliminationMatchesDouble.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/GroupMatches.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/LeagueMatchItems.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/LeagueMatches.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/_empty.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/_row.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/_stage-foot.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/_stage-head.blade.php
views/frontend/dashboard/CompetitionsTypes/Matches/_table.blade.php
views/frontend/dashboard/CompetitionsTypes/SetResultBTN.blade.php
views/frontend/dashboard/CompetitionsTypes/allow_to_next_tournament.blade.php
views/frontend/dashboard/CompetitionsTypes/elimination-tournament.blade.php
views/frontend/dashboard/CompetitionsTypes/group-tournament.blade.php
views/frontend/dashboard/CompetitionsTypes/league-tournament.blade.php
views/frontend/dashboard/Complaint/list.blade.php
views/frontend/dashboard/Complaint/show.blade.php
views/frontend/dashboard/Js/tournament_CheckAwards.blade.php
views/frontend/dashboard/Js/tournament_validations.blade.php
views/frontend/dashboard/awards.blade.php
views/frontend/dashboard/ban-users.blade.php
views/frontend/dashboard/blockLists.blade.php
views/frontend/dashboard/callback.blade.php
views/frontend/dashboard/checkout-financial-records.blade.php
views/frontend/dashboard/complete-profile.blade.php
views/frontend/dashboard/create-tournament-new.blade.php
views/frontend/dashboard/create-tournament.blade.php
views/frontend/dashboard/create-tournament/_head.blade.php
views/frontend/dashboard/create-tournament/_script.blade.php
views/frontend/dashboard/dashboard.blade.php
views/frontend/dashboard/draft-tournament.blade.php
views/frontend/dashboard/edit-tournament.blade.php
views/frontend/dashboard/favorite-blogs.blade.php
views/frontend/dashboard/favorite-matches.blade.php
views/frontend/dashboard/financial-records.blade.php
views/frontend/dashboard/financial-recordsOld.blade.php
views/frontend/dashboard/following-users.blade.php
views/frontend/dashboard/history-game.blade.php
views/frontend/dashboard/layouts/checkBoxSections.blade.php
views/frontend/dashboard/layouts/empty.blade.php
views/frontend/dashboard/layouts/header.blade.php
views/frontend/dashboard/layouts/left-sidebar.blade.php
views/frontend/dashboard/layouts/location.blade.php
views/frontend/dashboard/layouts/master.blade.php
views/frontend/dashboard/layouts/restrictions.blade.php
views/frontend/dashboard/layouts/sidebar.blade.php
views/frontend/dashboard/layouts/user_profile_drop_down.blade.php
views/frontend/dashboard/manage-tournament/_admins.blade.php
views/frontend/dashboard/manage-tournament/_alerts.blade.php
views/frontend/dashboard/manage-tournament/_announcements.blade.php
views/frontend/dashboard/manage-tournament/_gallery.blade.php
views/frontend/dashboard/manage-tournament/_head.blade.php
views/frontend/dashboard/manage-tournament/_manage.blade.php
views/frontend/dashboard/manage-tournament/_script.blade.php
views/frontend/dashboard/manage-tournament/_settings-limited.blade.php
views/frontend/dashboard/manage-tournament/_settings.blade.php
views/frontend/dashboard/manage-tournament/_winner.blade.php
views/frontend/dashboard/myCompetitions.blade.php
views/frontend/dashboard/myMatches.blade.php
views/frontend/dashboard/notifications.blade.php
views/frontend/dashboard/partials/acs-game-row.blade.php
views/frontend/dashboard/partials/acs-text-field.blade.php
views/frontend/dashboard/partials/acs-upload.blade.php
views/frontend/dashboard/partials/audio-player-script.blade.php
views/frontend/dashboard/partials/award-badge-champion.blade.php
views/frontend/dashboard/partials/award-badge-second.blade.php
views/frontend/dashboard/partials/award-badge-third.blade.php
views/frontend/dashboard/partials/award-crown.blade.php
views/frontend/dashboard/partials/comments-feed.blade.php
views/frontend/dashboard/partials/competition-post-body.blade.php
views/frontend/dashboard/partials/competition-post.blade.php
views/frontend/dashboard/partials/ct-select-enhance.blade.php
views/frontend/dashboard/partials/dl-confirm-modal.blade.php
views/frontend/dashboard/partials/dl-pager-script.blade.php
views/frontend/dashboard/partials/feed-card-styles.blade.php
views/frontend/dashboard/partials/fin-otp.blade.php
views/frontend/dashboard/partials/fin-table-scripts.blade.php
views/frontend/dashboard/partials/fin-toolbar.blade.php
views/frontend/dashboard/partials/fin-withdraw-modals.blade.php
views/frontend/dashboard/partials/fin-withdraw-scripts.blade.php
views/frontend/dashboard/partials/friend-card.blade.php
views/frontend/dashboard/partials/post-footer.blade.php
views/frontend/dashboard/partials/post-interactions-script.blade.php
views/frontend/dashboard/partials/posts-feed.blade.php
views/frontend/dashboard/partials/private-profile.blade.php
views/frontend/dashboard/partials/tweet-comment.blade.php
views/frontend/dashboard/pro.blade.php
views/frontend/dashboard/settings.blade.php
views/frontend/dashboard/suggested-users.blade.php
views/frontend/dashboard/ticket.blade.php
views/frontend/dashboard/tickets.blade.php
views/frontend/dashboard/tournament.blade.php
views/frontend/dashboard/tweet.blade.php
views/frontend/dashboard/user-profile.blade.php
views/frontend/dashboard/usergames.blade.php
views/frontend/dashboard/wallet-financial-records.blade.php
views/frontend/dashboard/wallet.blade.php
views/frontend/faq-create.blade.php
views/frontend/faq-list.blade.php
views/frontend/faq.blade.php
views/frontend/form.blade.php
views/frontend/global-scripts.blade.php
views/frontend/hashtag/suggest.blade.php
views/frontend/home.blade.php
views/frontend/home/partials/_best_players.blade.php
views/frontend/home/partials/_blog_posts.blade.php
views/frontend/home/partials/_bp_custom_card.blade.php
views/frontend/home/partials/_community_hero.blade.php
views/frontend/home/partials/_cta.blade.php
views/frontend/home/partials/_popular_games.blade.php
views/frontend/home/partials/_rankings_slider.blade.php
views/frontend/home/partials/_styles.blade.php
views/frontend/home/partials/_top_hosts.blade.php
views/frontend/home/partials/_why_atorit.blade.php
views/frontend/iframe-tournament.blade.php
views/frontend/layouts/Competition/EliminationInfo/BracketTab.blade.php
views/frontend/layouts/Competition/EliminationInfo/RankingTab.blade.php
views/frontend/layouts/Competition/EliminationInfo/ResultTab.blade.php
views/frontend/layouts/Competition/GroupingInfo/BracketTab.blade.php
views/frontend/layouts/Competition/GroupingInfo/RankingTab.blade.php
views/frontend/layouts/Competition/GroupingInfo/ResultTab.blade.php
views/frontend/layouts/Competition/LeagueInfo/BracketTab.blade.php
views/frontend/layouts/Competition/LeagueInfo/RankingTab.blade.php
views/frontend/layouts/Competition/LeagueInfo/ResultTab.blade.php
views/frontend/layouts/alerts.blade.php
views/frontend/layouts/blog_pagination.blade.php
views/frontend/layouts/footer.blade.php
views/frontend/layouts/header.blade.php
views/frontend/layouts/header2.blade.php
views/frontend/layouts/helmet.blade.php
views/frontend/layouts/master.blade.php
views/frontend/layouts/tournament.blade.php
views/frontend/layouts/tweets/PublishTweet.blade.php
views/frontend/layouts/tweets/ShowDetails/PublishTweet.blade.php
views/frontend/layouts/tweets/ShowDetails/actions.blade.php
views/frontend/layouts/tweets/ShowDetails/senderInfo.blade.php
views/frontend/layouts/tweets/ShowDetails/showUserTags.blade.php
views/frontend/layouts/tweets/audio.blade.php
views/frontend/layouts/tweets/champion-body.blade.php
views/frontend/layouts/tweets/champion.blade.php
views/frontend/layouts/tweets/competition.blade.php
views/frontend/layouts/tweets/photo.blade.php
views/frontend/layouts/tweets/replies.blade.php
views/frontend/layouts/tweets/repost.blade.php
views/frontend/layouts/tweets/samFiledInEachTweetType.blade.php
views/frontend/layouts/tweets/sameFiledInEachTweetType.blade.php
views/frontend/layouts/tweets/showHashtags.blade.php
views/frontend/layouts/tweets/showUserTags.blade.php
views/frontend/layouts/tweets/submitTypes/TweetTypes.blade.php
views/frontend/layouts/tweets/submitTypes/samFiledInEachTweetType.blade.php
views/frontend/layouts/tweets/submitTypes/sameFiledInEachTweetType.blade.php
views/frontend/layouts/tweets/text.blade.php
views/frontend/layouts/tweets/video.blade.php
views/frontend/leaderboard/index.blade.php
views/frontend/leaderboard/partials/podium-card.blade.php
views/frontend/moderators.blade.php
views/frontend/onboarding/_stepper.blade.php
views/frontend/onboarding/done.blade.php
views/frontend/onboarding/games.blade.php
views/frontend/onboarding/layout.blade.php
views/frontend/onboarding/players.blade.php
views/frontend/page.blade.php
views/frontend/partials/blog-archive.blade.php
views/frontend/partials/blog-carousel.blade.php
views/frontend/partials/blog-featured.blade.php
views/frontend/partials/blog-latest-grid.blade.php
views/frontend/partials/blog-suggested.blade.php
views/frontend/partials/faq-directory-styles.blade.php
views/frontend/partials/moderator-cards.blade.php
views/frontend/partials/rules-directory-styles.blade.php
views/frontend/partials/search-cards-style.blade.php
views/frontend/partials/search-competition-card.blade.php
views/frontend/partials/search-user-card.blade.php
views/frontend/partials/tournament-cards.blade.php
views/frontend/profile-wizard.blade.php
views/frontend/profile.blade.php
views/frontend/rankings.blade.php
views/frontend/rule.blade.php
views/frontend/rules.blade.php
views/frontend/search.blade.php
views/frontend/single-blog.blade.php
views/frontend/single-game-players.blade.php
views/frontend/single-game.blade.php
views/frontend/single-tournament.blade.php
views/frontend/tariffs.blade.php
views/mail/otp.blade.php
views/mail/reset_password.blade.php
views/mail/verify_code.blade.php
```

### config

```text
analytics.php
api.php
app.php
auth.php
banks.php
broadcasting.php
cache.php
cors.php
database.php
filesystems.php
hashing.php
logging.php
mail.php
payment.php
permission.php
queue.php
services.php
session.php
sitemap.php
universal_ranking.php
view.php
visits.php
```

### tests

```text
CreatesApplication.php
Feature/CompetitionAdminTest.php
Feature/ExampleTest.php
Feature/MatchDeadlineTest.php
Feature/RouteTest.php
Feature/TweetCommentViewTest.php
TestCase.php
Unit/CompetitionLogLinkNormalizerTest.php
Unit/CompetitionRevisionDisplayTest.php
Unit/EliminationFinalMatchTest.php
Unit/ExampleTest.php
Unit/HandleCompetitionUpdateNotificationTest.php
Unit/ReopenAutoByesTest.php
Unit/TournamentWithdrawalDrawTest.php
Unit/UserObserverTest.php
```

### public

```text
.htaccess
.user.ini
assets/
index.php
main.js
mix-manifest.json
mix.js.map
robots.txt
sitemap.xsl
uploads/
web.config
```

## ۶. محدودیت
این موجودی برای کنترل پوشش آینده است. هیچ پیکربندی محیطی یا محتوای حساس، داده واقعی یا رمز در سند کپی نشده است. نام فایل‌های تکراری/قدیمی به معنی قابلیت فعال نیست. مسیرهای داخلی، بدون اجرای برنامه، از نظر دسترسی واقعی و ثبت نهایی تأیید نشده‌اند.

## ۷. تکمیل پوشش مرحله 04 — رابط عمومی

کد مرجع ثابت: `0a262abae578a272d10572332393ee8e72bf4a49`. شاخه مستندات: `docs/rewrite-analysis`.

| منبع | مسیرهای خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| routeهای عمومی | routes/web.php، routes/api.php | استخراج routeها، گروه‌ها، نام‌ها و عملیات مرتبط | ایستا؛ route:list اجرا نشده |
| کنترلرهای عمومی | Frontend/HomeController, CompetitionController, GameController, ProfileController, SearchController, RankingController, ModeratorController, BlogController, FAQController, RuleController, TagController, PageController | متدهای صفحه و queryهای اصلی/تعامل | انتخابی و تفصیلی برای صفحات اصلی |
| قالب‌های عمومی | frontend/home، competitions، single-tournament، iframe-tournament، single-game، single-game-players، profile، search، blog، blog-archive، single-blog، blog-category، blog-tags، leaderboard/index، moderators، faq-list، faq، faq-create، rules، rule، page، about، contact، tariffs | ساختار صفحه، فرم‌ها، شرط‌ها و تعامل‌ها | ایستا؛ رندر مرورگر اجرا نشده |
| قالب‌های مشترک | frontend/layouts/master، header2، header، footer، helmet، global-scripts | هدر/فوتر، تم، متادیتا، اسکریپت‌های سراسری | master از header2 استفاده می‌کند؛ header قدیمی صرفاً موجودی است |
| اجزای صفحه خانه | home/partials/* شامل rankings_slider، popular_games، best_players، top_hosts، community_hero، blog_posts، why_atorit و CTA | اجزای داده‌محور و تزئینی | خوانده شد |
| ساخت فرانت‌اند | package.json، webpack.mix.js، resources/js و resources/sass (فهرست) | ابزار build و وابستگی‌های اصلی | Mix/Webpack؛ Vite config در درخت مرجع مشاهده نشد |
| مدل‌های مرتبط | BlogPost، Game، Competition و User در مراحل قبلی | scopeها و روابط لازم برای نمایش عمومی | شواهد منتخب؛ داده واقعی بررسی نشده |

خروجی‌های مرحله: [PUBLIC-FRONTEND.md](PUBLIC-FRONTEND.md)، [PUBLIC-PAGES.md](PUBLIC-PAGES.md)، [reviews/04-public-frontend.md](reviews/04-public-frontend.md). هیچ فایل اجرایی، تست، migration، config یا داده‌ای تغییر نکرده است.


## ۸. تکمیل پوشش مرحله 05 — پنل کاربران

کد مرجع ثابت: \`0a262abae578a272d10572332393ee8e72bf4a49\`. شاخه مستندات: \`docs/rewrite-analysis\`.

| منبع | مسیرهای خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| مسیرها و میان‌افزار | routes/dashboard.php، routes/web.php، app/Providers/RouteServiceProvider.php، app/Http/Kernel.php | ۸۲ تعریف مسیر dashboard، گروه‌ها، نام‌ها، متدها و middleware | ایستا؛ route:list اجرا نشده |
| کنترلرهای داشبورد | Dashboard/HomeController، SettingController، UserProfileController، FollowingController، NotificationController، WalletController، PaymentsController، CompetitionController، MatchesController، AwardsController، ComplaintController، TicketController، UserBansController، CompetitionCouponController، ProController، CheckoutController، LogoutController | متدهای صفحه، queryها، عملیات و کنترل مالکیت منتخب | خوانده شد؛ پوشش عملیاتی ندارد |
| کنترلرهای مرتبط | Frontend/ProfileController، Frontend/ChatController، api/ChatController، Profile/BlockController، OnboardingController | پست، روابط، چت، فایل و onboarding | خوانده شد |
| سرویس‌ها و درخواست‌ها | TicketService، ComplaintService، PaymentService، OrderService، DiscountCodeService، TicketRequest، ComplaintReplyRequest، CompetitionDiscountRequest | پیوست، تیکت، شکایت، پرداخت و اعتبارسنجی منتخب | ایستا؛ مالی کامل به مرحله 08 |
| مدل‌ها | Tweet، Chat، Message، Ticket، Complaint، WalletTransaction، Order، FrozenAssets، CompetitionBan و UserProfileGame | روابط و رفتارهای لازم برای تحلیل پنل | شواهد منتخب؛ DB واقعی بررسی نشده |
| قالب‌های داشبورد | resources/views/frontend/dashboard/ (۱۰۳ فایل)، frontend/chats.blade.php، frontend/onboarding/* | layout، فرم‌ها، ناوبری، عملیات AJAX و وضعیت‌ها | ایستا؛ رندر مرورگر اجرا نشده |
| رسانه و رویداد | routes/channels.php، chat-media، TicketService storage، chat storage | کانال بلادرنگ و مسیر فایل‌ها | پیکربندی runtime بررسی نشده |

خروجی‌های مرحله: [USER-DASHBOARD.md](USER-DASHBOARD.md)، [USER-DASHBOARD-PAGES.md](USER-DASHBOARD-PAGES.md)، [reviews/05-user-dashboard.md](reviews/05-user-dashboard.md). هیچ فایل اجرایی، تست، migration، config یا داده‌ای تغییر نکرده است.


## ۹. تکمیل پوشش مرحله 06 — پنل مدیریت

کد مرجع ثابت: \`0a262abae578a272d10572332393ee8e72bf4a49\`. شاخه مستندات: \`docs/rewrite-analysis\`.

| منبع | مسیرهای خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| مسیرها و ثبت گروه | routes/admin.php، app/Providers/RouteServiceProvider.php | ۱۰۲ تعریف مستقیم، پیشوند، گروه‌ها، نام route و roleLabel | ایستا؛ route:list اجرا نشده |
| میان‌افزار و مجوز | AdminMiddleware، Privileges، Kernel، SyncRoutesToTable | نقش GOD/ADMIN، تولید Permission و missing Permission | ایستا؛ DB مجوزهای production نامشخص |
| کنترلرهای مدیریت | app/Http/Controllers/Admin/ (۳۴ فایل) | کاربران، ACL، مسابقه، مالی، تیکت، محتوا، بازی، تنظیمات، گزارش و رسانه | منابع منتخب و دامنه‌های اصلی خوانده شد |
| سرویس‌ها | ACLService، CompetitionApprovalService، IncomeService، TicketService و سرویس‌های پرداخت/سفارش مرتبط | تخصیص نقش، تأیید مسابقه، درآمد، تیکت و وابستگی‌های مالی | ایستا؛ مالی کامل به مرحله 08 |
| مدل‌ها | User، Ticket، Competition، FrozenAssets، Order، WalletTransaction، SiteEarn، ACL Permission/Privilege و مدل‌های محتوایی | مالکیت، scope نمایش تیکت، وضعیت و ارتباط‌ها | شواهد منتخب؛ DB واقعی بررسی نشده |
| قالب‌های مدیریت | resources/views/admin/ (۶۷ فایل) | layout، منو، داشبورد، فرم‌ها، تب کاربر، ACL، مالی، مسابقه، CMS و تنظیمات | ایستا؛ رندر مرورگر اجرا نشده |
| فرمان همگام‌سازی | app/Console/Commands/SyncRoutesToTable.php | ایجاد Permission از roleLabel | کد خوانده شد؛ فرمان اجرا نشد |

خروجی‌های مرحله: [ADMIN-DASHBOARD.md](ADMIN-DASHBOARD.md)، [ADMIN-DASHBOARD-ROUTES.md](ADMIN-DASHBOARD-ROUTES.md)، [reviews/06-admin-dashboard.md](reviews/06-admin-dashboard.md). هیچ فایل اجرایی، تست، migration، config یا داده‌ای تغییر نکرده است.


## ۱۰. تکمیل پوشش مرحله 07 — منطق کسب‌وکار

کد مرجع ثابت: `0a262abae578a272d10572332393ee8e72bf4a49`. شاخه مستندات: `docs/rewrite-analysis`.

| حوزه | منابع خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| ایجاد و چرخه عمر رقابت | CompetitionStrategyFactory، BaseCompetitionStrategy، CompetitionStore/Update، CompetitionService، CompetitionApprovalService، Competition، CompetitionModelTrait، CompetitionStatus و CompetitionApprovalStatus | ساخت، انتشار، revision، وضعیت و پایان | ایستا؛ داده و رفتار production بررسی نشده |
| ثبت‌نام و دعوت | BuyTicketCommand، CheckBanUser، Restrictions، InvitePlayerCommand، InviteUser strategies/validators/UserInviter، Invite، Participant، NotificationController | شرایط ثبت‌نام، سهمیه، دعوت و پذیرش/رد | ایستا؛ callback پرداخت و ادامه OTP ثبت‌نام‌نشده به مراحل 08/09 |
| تولید رقابت | ShuffleCompetitionCommand، MakeGroupsCompetitionCommand، DrawLeagueCompetitionCommand، NewStepCompetitionCommand، GameOrganizer، Elimination/Group/League strategies، CreateEliminationMatch listener | براکت، Bye، گروه، بازی‌های لیگ، صعود و مرحله بعد | ایستا؛ هیچ قرعه یا بازی ایجاد نشد |
| زمان و نتیجه | StartCompetitionCommand، SetTimeCompetitionCommand، SetTimeMatchCommand، SetResultCompetitionCommand، MatchResponseService، MatchDeadlineService، MatchResultProposal، MatchTimeConversation، MatchModelTrait | پیشنهاد، تأیید/رد، مهلت و auto-confirm | ایستا؛ job و scheduler اجرا نشد |
| رتبه و پایان | GroupRanking، WinnerRulesManager، AwardsManager، UniversalRanking GameMatch/Participant/GameConfig/Service، Competition placement/medal/award methods | محاسبه رتبه، جایگاه، مدال و اتصال جایزه | ایستا؛ رتبه یا جایزه واقعی محاسبه/ثبت نشد |
| انصراف و شکایت | TournamentWithdrawalPolicyCommand، CancelCompetitionCommand، ComplaintService، TicketController، ComplaintController، ComplaintStatus | انصراف، لغو، ثبت و رسیدگی شکایت | ایستا؛ هیچ عملیات مالی یا شکایت واقعی ایجاد نشد |
| شبکه اجتماعی | ProfileController، LikeController، User، Tweet، TweetObserver، CommentObserver، LikeablesObserver، NotificationController | انتشار پست، follow request، تعامل و moderation | انتخابی؛ رفتار کامل همه مسیرها/مخاطبان runtime بررسی نشده |
| پشتیبانی و گزارش | TicketService، UserReportController، UserReportCommandService، UserReportQueryService، ReportStatusEnum | ایجاد تیکت/گزارش و وضعیت‌ها | انتخابی؛ scope و داده عملیاتی بررسی نشده |
| رویداد و زمان‌بندی | EventServiceProvider، CompetitionObserver، ParticipateObserver، InviteObserver، MatchTimeConversationObserver، Competition/Match listeners، UpdateCompetitionStatusJob، AutoConfirmMatches، MatchDeadlineService، Console/Kernel | اثرات جانبی و وظایف دوره‌ای | ایستا؛ هیچ job/command اجرا نشد |

### محدودیت پوشش مرحله 07
- فایل‌ها و متدهای بالا برای استخراج گردش‌های اصلی و نقاط اتصال انتخاب شدند؛ همه بدنه‌های app خوانده نشده‌اند.
- تمام routeهای runtime، داده‌های واقعی، تنظیمات scheduler و وضعیت سرویس‌های خارجی بررسی نشده‌اند.
- آزمون خودکار، مرورگر، درخواست HTTP و عملیات واقعی اجرا نشده‌اند.
- جزئیات مالی و اتصال کامل callback پرداخت در مرحله 08، ارتباطات/صف در مرحله 09 و آزمون عملیاتی در مرحله 11 پیگیری می‌شود.
- خروجی تحلیلی این مرحله در [WORKFLOWS.md](WORKFLOWS.md) و [reviews/07-business-logic.md](reviews/07-business-logic.md) ثبت شده است.

هیچ فایل اجرایی، migration، config یا داده‌ای تغییر نکرده است.


## ۱۱. تکمیل پوشش مرحله 08 — سیستم مالی

کد مرجع ثابت: `0a262abae578a272d10572332393ee8e72bf4a49`. شاخه مستندات: `docs/rewrite-analysis`.

| حوزه | منابع خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| سفارش و اعتبارسنجی | OrderService، OrderValidator، OrderHandlerFactory، OrderableFactory و handlerهای wallet/competition/Pro | ایجاد سفارش، نوع محصول، مبلغ، تخفیف و handler | ایستا؛ سفارش ایجاد نشد |
| راهبرد پرداخت | PaymentService، PaymentDTO، BasePaymentStrategy، GatewayPayment، WalletPayment، CombinedPayment | مبلغ درگاه، کیف پول، gift، wallet_used و callback handoff | ایستا؛ پرداخت/درگاه اجرا نشد |
| callback | CallbackController، Order، PaymentStatuses | verify، dispatch، تأیید سفارش، refundWalletUsed و درآمد | ایستا؛ callback واقعی اجرا نشد |
| کیف پول | User، WalletTransaction، Dashboard WalletController، PaymentsController | wallet اصلی، giftWallet، سقف مصرف و انتقال هدیه | ایستا؛ مانده تغییر نکرد |
| FrozenAssets | FrozenAssets، FrozenAssetTypes، FrozenAssetStatus، CancellationAssets | ورودی رقابت، جایزه، لغو، برداشت و تخفیف | ایستا؛ freeze/refund واقعی انجام نشد |
| مالی رقابت | BuyTicketCommand، Competition، AwardsManager، CompetitionDependencyGetters، CancelCompetitionCommand | کمیسیون، ورودی، جایزه، لغو و بازپرداخت | ایستا؛ هیچ تراکنش اجرا نشد |
| برداشت | Dashboard CheckoutController، Admin CheckoutController، PaymentsController | درخواست جدید/قدیمی، تأیید/رد، بازپرداخت | ایستا؛ انتقال بانکی بررسی نشد |
| VIP و تخفیف | VIPService، VIPFeatures، CompetitionVIPFeatures، DiscountService، DiscountCodeVIPService، Plan/Discount/CompetitionDiscountCode و کنترلرها | خرید/تمدید، کمیسیون، کد عمومی و اختصاصی | ایستا؛ کد یا طرح مصرف نشد |
| درآمد و گزارش | IncomeService، SiteEarn، FinancialController، IncomeController، Financial | gross order، درآمد سایت و queryهای گزارش | ایستا؛ گزارش با داده production تطبیق نشد |
| schema مالی | migrations مربوط به orders، wallet_transactions، frozen_assets، financials، site_earn_log، discount، plans و competition_discount_codes؛ TABLE-DICTIONARY | نوع ستون، precision، status و اختلاف schema/code | فقط migration مخزن؛ schema production بررسی نشده |

### محدودیت پوشش مرحله 08
- منطق اصلی پرداخت و موجودی بررسی شد؛ همه درگاه‌ها و کدهای SDK بیرونی در این مرحله بازبینی نشدند.
- callback درگاه، وضعیت تراکنش بانکی، رسیدهای واقعی و عملیات تسویه دستی بررسی عملیاتی نشدند.
- تمام تغییرهای wallet/giftWallet در کل مخزن به صورت exhaustive جست‌وجو نشده‌اند؛ منابع بالا مسیرهای اصلی هستند.
- اختلاف wallet_used/wallet_share، وضعیت جدول financials و ستون‌های discount به تطبیق schema production نیاز دارند.
- آزمون محاسبه سقف‌ها، بازپرداخت، جایزه و reconciliation اجرا نشده است.
- جزئیات provider/webhook به مرحله 09 و امنیت/تطبیق DB به مرحله 11 منتقل شده‌اند.

خروجی تحلیلی این مرحله در [FINANCIAL-FLOWS.md](FINANCIAL-FLOWS.md) و [reviews/08-financial.md](reviews/08-financial.md) ثبت شده است. هیچ فایل اجرایی، migration، config یا داده‌ای تغییر نکرده است.


## ۱۲. تکمیل پوشش مرحله 09 — سرویس‌ها، رویدادها، صف و فایل

کد مرجع ثابت: `0a262abae578a272d10572332393ee8e72bf4a49`. شاخه مستندات: `docs/rewrite-analysis`.

| حوزه | منابع خوانده‌شده | سطح بررسی | وضعیت |
|---|---|---|---|
| وابستگی‌ها | composer.json | packageهای پرداخت، SMS، Socialite، JWT، Sanctum، broadcast، analytics، visits، sitemap و storage | فهرست dependency؛ نصب/runtime بررسی نشد |
| config ارتباطی | config/payment، services، mail، app، auth، queue، broadcasting، filesystems، analytics، visits، sitemap | defaultها، driverها، کلیدها و ساختار config | مقادیر حساس بازنشر نشدند؛ runtime و .env بررسی نشد |
| API و auth | routes/api.php، routes/web.php، Kernel.php، RouteServiceProvider، api/LoginController، api/RegisterController، Auth/LoginController، Auth/RegisterController، JwtMiddleware | middleware، Session، JWT، Sanctum، Socialite و OTP | تحلیل ایستا؛ درخواست API اجرا نشد |
| OTP/SMS | OTPService، SMSService، SmsToken، SmsToken migration، Auth LoginController، SmsChannel، NotifiableSmsTrait | ارسال/دریافت، انقضا، rate limit، provider و خطا | تحلیل ایستا؛ SMS/email ارسال نشد |
| Event/Listener | EventServiceProvider، BroadcastServiceProvider، app/Events، app/Listeners | event map، listenerها و قرارداد ShouldBroadcast | کلاس‌های منتخب خوانده شدند؛ event اجرا نشد |
| Observer | Observerهای Order، WalletTransaction، FrozenAssets، Competition، User، Participant، Ticket، Like، Tweet، Comment، Invite و MatchTimeConversation | side effectهای مدل و ایجاد Financial | تحلیل ایستا؛ مدل save نشد |
| Notification | SmsChannel، NewAnnouncement، CompetitionAnnouncements، MessageAddedNotification، WithdrawRequest، InactiveUserNotification، SendToAll، Admin NotificationController | کانال‌ها، صف و رفتار ارسال | تحلیل ایستا؛ اعلان ارسال نشد |
| Queue/Jobs | config/queue، UpdateCompetitionStatusJob، SendInactiveUserNotificationJob، AutoConfirmMatches، Console Kernel | driver، retry، after_commit و job schedule | تحلیل ایستا؛ worker اجرا نشد |
| فایل و رسانه | config/filesystems، Media، Admin MediaController، TicketService، api/ChatController، PrivateStorageController، TestAPI | public/private disk، upload، download و authorization | تحلیل ایستا؛ فایل خوانده/نوشته نشد |
| مهاجرت رسانه چت | 2026_11_14_000002_move_chat_media_to_private_disk.php | انتقال public به private و تغییر JSON پیام | فقط خوانده شد؛ اجرا نشد |
| Analytics/Sitemap | VisitController، SitemapService، RegistersViews، config/analytics، config/visits، config/sitemap | GA، visit tracking، sitemap و ping | تحلیل ایستا؛ سرویس خارجی فراخوانی نشد |
| Routeهای نگهداری | routes/web.php، routes/console.php، routes/channels.php | endpointهای Artisan، callback، channel و command | استخراج ایستا؛ هیچ endpoint فراخوانی نشد |

### محدودیت پوشش مرحله 09
- مقادیر .env، config cache، سرورهای فعال، حساب‌های provider و workerهای production بررسی نشده‌اند.
- هیچ اتصال به درگاه، SMS، SMTP، Google Analytics، Pusher، S3 یا Socialite انجام نشد.
- هیچ broadcast، notification، queue worker یا scheduler اجرا نشد.
- هیچ migration یا دستور Artisan اجرا نشد.
- storage واقعی، public uploads، private files، web server و CDN پیمایش نشدند.
- فایل‌های حساس/credential-like در config مشاهده شدند اما مقدارشان در مستندات درج نشد؛ بررسی امنیتی در مرحله 11 باقی است.
- وجود driver یا package به معنی فعال بودن آن در production نیست.

خروجی‌های تحلیلی این مرحله: [INTEGRATIONS.md](INTEGRATIONS.md)، [EVENTS-QUEUES-SCHEDULES.md](EVENTS-QUEUES-SCHEDULES.md)، [FILE-STORAGE.md](FILE-STORAGE.md) و [reviews/09-integrations.md](reviews/09-integrations.md).

## تکمیل پوشش مرحله 10 — نیازمندی‌های توسعه

منبع مستقل از کد: export خصوصی برد www.Atorit.com 2027، فایل XZQGVfdX - wwwatoritcom-2027.json، SHA-256: 61debc629d00c934a726fc72abfe29c6e6d6d8317a1c91ed5a578923037d9d6b. تمام 47 کارت، 14 شرح، 2 چک‌لیست و 22 رکورد متادیتای پیوست خوانده شدند. تصاویر پیوست و برد زنده بررسی نشدند. داده خام خصوصی در مخزن قرار نگرفت. تطبیق کارت‌ها با 25 دامنه و مستندات ایستای مراحل 01–09 در [DEVELOPMENT-REQUIREMENTS.md](DEVELOPMENT-REQUIREMENTS.md) و گزارش [reviews/10-development-requirements.md](reviews/10-development-requirements.md) ثبت شده است. این مرحله تحلیل درخواست توسعه است؛ هیچ کد یا داده عملیاتی تغییر نکرده است.

## تکمیل پوشش مرحله 11 — الزامات غیرعملکردی و انتقال

| منابع مستقیم کد مرجع | پوشش |
|---|---|
| config/database.php، cache.php، session.php، logging.php | driver و fallback، نشست، strict DB، لاگ و retention تعریف‌شده |
| app/Exceptions/Handler.php، app/Http/Middleware/VerifyCsrfToken.php | مدیریت خطا و استثناهای CSRF؛ بدون آزمون درخواست |
| phpunit.xml، tests/Feature/MatchDeadlineTest.php، CompetitionAdminTest.php، RouteTest.php | تنظیمات و سناریوهای تست منتخب؛ بدون اجرا |
| README.md و موجودی root/tests | محدودیت مستند استقرار و شمارش فایل‌های آزمون |
| DATA-MODEL، SECURITY-FINDINGS، FINANCIAL-FLOWS، FILE-STORAGE، INTEGRATIONS، EVENTS-QUEUES-SCHEDULES، DEVELOPMENT-REQUIREMENTS | بازخوانی شواهد مراحل قبلی و معیار پیشنهادی انتقال و کیفیت |

خروجی: [NON-FUNCTIONAL-REQUIREMENTS.md](NON-FUNCTIONAL-REQUIREMENTS.md)، [MIGRATION-PLAN.md](MIGRATION-PLAN.md)، [reviews/11-nonfunctional-transition.md](reviews/11-nonfunctional-transition.md). نسخه عملیاتی، schema واقعی، آمار بار، تنظیمات سرور و backup مشاهده نشده‌اند؛ تست/مهاجرت/restore انجام نشده. برنامه انتقال فقط پیشنهادی است.
