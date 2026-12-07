# مدل داده آتوریت — تحلیل وضع موجود (AS-IS)

شناسه: AT-RW-DATA-002 | نسخه 0.2.0 | تاریخ: 2026-12-04  
مرحله: 02 | مرجع: [راهنما](ANALYSIS-GUIDE.md)، [نقشه سیستم](SYSTEM-MAP.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)

## ۱. دامنه، پوشش و وضعیت
- 117/117 فایل migration خوانده شدند؛ پیوست‌های [مهاجرت‌ها](data/migrations/) تعریف‌ها و تغییرات up را با مسیر، SHA و شماره خط ثبت می‌کنند.
- 93/93 فایل app/Models خوانده شدند؛ 76 کلاس مشتق از مدل (شامل کلاس‌های کمکی/قدیمی و مدل permission)، 14 فایل دسته Enum و 3 Trait. پیوست‌های [مدل‌ها](data/models/) جدول صریح یا پیش‌فرض، متدها، روابط، casts و fillable را به شکل ایستا ثبت می‌کنند.
- 82 نام لفظی Schema::create و 5 نام پویا طبق config/permission.php (teams=false)؛ مجموع 87 نام جدول دارای تعریف ساخت در کد. جدول داخلی migrations و جدول‌های ایجادشده خارج از migrationهای مخزن در این عدد نیستند. هیچ migration یا آزمون پایگاه داده اجرا نشده است.
- [فرهنگ داده جدول‌محور](data/TABLE-DICTIONARY.md) شواهد ستون‌ها، نوع، default، nullable، FK، index و تغییرات را به ترتیب فایل بر اساس نام جدول مرتب می‌کند. این استخراج جایگزین SQL نهایی یا طرحواره واقعی نیست؛ بعضی روابط/اعلان‌ها چندخطی یا پویا هستند.
- کلیدهای خارجی فقط در صورت تعریف معتبر روی Blueprint در حد کد تأیید می‌شوند. هر رابطه Eloquent الزاماً FK پایگاه داده نیست؛ رابطه مفهومی در نمودار با قید اجرایی اشتباه نشود.
- طرحواره تولید، تعداد رکورد، nullability واقعی، collation، همه meta keyهای موجود در داده، تنظیمات درایور و تاریخچه migration هنوز در دسترس نیستند. نتیجه این مرحله «تحلیل ایستای مخزن» است.

## ۲. کاتالوگ منطقی ۸۷ جدول
تقسیم‌بندی زیر یک مالکیت تحلیلی اولیه به منظور جلوگیری از شمارش تکراری است. جداول مشترک مانند meta, categories, media و notifications در چند ماژول استفاده می‌شوند. هیچ جدول صرفاً به دلیل قدیمی بودن حذف نمی‌شود.

| شناسه | خوشه | تعداد | ماژول‌های مرتبط | نام جدول |
|---|---|---:|---|---|
| DAT-01 | هویت، حساب و دسترسی | 14 | MOD-002,003,023 | `users`، `password_resets`، `sms_token`، `identity`، `cards`، `user_restrictions`، `user_profile_games`، `unregistered_users`، `privileges`، `permissions`، `roles`، `model_has_permissions`، `model_has_roles`، `role_has_permissions` |
| DAT-02 | جغرافیا و کاتالوگ بازی | 8 | MOD-007,023 | `countries`، `provinces`، `cities`، `games`، `consoles`، `categories`، `categorizables`، `consolables` |
| DAT-03 | تورنمنت و شرکت‌کننده | 11 | MOD-008,009,010,011 | `competitions`، `events`، `participants`، `invites`، `competition_restrictions`، `competition_bans`، `competition_admins`، `competition_revisions`، `competition_manual_entries`، `competition_logs`، `clans` |
| DAT-04 | موتور بازی و نتیجه | 9 | MOD-012,013 | `matches`، `competition_groups`، `participant_group`، `group_matches`، `league_weeks`، `league_matches`، `matches_step_dead_line`، `match_time_conversations`، `match_result_proposals` |
| DAT-05 | رتبه و جوایز | 1 | MOD-014 | `medals` |
| DAT-06 | مالی و اشتراک | 9 | MOD-016,017,018 | `orders`، `orderables`، `financials`، `frozen_assets`، `wallet_transactions`، `site_earn_log`، `plans`، `discount`، `competition_discount_codes` |
| DAT-07 | شبکه اجتماعی | 8 | MOD-004,005,020 | `tweets`، `comments`، `commentables`، `likeables`، `blocks`، `comment_report`، `user_reports`، `bad_words` |
| DAT-08 | پیام‌رسان | 3 | MOD-006 | `chats`، `chatables`، `messages` |
| DAT-09 | پشتیبانی و شکایت | 3 | MOD-015,019 | `tickets`، `ticket_messages`، `complaints` |
| DAT-10 | محتوا و کشف | 11 | MOD-001,022 | `blog_posts`، `blog_postables`، `pages`، `faq`، `rules`، `lists`، `tags`، `taggables`، `media`، `shortlinks`، `email_feed` |
| DAT-11 | زیرساخت، اعلان و آمار | 10 | MOD-021,024,025 | `meta`، `options`، `notifications`، `adminNotifications`، `activity_log`، `user_logs`، `chart_data`، `views`، `visits`، `failed_jobs` |

**موارد خارج از 87:** `fake_matches` مدل و ALTER شرطی دارد ولی CREATE در 117 فایل یافت نشد؛ `user` در ALTER مربوط به VIP آمده ولی CREATE آن یافت نشد و مدل User به users اشاره می‌کند. مدل Announcement به announcement، ComplaintCategory به جدول پیش‌فرض complaint_categories و کلاس قدیمی create_user_reports_table به نام پیش‌فرض خود اشاره می‌کنند؛ CREATE متناظر در این مهاجرت‌ها یافت نشد. Discount روابط pivot با competition/province/city دارد و Page رابطه belongsToMany با User؛ وجود pivotهای متعارف مربوطه نیازمند بررسی تولید/کد فراخوان است. User::checkouts() به Checkout اشاره دارد؛ فایل مدل متناظر و CREATE در محدوده موجودی دیده نشد. این موارد نشانه شکاف یا کد قدیمی‌اند، نه اثبات وجود جدول در تولید.

## ۳. قراردادهای داده مهم (وضع موجود)

### DAT-01: هویت و دسترسی
- users.id عددی؛ username یکتا و اجباری، phone و email یکتا و nullable؛ تاریخ تأیید جدا، password، provider، موقعیت مکانی nullable با FK set null، socials به صورت JSON، نوع کاربر، وضعیت، last_seen، rank رشته‌ای و wallet عدد صحیح بدون علامت.
- تغییرات: مجوز فعالیت اجتماعی/رقابتی، receive_sms، code_melli، cart_number، profile_visibility، پرچم‌های تغییر اطلاعات، inactive، softDeletes. User دارای SoftDeletes و HasRoles است. تعریف is_VIP در ALTER به user (مفرد) اشاره دارد؛ وضعیت واقعی ستون باید روشن شود.
- identity و cards شناسه UUID دارند؛ اولی key/value/status و دومی نام، شبا و حساب بانکی/status. اطلاعات حساس؛ سیاست دسترسی و حداقل داده قابل انتقال باید مستقل تعریف شود.
- user_profile_games: user_id، console_id، account_name و unique(account_name,console_id)، FK صریح user_id. وجود console_id در مدل رابطه با Console را نشان می‌دهد، FK کنسول در مهاجرت دیده نشد.
- user_restrictions، password_resets، sms_token، و پنج جدول Spatie + privileges؛ کلید نام/guard، pivot نقش/مجوز و model_type. نقش سراسری با competition_admins متفاوت است.

### DAT-02 و DAT-03: بازی و مسابقه
- countries → provinces → cities (FK و cascade در جداول جغرافیا). games.slug یکتا؛ categories.parent_id رابطه درختی در مدل؛ categorizables و consolables روابط چندریختی.
- competitions.id عددی؛ مالک user_id اجباری FK cascade، game_id و event_id nullable با set null، موقعیت مکانی، title/slug یکتا، entry_price رشته‌ای، type رشته، status کوچک با default 0 در مهاجرت اولیه، capacity، publish/is_online/is_public/is_team، زمان شروع/پایان.
- تغییرات: step، want_send_sms، registration_deadline، elimination_mode با default single، third_place/is_fake، approval_status/note/approved_at/approved_by، show_in_slider/slider_order و start_at_update_count. plans و tags در fillable مدل دیده شدند ولی اعلان ستون متناظر در مهاجرت‌های بررسی‌شده مشاهده نشد؛ بررسی schema و مسیر نوشتن ضروری است.
- participants.id از نوع UUID؛ competition_id nullable و FK set null؛ participant_type/id با morphs؛ status، placement و quota. مدل User و Unregistered را برای participant پشتیبانی می‌کند. تیم/کلن در داده اولیه مشاهده شده اما جریان واقعی تیم هنوز اثبات نشده.
- competition_admins رابطه رقابت و کاربر؛ inviter_id nullable با FK nullOnDelete، permissions JSON، status و unique(competition_id,user_id) از مهاجرت 2026-11-14.
- competition_revisions: رقابت، درخواست‌دهنده، payload/media JSON، وضعیت، بررسی‌کننده، زمان و یادداشت؛ index(competition_id,status). تغییر تأیید انتشار از وضعیت اجرایی جدا.
- competition_bans، competition_restrictions، invites و competition_logs به دامنه ثبت‌نام، نظارت و تاریخچه مربوطند. competition_manual_entries در مهاجرت فقط id/timestamps دارد؛ فعال بودن قابلیت ثبت دستی اثبات نشده.

### DAT-04: موتور مسابقه
| جدول | کلید اصلی | مرجع اصلی | داده کلیدی |
|---|---|---|---|
| matches | UUID | competition_id | host_id/guest_id UUID nullable، score رشته، winner رشته، status، step، زمان‌ها، is_final، bracket/bracket_round و is_third_place |
| group_matches | عددی | competition_id, group_competition_id | host/guest UUID با FK به participants، score/winner/status/time |
| league_matches | عددی | competition_id, league_weeks_id | host/guest UUID با FK به participants، score/winner/status/time |
| competition_groups | عددی | competition_id | group_name |
| participant_group | طبق migration | group_id، participant_id، user_id | عضویت گروه و allow_to_go_next_step |
| league_weeks | عددی | competition_id | week |
| matches_step_dead_line | عددی | competition_id (رابطه مدل؛ FK در migration نیست) | step، end_at |
| match_time_conversations | طبق migration | matchable_type/id، participant/user | مذاکره زمان و وضعیت |
| match_result_proposals | عددی | matchable_type/id رشته، competition_id، user_id، responder_id | host_score/guest_score عدد کوچک nullable، winner، status؛ index مرکب morph |

مدل LeagueMatch جدول پیش‌فرض league_matches دارد؛ خط group_matches در فایل آن کامنت است. MatchModelTrait رابطه چندریختی پیشنهاد زمان، پیشنهاد نتیجه و شکایت را تعریف می‌کند. اختلاف نوع PK میان قالب‌های رقابت برای مهاجرت و مرجع matchable حیاتی است. در matches میزبان/مهمان UUID nullable هستند و FK صریح برای آن‌ها در migration ساخت مشاهده نشد؛ در گروه/لیگ FK تعریف شده. winner رشته‌ای است و مدل از آن برای رابطه با Participant نیز استفاده می‌کند؛ مقادیر واقعی باید تفکیک و اعتبارسنجی شوند.

### DAT-05: رتبه و جوایز
- medals → competitions و participants؛ placement، type، has_prize، index(placement,has_prize). غلط املایی unsigedInteger در migration ساخت (نیازمند بررسی macro/اجرای واقعی).
- rank در users به صورت رشته و rankingData در games به صورت متن؛ مدل‌های User و Competition، سرویس Ranking و UniversalRanking داده رتبه/مهارت را پردازش می‌کنند. ذخیره تاریخی و کلیدهای meta در مرحله 07 استخراج تکمیلی می‌شوند. جدول مستقل Awards/Rank در فهرست CREATE مشاهده نشد؛ awards یک قابلیت است، نه نام جدول اثبات‌شده.

### DAT-06: مالی و اشتراک
| محل داده | نوع/معنا در کد |
|---|---|
| users.wallet | unsignedBigInteger، default 0 |
| meta: giftWallet | value متن؛ User::getGiftWallet() آن را float می‌خواند و updateGiftWallet() در meta ذخیره می‌کند |
| competitions.entry_price | string، default 0 |
| orders | payed/real_amount/discount عدد صحیح، payment_id چار 32 index (نه unique در تعریف اولیه)، payed_for و payed_for_id، status، driver، invoice_details و transaction_result متن |
| orders.gift_withdraw, wallet_share | bigInteger، default 0 |
| wallet_transactions.amount | decimal(15,2)، type کوچک، transactionable_type/id، data متن |
| frozen_assets.amount | string، default '0'؛ user_id، competition_id، type/status |
| site_earn_log.amount/type | float؛ earnable چندریختی |
| competition_discount_codes.amount | float؛ code unique، status و owner/competition |
| plans | name، amount، days |
| financials | user_id، financialable_type/id؛ مدل نوع مالی را به سفارش/کیف پول/دارایی مسدود مرتبط می‌کند |

- WalletTransaction: CREDIT=0 و DEBIT=1. داده JSON در data شامل walletBalance در accessor مدل است. Order::product() به payed_for و payed_for_id متصل است و orderables رابطه چندریختی مستقل دارد.
- Order مدل wallet_used را fillable اعلام کرده اما migration ستون wallet_share را افزوده است؛ معنا و استفاده این دو نام باید بررسی شود.
- دارایی مسدود از کاربر و مسابقه FK cascade دارد؛ سفارش و تراکنش کاربر نیز cascade در تعریف دارند. برای سامانه جدید حذف سخت حساب نباید بدون سیاست نگهداری و تسویه داده مالی طراحی شود.
- واحد پولی، مقیاس گرد کردن، جهت تراکنش، برگشت، کارمزد و وضعیت موفقیت در مرحله 08 تعیین می‌شود. هیچ سقف یا فرمول مالی از روی نام فیلد به عنوان نیازمندی قطعی نقل نمی‌شود.

### DAT-07 تا DAT-10: اجتماع، پیام، پشتیبانی و محتوا
- tweets: from/to به users، parent_id self FK cascade، repost_id self FK nullOnDelete، type/content، publish و comments_closed. views چندریختی برای شمارش بازدید؛ likes در likeables با action/value و target morph. blocks دارای unique(blocker_id,blocked_id).
- comments: user، parent_id و morph commentable؛ commentables نیز جدول جداگانه morph با comment_id. گزارش تخلف comment_report دارای comment_id و reportable_type/id؛ دو مهاجرت ساخت یک جفت ستون را اعلام می‌کنند و یکی مقادیر را بازپر می‌کند. user_reports رابطه reporter و reported_user، message و status.
- chats و messages شناسه UUID؛ messages.chat_id UUID nullable با FK set null، from_id عددی همراه from_type، reply_id عددی nullable، contentType و message متن. ناسازگاری reply_id عددی در صورت ارجاع به UUID پیام باید بررسی شود. chatables با chat_id و morph chatable عضویت را مدل می‌کند.
- migration 2026-11-14 رسانه چت را به دیسک private منتقل، JSON پیام را بازنویسی و فایل عمومی را حذف می‌کند. انتقال نسخه جدید باید checksum، نگهداری اصل و بررسی مجوز داشته باشد.
- tickets → users/competitions؛ ticket_messages → ticket/users؛ complaints → user, competitor_user, competition, ticket(nullable) و matchable string. دسته‌بندی ticket و FAQ از categories/categorizables.
- blog_posts، pages، faq، rules، lists (مدل Menu)، tags/taggables، media، shortlinks و email_feed. BlogPost مالک و دسته و تگ و نظر دارد؛ publish/slider/video/comment settings در مهاجرت‌ها و مدل‌ها. وجود email_feed صرفاً ساختار و نه عملیات ارسال اثبات شده.

### DAT-11: داده مشترک و روابط چندریختی
- meta: metable_type/id، key/value متن؛ متادیتا برای کاربران، مسابقات، بازی‌ها، سفارش‌ها/دارایی و سایر مدل‌ها بر اساس رابطه واقعی. Options: key unique و value متن؛ تنظیمات محیط و تجاری را باید جدا کرد.
- morphMap در AppServiceProvider شامل User، Game، Event، Competitions، Match، BlogPost، Page، FAQ، Unregistered، Ticket، Comment، Rule، FrozenAssets، Order و Tweet است. سایر نوع‌ها ممکن است FQCN ذخیره کنند. migration گزارش تخلف صراحتاً نام کلاس کامل Comment را می‌نویسد؛ انتقال باید alias و نام کلاس را با نوع PK درست یکسان‌سازی کند.
- سایر خانواده‌ها: participant، invited، commentable، likeable، notifiable، taggable، categorizable، consolable، chatable، orderable، financialable، earnable، reportable، matchable، transactionable، viewable و blog_postable.
- notifications داده متنی و notifiable morph؛ adminNotifications نام camelCase؛ activity_log و competition_logs و user_logs و chart_data و visits و views؛ بخشی از JSON و متن سریال‌شده. failed_jobs داده خطا و payload دارد و به عنوان داده تجاری برای انتقال پیش‌فرض نیست.

## ۴. ERD منطقی حوزه‌ای
نمودارها روابط منطقی منتخب‌اند؛ شامل همه ستون‌ها نیستند. فرهنگ داده منبع جزئیات است. رابطه morph با توضیح جدا از FK فیزیکی در نظر گرفته شود.

### رقابت
```mermaid
erDiagram
 USERS ||--o{ COMPETITIONS : owns
 GAMES o|--o{ COMPETITIONS : game
 EVENTS o|--o{ COMPETITIONS : event
 COMPETITIONS o|--o{ PARTICIPANTS : contains
 USERS ||--o{ PARTICIPANTS : morph_user
 UNREGISTERED_USERS ||--o{ PARTICIPANTS : morph_guest
 COMPETITIONS ||--o{ COMPETITION_ADMINS : delegates
 USERS ||--o{ COMPETITION_ADMINS : assigned
 COMPETITIONS ||--o{ COMPETITION_REVISIONS : revisions
 COMPETITIONS ||--o{ INVITES : invites
 COMPETITIONS ||--o{ COMPETITION_GROUPS : groups
 COMPETITION_GROUPS ||--o{ PARTICIPANT_GROUP : membership
 PARTICIPANTS ||--o{ PARTICIPANT_GROUP : membership
 COMPETITIONS ||--o{ LEAGUE_WEEKS : weeks
 COMPETITIONS ||--o{ MATCHES : elimination
 COMPETITION_GROUPS ||--o{ GROUP_MATCHES : group_games
 LEAGUE_WEEKS ||--o{ LEAGUE_MATCHES : league_games
 PARTICIPANTS ||--o{ MEDALS : receives
 COMPETITIONS ||--o{ MEDALS : awards
 COMPETITIONS ||--o{ COMPLAINTS : disputes
```
دو خط participants با User/Unregistered حالت‌های جایگزین morph هستند، نه الزام هم‌زمان. host/guest در هر جدول بازی به participant اشاره می‌کند. هر matchable از یکی از سه قالب بازی تشکیل می‌شود و می‌تواند چند پیشنهاد زمان/نتیجه و شکایت داشته باشد؛ نوع fake نیازمند تأیید.

### مالی
```mermaid
erDiagram
 USERS ||--o{ ORDERS : places
 USERS ||--o{ WALLET_TRANSACTIONS : wallet
 USERS ||--o{ FROZEN_ASSETS : holds
 COMPETITIONS o|--o{ FROZEN_ASSETS : reserves
 USERS ||--o{ FINANCIALS : history
 ORDERS ||--o{ ORDERABLES : items
 COMPETITIONS ||--o{ COMPETITION_DISCOUNT_CODES : discounts
 USERS ||--o{ COMPETITION_DISCOUNT_CODES : creates
 USERS ||--o{ CARDS : banking
```
financialable به Order/FrozenAssets/WalletTransaction، transactionable به نوع هدف و earnable به نوع درآمد وابسته‌اند. giftWallet در meta کاربر است. این نمودار مسیر حسابداری و توازن وجوه را اثبات نمی‌کند.

### اجتماع، پیام و پشتیبانی
```mermaid
erDiagram
 USERS ||--o{ TWEETS : writes
 TWEETS o|--o{ TWEETS : replies_or_reposts
 USERS ||--o{ LIKEABLES : reacts
 USERS ||--o{ COMMENTS : comments
 USERS ||--o{ BLOCKS : blocks
 USERS ||--o{ USER_REPORTS : reports
 CHATS o|--o{ CHATABLES : members
 CHATS o|--o{ MESSAGES : messages
 USERS ||--o{ MESSAGES : sender
 USERS ||--o{ TICKETS : opens
 TICKETS ||--o{ TICKET_MESSAGES : conversation
 COMPETITIONS o|--o{ TICKETS : related
 TICKETS o|--o{ COMPLAINTS : escalation
```
user/from_id، chatable، likeable، reportable و targetهای چندریختی باید در سطح مدل و نمونه داده کنترل شوند؛ کاردینالیتی نمودار بر اساس نقش مفهومی است.

## ۵. ناسازگاری‌ها و ریسک‌های مهاجرت (۱۳ مورد)
شناسه MIG-xxx برای ریسک/اقدام انتقال است؛ الزام طراحی نهایی هنوز تصویب نشده.

| شناسه | شاهد/مسئله | پیامد و اقدام لازم |
|---|---|---|
| MIG-001 | VIP migration شرط users ولی ALTER user؛ مدل User روی users | احتمال شکست نصب تازه یا فقدان ستون؛ تطبیق schema واقعی و تعیین منبع صحیح |
| MIG-002 | 2025-05-24 morphs(reportable) و 2026-09-10 ایجاد همان reportable_type/id | احتمال duplicate column، اختلاف FK/nullable و داده قدیمی؛ بازسازی تاریخچه و آزمون پاک |
| MIG-003 | matches_step_dead_line: hasTable(table_matches_step_dead_line) ولی CREATE(matches_step_dead_line) | شرط ناهماهنگ؛ بررسی قابلیت اجرای مجدد |
| MIG-004 | FakeMatch و ALTER شرطی fake_matches؛ Announcement/ComplaintCategory/Checkout و چند pivot/ستون فاقد CREATE متناظر | شکاف ساختار؛ استخراج schema واقعی، شناسایی مدل قدیمی و data migration هدفمند |
| MIG-005 | مدل Competition دارای plans/tags، Order دارای wallet_used و User دارای country در fillable؛ تعریف‌های متناظر در migration دیده نشد | احتمال drift، accessor یا ستون دستی؛ بررسی مسیر خواندن/نوشتن؛ انتقال کورکورانه ممنوع |
| MIG-006 | UUID در participant، matches، messages، cards، identity و chats در کنار PK عددی؛ matchable متفاوت؛ reply_id عددی در messages | احتمال شکستن ارجاعات؛ جدول نگاشت نوع/شناسه، آزمون orphan و تکرار |
| MIG-007 | morphMap alias و FQCN گزارش؛ روابط polymorphic و meta با value چندمعنا | یکسان‌سازی discriminator و نوع PK؛ نگاشت کلیدها و JSON، شمارش موارد نامعتبر |
| MIG-008 | wallet عدد صحیح، giftWallet متن/float، entry_price و frozen amount رشته، درآمد/تخفیف float و تراکنش decimal | خطر گردکردن/عدم تطبیق؛ تعریف واحد، مقیاس و ledger با آزمون توازن، عدم تبدیل خودکار |
| MIG-009 | cascade حذف user/competition روی سفارش، تراکنش، دارایی، لاگ و رقابت؛ User soft delete | خطر از دست رفتن تاریخچه؛ سیاست retention/ناشناس‌سازی و تحلیل حقوقی/مالی |
| MIG-010 | FKهای برخی migrationها به صورت زنجیره references/on روی unsignedBigInteger؛ نبود FK صریح در برخی روابط؛ typo unsigedInteger در medals | تضمین FK و نصب تازه نامشخص؛ بررسی macro/SQL واقعی، اصلاح قیود فقط بعد از پاک‌سازی داده |
| MIG-011 | score/winner رشته، proposal score عددی؛ status مسابقه default 0 در migration در برابر enum 1 تا 6؛ approval مستقل | حفظ مقادیر قدیمی و معنی دقیق؛ ماشین وضعیت، دسته‌بندی نامعتبر و سناریوهای رتبه |
| MIG-012 | مدارک و بانک و رمز و رسانه خصوصی؛ migration چت حذف منبع پس از کپی؛ hidden مدل User به‌تنهایی فقط remember_token را اعلام می‌کند | کنترل دسترسی/رمزنگاری/حذف امن؛ بررسی serialization API بدون ادعای افشای واقعی؛ آزمون copy و checksum قبل از حذف |
| MIG-013 | migration زمان‌بندی‌شده در Console/Kernel؛ تغییر داده approval، درج دسته، SQL خام و انتقال فایل | اجرای مرحله‌ای، idempotency، backup/restore، freeze یا delta sync، عدم اجرای migration تولید |

یافته‌های بالا شواهد کد و ریسک‌اند؛ خطای واقعی تولید، نقض امنیت یا ناتوانی اجرای fresh migration بدون اجرای مجاز اثبات نشده است.

## ۶. ترتیب پیشنهادی بررسی و انتقال (نه برنامه اجرایی مصوب)
1. اخذ فقط schema بدون داده حساس و فهرست migrationهای اجراشده؛ مقایسه نام جداول، ستون‌ها، نوع، collation، PK/FK/unique/index و جدول‌های خارج از مخزن.
2. آمار غیرشخصی و کنترل کیفیت: count، null، distinct، orphan، duplicate، JSON معتبر و نوع شناسه؛ داده‌های حساس در سند کپی نشوند.
3. تثبیت مدل مقصد پس از نیازمندی‌های 03–10؛ تصمیم برای حفظ/بازطراحی/آرشیو هر جدول، منبع حقیقت و نگاشت وضعیت/شناسه.
4. مهاجرت در محیط آزمون: داده مرجع جغرافیا/بازی/مجوز → حساب → رقابت/شرکت‌کننده/بازی → مالی و رتبه با ترتیب وابستگی دقیق → اجتماع و پیام/محتوا → فایل/اعلان و داده تاریخی منتخب. این ترتیب فقط مفهومی است؛ FK و اثر جانبی واقعی تعیین‌کننده‌اند.
5. کنترل تطبیق: مانده حساب و هدیه/مسدود، جمع پرداخت/استرداد، تعداد شرکت‌کننده/بازی/مدال و مالکیت، روابط orphan، وضعیت تأیید و محتوای فایل با checksum؛ شکست هر معیار حیاتی مانع انتشار باشد.
6. نسخه آزمایشی، پشتیبان و بازگشت آزموده‌شده، تأیید مالک محصول و مسئول مالی، سپس برنامه cutover. هیچ داده‌ای در این مرحله منتقل نشده.

## ۷. پیوست‌ها و تحویل
- [فرهنگ داده به تفکیک جدول](data/TABLE-DICTIONARY.md)
- [پیوست‌های ۸گانه مهاجرت‌ها](data/migrations/)
- [پیوست‌های ۶گانه مدل‌ها](data/models/)
- [گزارش مرحله 02](reviews/02-data-model.md)
- [پرسش‌های باز](OPEN-QUESTIONS.md)

مرحله 02 از نظر موجودی و خواندن فایل‌های مخزن تکمیل شده است. اعتبارسنجی schema تولید و معنای دقیق داده‌های پویا/قوانین مالی/وضعیت‌ها باز است. خروجی این سند مدل AS-IS مخزن است؛ مدل مقصد، تصمیم حفظ/حذف و دامنه MVP در این مرحله تصویب نمی‌شوند.
