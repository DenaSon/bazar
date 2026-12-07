# پیوست ردیابی — داده‌ها و مدل‌ها

AT-RW-TRC-DATA-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع: [TRACEABILITY.md](../TRACEABILITY.md)، [SRS.md](../SRS.md)، [DATA-MODEL.md](../DATA-MODEL.md)، [TABLE-DICTIONARY.md](../data/TABLE-DICTIONARY.md)، [MIGRATION-PLAN.md](../MIGRATION-PLAN.md).
کد مرجع ثابت 0a262abae578a272d10572332393ee8e72bf4a49. پیوند FR بیانگر استفاده/وابستگی یا شکاف نیازمندی است، نه الزام حفظ نام جدول یا اثبات عملکرد مدل. هر 87 نام CREATE شناخته‌شده در DATA-MODEL و هر 93 فایل Models در شش پیوست استخراج مرحله 02 ردیف دارد. enum/trait جزء شمار فایل مدل‌اند، نه جدول. نام جدول در کد یا migration معادل schema واقعی نیست.

## ۱. ردیابی جدول به نیازمندی

| شناسه | خانواده | نام جدول در فرهنگ داده | FR مرتبط | وضعیت/تصمیم پیشنهادی |
|---|---|---|---|---|
| DT-001 | DAT-01 | `users` | FR-006، FR-008، FR-012، FR-014، FR-015، FR-017، FR-018، FR-040، FR-074، FR-081، FR-109، FR-122 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-002 | DAT-01 | `password_resets` | FR-010 | موقت/امنیت؛ انتقال پیش‌فرض مصوب نیست |
| DT-003 | DAT-01 | `sms_token` | FR-007، FR-010، FR-083، FR-085، FR-113 | موقت/امنیت؛ انتقال پیش‌فرض مصوب نیست |
| DT-004 | DAT-01 | `identity` | FR-017، FR-110 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-005 | DAT-01 | `cards` | FR-017، FR-083، FR-084، FR-110 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-006 | DAT-01 | `user_restrictions` | FR-048، FR-109 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-007 | DAT-01 | `user_profile_games` | FR-016، FR-035 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-008 | DAT-01 | `unregistered_users` | FR-051 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-009 | DAT-01 | `privileges` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-010 | DAT-01 | `permissions` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-011 | DAT-01 | `roles` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-012 | DAT-01 | `model_has_permissions` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-013 | DAT-01 | `model_has_roles` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-014 | DAT-01 | `role_has_permissions` | FR-123 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-015 | DAT-02 | `countries` | FR-015، FR-125 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-016 | DAT-02 | `provinces` | FR-015، FR-125 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-017 | DAT-02 | `cities` | FR-015، FR-125 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-018 | DAT-02 | `games` | FR-033، FR-034، FR-035، FR-073 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-019 | DAT-02 | `consoles` | FR-034، FR-035 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-020 | DAT-02 | `categories` | FR-034، FR-104، FR-117، FR-118 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-021 | DAT-02 | `categorizables` | FR-034، FR-104، FR-117، FR-118 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-022 | DAT-02 | `consolables` | FR-034، FR-035، FR-041 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-023 | DAT-03 | `competitions` | FR-036، FR-037، FR-041، FR-043، FR-044، FR-045، FR-046، FR-048، FR-059 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-024 | DAT-03 | `events` | FR-215، FR-216، FR-121 | شاهد ساختاری؛ رفتار/نگهداشت نیازمند تصمیم |
| DT-025 | DAT-03 | `participants` | FR-048، FR-049، FR-050، FR-053، FR-054، FR-060، FR-061، FR-062، FR-075 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-026 | DAT-03 | `invites` | FR-050، FR-051 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-027 | DAT-03 | `competition_restrictions` | FR-048، FR-052 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-028 | DAT-03 | `competition_bans` | FR-052، FR-251 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-029 | DAT-03 | `competition_admins` | FR-055، FR-056، FR-057، FR-058 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-030 | DAT-03 | `competition_revisions` | FR-044، FR-124 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-031 | DAT-03 | `competition_manual_entries` | FR-047 | شاهد ساختاری؛ رفتار/نگهداشت نیازمند تصمیم |
| DT-032 | DAT-03 | `competition_logs` | FR-128، FR-039 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-033 | DAT-03 | `clans` | FR-204، FR-205، FR-206، FR-207 | شاهد ساختاری؛ رفتار/نگهداشت نیازمند تصمیم |
| DT-034 | DAT-04 | `matches` | FR-060، FR-064، FR-066، FR-068، FR-069، FR-070، FR-072 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-035 | DAT-04 | `competition_groups` | FR-061، FR-063 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-036 | DAT-04 | `participant_group` | FR-061، FR-063 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-037 | DAT-04 | `group_matches` | FR-061، FR-063، FR-066، FR-069 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-038 | DAT-04 | `league_weeks` | FR-062، FR-067، FR-070 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-039 | DAT-04 | `league_matches` | FR-062، FR-066، FR-070 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-040 | DAT-04 | `matches_step_dead_line` | FR-067، FR-071 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-041 | DAT-04 | `match_time_conversations` | FR-068، FR-071 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-042 | DAT-04 | `match_result_proposals` | FR-069، FR-071، FR-078 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-043 | DAT-05 | `medals` | FR-075 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-044 | DAT-06 | `orders` | FR-087، FR-088، FR-089، FR-090، FR-091، FR-095، FR-098، FR-101 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-045 | DAT-06 | `orderables` | FR-087، FR-091 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-046 | DAT-06 | `financials` | FR-081، FR-086، FR-096 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-047 | DAT-06 | `frozen_assets` | FR-082، FR-083، FR-084، FR-093، FR-094، FR-095 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-048 | DAT-06 | `wallet_transactions` | FR-081، FR-086، FR-089، FR-090، FR-095 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-049 | DAT-06 | `site_earn_log` | FR-092، FR-096 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-050 | DAT-06 | `plans` | FR-097، FR-098، FR-099 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-051 | DAT-06 | `discount` | FR-100 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-052 | DAT-06 | `competition_discount_codes` | FR-101 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-053 | DAT-07 | `tweets` | FR-019، FR-020، FR-021، FR-022، FR-023 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-054 | DAT-07 | `comments` | FR-022، FR-116، FR-107 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-055 | DAT-07 | `commentables` | FR-022، FR-116 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-056 | DAT-07 | `likeables` | FR-024، FR-026، FR-027 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-057 | DAT-07 | `blocks` | FR-025 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-058 | DAT-07 | `comment_report` | FR-106، FR-107 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-059 | DAT-07 | `user_reports` | FR-106، FR-107 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-060 | DAT-07 | `bad_words` | FR-108 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-061 | DAT-08 | `chats` | FR-028، FR-029، FR-030، FR-031، FR-032 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-062 | DAT-08 | `chatables` | FR-028، FR-029، FR-031 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-063 | DAT-08 | `messages` | FR-029، FR-030 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-064 | DAT-09 | `tickets` | FR-102، FR-104، FR-105 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-065 | DAT-09 | `ticket_messages` | FR-103، FR-104 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-066 | DAT-09 | `complaints` | FR-078، FR-079، FR-080 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-067 | DAT-10 | `blog_posts` | FR-115، FR-116، FR-117 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-068 | DAT-10 | `blog_postables` | FR-117 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-069 | DAT-10 | `pages` | FR-004، FR-118 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-070 | DAT-10 | `faq` | FR-118 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-071 | DAT-10 | `rules` | FR-118 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-072 | DAT-10 | `lists` | FR-119 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-073 | DAT-10 | `tags` | FR-022، FR-115، FR-117، FR-242 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-074 | DAT-10 | `taggables` | FR-115، FR-117 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-075 | DAT-10 | `media` | FR-120، FR-132 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-076 | DAT-10 | `shortlinks` | FR-005 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-077 | DAT-10 | `email_feed` | FR-016، FR-113 | شاهد ساختاری؛ رفتار/نگهداشت نیازمند تصمیم |
| DT-078 | DAT-11 | `meta` | FR-012، FR-014، FR-016، FR-041، FR-059، FR-061، FR-073، FR-074، FR-081، FR-085، FR-094، FR-098 | چندمعنا؛ نگاشت کلید به کلید باز |
| DT-079 | DAT-11 | `options` | FR-097، FR-099، FR-119، FR-125، FR-131 | چندمعنا؛ نگاشت کلید به کلید باز |
| DT-080 | DAT-11 | `notifications` | FR-111، FR-112، FR-113، FR-114 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-081 | DAT-11 | `adminNotifications` | FR-111، FR-114 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-082 | DAT-11 | `activity_log` | FR-128 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-083 | DAT-11 | `user_logs` | FR-128 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-084 | DAT-11 | `chart_data` | FR-127 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-085 | DAT-11 | `views` | FR-023، FR-126 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-086 | DAT-11 | `visits` | FR-126، FR-127 | نامزد انتقال/بازطراحی؛ schema مقصد باز |
| DT-087 | DAT-11 | `failed_jobs` | FR-134 | عملیاتی؛ عدم بازپخش پیش‌فرض |

شواهد CREATE/ALTER و خطوط ستون در [فرهنگ داده](../data/TABLE-DICTIONARY.md) به تفکیک نام جدول و [پیوست‌های migration](../data/migrations/) باقی مانده‌اند. 117 فایل migration منبع این فرهنگ‌اند؛ این مرحله برای تک‌تک migrationها نگاشت مستقل اضافه نمی‌کند. 13 ریسک MIG-001…013 به NFR-017/018/022، FRهای مالی/هویت/رقابت و طرح انتقال وابسته‌اند. جدول‌های بدون CREATE متناظر (user، fake_matches و موارد دیگر در MIG-004)، jobs و personal_access_tokens نیازمند تطبیق schema؛ به 87 جدول افزوده نشده‌اند. email_feed، events و clans شاهد ساختار هستند و وجود گردش کامل اثبات نشده است.

## ۲. ردیابی فایل‌های مدل، Enum و Trait

| شناسه | شاهد کد ثابت | پیوست استخراج | FR مرتبط | وضعیت |
|---|---|---|---|---|
| MD-001 | [app/Models/ACL/Permission.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ACL/Permission.php) | [001-016](../data/models/001-016.md) | FR-123 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-002 | [app/Models/ACL/Privilege.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ACL/Privilege.php) | [001-016](../data/models/001-016.md) | FR-123 | هم‌نام/نامتعارف؛ تعیین نقش واقعی |
| MD-003 | [app/Models/Activity.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Activity.php) | [001-016](../data/models/001-016.md) | FR-128 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-004 | [app/Models/AdminNotifications.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/AdminNotifications.php) | [001-016](../data/models/001-016.md) | FR-111، FR-114 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-005 | [app/Models/Announcement.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Announcement.php) | [001-016](../data/models/001-016.md) | FR-039، FR-112 | ساختاری/شکاف CREATE یا گردش؛ بررسی |
| MD-006 | [app/Models/BadWord.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/BadWord.php) | [001-016](../data/models/001-016.md) | FR-108 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-007 | [app/Models/Block.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Block.php) | [001-016](../data/models/001-016.md) | FR-025 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-008 | [app/Models/BlogPost.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/BlogPost.php) | [001-016](../data/models/001-016.md) | FR-115، FR-116، FR-117 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-009 | [app/Models/Card.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Card.php) | [001-016](../data/models/001-016.md) | FR-017، FR-083، FR-110 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-010 | [app/Models/Categorizable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Categorizable.php) | [001-016](../data/models/001-016.md) | FR-034، FR-104، FR-117، FR-118 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-011 | [app/Models/Category.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Category.php) | [001-016](../data/models/001-016.md) | FR-034، FR-104، FR-117، FR-118 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-012 | [app/Models/ChartData.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ChartData.php) | [001-016](../data/models/001-016.md) | FR-127 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-013 | [app/Models/Chat.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Chat.php) | [001-016](../data/models/001-016.md) | FR-028، FR-029، FR-030، FR-031، FR-032 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-014 | [app/Models/Chatable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Chatable.php) | [001-016](../data/models/001-016.md) | FR-028، FR-029، FR-031 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-015 | [app/Models/City.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/City.php) | [001-016](../data/models/001-016.md) | FR-125، FR-015 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-016 | [app/Models/Comment.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Comment.php) | [001-016](../data/models/001-016.md) | FR-022، FR-116، FR-106، FR-107 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-017 | [app/Models/Competition/Competition.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Competition.php) | [017-032](../data/models/017-032.md) | FR-036، FR-037، FR-041، FR-043، FR-044، FR-045، FR-046، FR-048، FR-059، FR-075، FR-076، FR-093، FR-094، FR-095 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-018 | [app/Models/Competition/CompetitionRevision.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/CompetitionRevision.php) | [017-032](../data/models/017-032.md) | FR-044، FR-124 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-019 | [app/Models/Competition/Competition_logs.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Competition_logs.php) | [017-032](../data/models/017-032.md) | FR-039، FR-128 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-020 | [app/Models/Competition/Elimination/Matches.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Elimination/Matches.php) | [017-032](../data/models/017-032.md) | FR-060، FR-064، FR-066، FR-068، FR-069، FR-070، FR-072 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-021 | [app/Models/Competition/Elimination/MatchesDeadLine.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Elimination/MatchesDeadLine.php) | [017-032](../data/models/017-032.md) | FR-067، FR-071 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-022 | [app/Models/Competition/Grouping/CompetitionGroup.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Grouping/CompetitionGroup.php) | [017-032](../data/models/017-032.md) | FR-061، FR-063 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-023 | [app/Models/Competition/Grouping/GroupMatch.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Grouping/GroupMatch.php) | [017-032](../data/models/017-032.md) | FR-061، FR-063، FR-066، FR-069 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-024 | [app/Models/Competition/Leauge/LeagueMatch.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Leauge/LeagueMatch.php) | [017-032](../data/models/017-032.md) | FR-062، FR-066، FR-070 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-025 | [app/Models/Competition/Leauge/LeagueWeek.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Competition/Leauge/LeagueWeek.php) | [017-032](../data/models/017-032.md) | FR-062، FR-067، FR-070 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-026 | [app/Models/CompetitionAdmin.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/CompetitionAdmin.php) | [017-032](../data/models/017-032.md) | FR-055، FR-056، FR-057، FR-058 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-027 | [app/Models/CompetitionBan.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/CompetitionBan.php) | [017-032](../data/models/017-032.md) | FR-052، FR-251 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-028 | [app/Models/CompetitionDiscountCode.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/CompetitionDiscountCode.php) | [017-032](../data/models/017-032.md) | FR-101 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-029 | [app/Models/CompetitionRestriction.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/CompetitionRestriction.php) | [017-032](../data/models/017-032.md) | FR-048، FR-052 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-030 | [app/Models/Complaint.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Complaint.php) | [017-032](../data/models/017-032.md) | FR-078، FR-079، FR-080 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-031 | [app/Models/ComplaintCategory.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ComplaintCategory.php) | [017-032](../data/models/017-032.md) | FR-078، FR-079، FR-104 | ساختاری/شکاف CREATE یا گردش؛ بررسی |
| MD-032 | [app/Models/Concerns/UsesUuid.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Concerns/UsesUuid.php) | [017-032](../data/models/017-032.md) | FR-132، FR-029 | Trait؛ شاهد فنی نه جدول مستقل |
| MD-033 | [app/Models/Console.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Console.php) | [033-048](../data/models/033-048.md) | FR-034، FR-035 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-034 | [app/Models/Country.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Country.php) | [033-048](../data/models/033-048.md) | FR-125، FR-015 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-035 | [app/Models/Discount.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Discount.php) | [033-048](../data/models/033-048.md) | FR-100 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-036 | [app/Models/Enums/CompetitionApprovalStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/CompetitionApprovalStatus.php) | [033-048](../data/models/033-048.md) | FR-043، FR-044، FR-124 | نوع شمارشی؛ نگاشت وضعیت |
| MD-037 | [app/Models/Enums/CompetitionDiscountCodeStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/CompetitionDiscountCodeStatus.php) | [033-048](../data/models/033-048.md) | FR-101 | نوع شمارشی؛ نگاشت وضعیت |
| MD-038 | [app/Models/Enums/CompetitionLogStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/CompetitionLogStatus.php) | [033-048](../data/models/033-048.md) | FR-128 | نوع شمارشی؛ نگاشت وضعیت |
| MD-039 | [app/Models/Enums/CompetitionStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/CompetitionStatus.php) | [033-048](../data/models/033-048.md) | FR-045 | نوع شمارشی؛ نگاشت وضعیت |
| MD-040 | [app/Models/Enums/CompetitionTypes.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/CompetitionTypes.php) | [033-048](../data/models/033-048.md) | FR-059 | نوع شمارشی؛ نگاشت وضعیت |
| MD-041 | [app/Models/Enums/ComplaintStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/ComplaintStatus.php) | [033-048](../data/models/033-048.md) | FR-079 | نوع شمارشی؛ نگاشت وضعیت |
| MD-042 | [app/Models/Enums/FrozenAssetStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/FrozenAssetStatus.php) | [033-048](../data/models/033-048.md) | FR-082، FR-084، FR-093، FR-094، FR-095 | نوع شمارشی؛ نگاشت وضعیت |
| MD-043 | [app/Models/Enums/FrozenAssetTypes.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/FrozenAssetTypes.php) | [033-048](../data/models/033-048.md) | FR-082، FR-093، FR-094، FR-095 | نوع شمارشی؛ نگاشت وضعیت |
| MD-044 | [app/Models/Enums/NotificationTypes.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/NotificationTypes.php) | [033-048](../data/models/033-048.md) | FR-111، FR-112 | نوع شمارشی؛ نگاشت وضعیت |
| MD-045 | [app/Models/Enums/OrderStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/OrderStatus.php) | [033-048](../data/models/033-048.md) | FR-087، FR-091، FR-095 | نوع شمارشی؛ نگاشت وضعیت |
| MD-046 | [app/Models/Enums/ParticipantStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/ParticipantStatus.php) | [033-048](../data/models/033-048.md) | FR-048، FR-053، FR-054 | نوع شمارشی؛ نگاشت وضعیت |
| MD-047 | [app/Models/Enums/PaymentStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/PaymentStatus.php) | [033-048](../data/models/033-048.md) | FR-088، FR-091 | نوع شمارشی؛ نگاشت وضعیت |
| MD-048 | [app/Models/Enums/PaymentStatuses.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/PaymentStatuses.php) | [033-048](../data/models/033-048.md) | FR-088، FR-091 | نوع شمارشی؛ نگاشت وضعیت |
| MD-049 | [app/Models/Enums/TicketStatus.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Enums/TicketStatus.php) | [049-064](../data/models/049-064.md) | FR-104 | نوع شمارشی؛ نگاشت وضعیت |
| MD-050 | [app/Models/Event.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Event.php) | [049-064](../data/models/049-064.md) | FR-215، FR-216، FR-121 | ساختاری/شکاف CREATE یا گردش؛ بررسی |
| MD-051 | [app/Models/FAQ.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/FAQ.php) | [049-064](../data/models/049-064.md) | FR-118 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-052 | [app/Models/FakeMatch.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/FakeMatch.php) | [049-064](../data/models/049-064.md) | FR-047، FR-066 | ساختاری/شکاف CREATE یا گردش؛ بررسی |
| MD-053 | [app/Models/Financial.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Financial.php) | [049-064](../data/models/049-064.md) | FR-081، FR-086، FR-096 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-054 | [app/Models/FrozenAssets.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/FrozenAssets.php) | [049-064](../data/models/049-064.md) | FR-082، FR-083، FR-084، FR-093، FR-094، FR-095 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-055 | [app/Models/Game.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Game.php) | [049-064](../data/models/049-064.md) | FR-033، FR-034، FR-035، FR-073 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-056 | [app/Models/Identity.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Identity.php) | [049-064](../data/models/049-064.md) | FR-017، FR-110 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-057 | [app/Models/Invite.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Invite.php) | [049-064](../data/models/049-064.md) | FR-050، FR-051 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-058 | [app/Models/Like.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Like.php) | [049-064](../data/models/049-064.md) | FR-024، FR-026، FR-027 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-059 | [app/Models/MatchResultProposal.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/MatchResultProposal.php) | [049-064](../data/models/049-064.md) | FR-069، FR-071، FR-078 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-060 | [app/Models/MatchTimeConversation.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/MatchTimeConversation.php) | [049-064](../data/models/049-064.md) | FR-068، FR-071 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-061 | [app/Models/Medal.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Medal.php) | [049-064](../data/models/049-064.md) | FR-075 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-062 | [app/Models/Media.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Media.php) | [049-064](../data/models/049-064.md) | FR-120، FR-132 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-063 | [app/Models/Menu.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Menu.php) | [049-064](../data/models/049-064.md) | FR-119 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-064 | [app/Models/Message.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Message.php) | [049-064](../data/models/049-064.md) | FR-029، FR-030 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-065 | [app/Models/Meta.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Meta.php) | [065-080](../data/models/065-080.md) | FR-012، FR-014، FR-016، FR-041، FR-059، FR-061، FR-073، FR-074، FR-081، FR-085، FR-094، FR-098 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-066 | [app/Models/Options.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Options.php) | [065-080](../data/models/065-080.md) | FR-097، FR-099، FR-119، FR-125، FR-131 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-067 | [app/Models/Order.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Order.php) | [065-080](../data/models/065-080.md) | FR-087، FR-088، FR-089، FR-090، FR-091، FR-095، FR-098 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-068 | [app/Models/Page.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Page.php) | [065-080](../data/models/065-080.md) | FR-004، FR-118 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-069 | [app/Models/Participant.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Participant.php) | [065-080](../data/models/065-080.md) | FR-048، FR-049، FR-050، FR-053، FR-054، FR-060، FR-061، FR-062، FR-075 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-070 | [app/Models/PasswordReset.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/PasswordReset.php) | [065-080](../data/models/065-080.md) | FR-010 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-071 | [app/Models/Plan.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Plan.php) | [065-080](../data/models/065-080.md) | FR-097، FR-098، FR-099 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-072 | [app/Models/Privilege.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Privilege.php) | [065-080](../data/models/065-080.md) | FR-123 | هم‌نام/نامتعارف؛ تعیین نقش واقعی |
| MD-073 | [app/Models/Province.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Province.php) | [065-080](../data/models/065-080.md) | FR-125، FR-015 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-074 | [app/Models/ReportComment.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ReportComment.php) | [065-080](../data/models/065-080.md) | FR-106، FR-107 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-075 | [app/Models/Rule.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Rule.php) | [065-080](../data/models/065-080.md) | FR-118 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-076 | [app/Models/ShortLink.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/ShortLink.php) | [065-080](../data/models/065-080.md) | FR-005 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-077 | [app/Models/SiteEarn.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/SiteEarn.php) | [065-080](../data/models/065-080.md) | FR-092، FR-096 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-078 | [app/Models/SmsToken.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/SmsToken.php) | [065-080](../data/models/065-080.md) | FR-007، FR-010، FR-083، FR-085، FR-113 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-079 | [app/Models/Tag.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Tag.php) | [065-080](../data/models/065-080.md) | FR-022، FR-115، FR-117، FR-242 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-080 | [app/Models/Ticket.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Ticket.php) | [065-080](../data/models/065-080.md) | FR-102، FR-104، FR-105 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-081 | [app/Models/TicketMessage.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/TicketMessage.php) | [081-093](../data/models/081-093.md) | FR-103، FR-104 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-082 | [app/Models/Traits/CompetitionModelTrait.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Traits/CompetitionModelTrait.php) | [081-093](../data/models/081-093.md) | FR-041، FR-045، FR-059 | Trait؛ شاهد فنی نه جدول مستقل |
| MD-083 | [app/Models/Traits/MatchModelTrait.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Traits/MatchModelTrait.php) | [081-093](../data/models/081-093.md) | FR-066، FR-068، FR-069، FR-070، FR-072 | Trait؛ شاهد فنی نه جدول مستقل |
| MD-084 | [app/Models/Tweet.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Tweet.php) | [081-093](../data/models/081-093.md) | FR-019، FR-020، FR-021، FR-022، FR-023 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-085 | [app/Models/Unregistered.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/Unregistered.php) | [081-093](../data/models/081-093.md) | FR-051 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-086 | [app/Models/User.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User.php) | [081-093](../data/models/081-093.md) | FR-006، FR-008، FR-012، FR-014، FR-015، FR-017، FR-018، FR-040، FR-074، FR-081، FR-109، FR-122 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-087 | [app/Models/UserProfileGame.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/UserProfileGame.php) | [081-093](../data/models/081-093.md) | FR-016، FR-035 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-088 | [app/Models/UserReport.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/UserReport.php) | [081-093](../data/models/081-093.md) | FR-106، FR-107 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-089 | [app/Models/UserReportController.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/UserReportController.php) | [081-093](../data/models/081-093.md) | FR-106، FR-107 | هم‌نام/نامتعارف؛ تعیین نقش واقعی |
| MD-090 | [app/Models/User_logs.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/User_logs.php) | [081-093](../data/models/081-093.md) | FR-128 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-091 | [app/Models/View.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/View.php) | [081-093](../data/models/081-093.md) | FR-023، FR-126 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-092 | [app/Models/WalletTransaction.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/WalletTransaction.php) | [081-093](../data/models/081-093.md) | FR-081، FR-086، FR-089، FR-090، FR-095 | مدل/کلاس مرجع؛ بازطراحی مقصد |
| MD-093 | [app/Models/userRestriction.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/app/Models/userRestriction.php) | [081-093](../data/models/081-093.md) | FR-048، FR-109 | مدل/کلاس مرجع؛ بازطراحی مقصد |

## ۳. کنترل
- 87/87 نام جدول از 11 خانواده؛ 93/93 فایل پیوست مدل.
- مالکیت، morph، UUID، داده بانکی/مالی و retention مطابق NFR-002/003/006/017/018/023 بررسی می‌شوند؛ هیچ مدل یا داده‌ای تغییر نکرده است.
- تعداد جدول/مدل مقصد و mapping ستون/کلید نهایی در 12.08 پس از معماری و تصمیم‌ها؛ هیچ حذف قطعی یا مهاجرت انجام نشده.
