# فرهنگ داده ایستا بر اساس نام جدول

مرجع: 0a262abae578a272d10572332393ee8e72bf4a49؛ 117 مهاجرت، 82 نام لفظی ساخت و 5 نام پویا طبق config/permission.php (teams=false)، مجموع 87 نام تعریف ساخت. این تعداد، تعداد جداول محیط تولید یا تضمین اجرای موفق migrations نیست. جدول user در ALTER و fake_matches در SQL شرطی دیده شده‌اند، اما تعریف CREATE آن‌ها در محدوده مهاجرت‌ها یافت نشد. جدول داخلی migrations لاراول نیز جزو این شمارش نیست.

روش: گروه‌بندی اعلان‌های Schema::create/table در up، با عبارات مربوط به ستون، کلید و ایندکس به ترتیب فایل. این سند استخراج ایستا است؛ حذف/تغییر ستون‌ها، نام پویا، دستورات چندخطی، SQL خام، شرط‌ها و مقادیر ضمنی Blueprint باید با فایل اصلی تطبیق داده شوند. کلید خارجی صرفاً با تعریف معتبر روی Blueprint تأیید می‌شود، نه وجود نام *_id. برای شواهد کامل و شروط، به پیوست مهاجرت مرتبط مراجعه شود. نام جدول در کد به‌تنهایی فعال بودن قابلیت را اثبات نمی‌کند.

## جدول‌ها

### `activity_log`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_10_27_215247_add_delete_log.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_10_27_215247_add_delete_log.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('user_id')->index();
19: $table->json('activity');
20: $table->string('section');
21: $table->bigInteger('action')->default(0);
22: $table->timestamps();
```

### `adminNotifications`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_10_19_012645_create_admin_notifications_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_10_19_012645_create_admin_notifications_table.php) ([پیوست](migrations/061-076.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('title')->nullable();
20: $table->text('text')->nullable();
21: $table->timestamps();
```

### `bad_words`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_30_143923_create_bad_words_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_30_143923_create_bad_words_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->id();
18: $table->string('words')->unique();
19: $table->timestamps();
```

### `blocks`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_26_113755_create_blocks_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_26_113755_create_blocks_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('blocker_id');
19: $table->unsignedBigInteger('blocked_id');
20: $table->foreign('blocker_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
21: $table->foreign('blocked_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
22: $table->unique(['blocker_id', 'blocked_id']);
23: $table->timestamps();
```

### `blog_postables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_08_29_074877_blog_postables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_08_29_074877_blog_postables.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('blog_post_id');
20: $table->foreign('blog_post_id')->references('id')->on('blog_posts')->onDelete('cascade');
21: $table->morphs('blog_postable');
22: $table->timestamps();
```

### `blog_posts`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_08_29_074855_blog_posts.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_08_29_074855_blog_posts.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('title');
20: $table->string('slug')->unique();
21: $table->unsignedBigInteger('user_id');
22: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
23: $table->json('postPictures')->nullable();
24: $table->text('content')->nullable();
25: $table->text('user_tags')->nullable();
26: $table->string('excerpt')->nullable();
27: $table->unsignedTinyInteger('publish')->default(0);
28: $table->timestamps();
```

- TABLE — [2023_11_01_060539_edit_blog_posts.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_01_060539_edit_blog_posts.php) ([پیوست](migrations/061-076.md))

```text
17: $table->boolean('active_comments')->default(0);
18: $table->boolean('active_slider')->default(0)->index();
```

- TABLE — [2026_10_17_000001_add_has_video_to_blog_posts_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_10_17_000001_add_has_video_to_blog_posts_table.php) ([پیوست](migrations/109-117.md))

```text
12: $table->boolean('has_video')->default(0)->index();
```

### `cards`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_06_11_034637_cards.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_06_11_034637_cards.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->unsignedBigInteger('user_id')->references('id')->on('users')->onDelete('set null');
20: $table->string('name')->nullable();
21: $table->string('iban');
22: $table->string('account_number');
23: $table->unsignedTinyInteger('status')->default(0);
24: $table->timestamps();
```

### `categories`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_102013_categories.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_102013_categories.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('slug');
21: $table->integer('parent_id')->nullable();
22: $table->text('description')->nullable();
23: $table->unsignedBigInteger('user_id')->nullable();
24: $table->string('type')->nullable();
25: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
26: $table->timestamps();
```

### `categorizables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_102014_categorizables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_102014_categorizables.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('category_id');
20: $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
21: $table->morphs('categorizable');
22: $table->timestamps();
```

### `chart_data`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_06_13_093144_chart_data.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_06_13_093144_chart_data.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('chart_id');
20: $table->string('key')->nullable();
21: $table->text('value')->nullable();
22: $table->timestamps();
```

### `chatables`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_07_145116_chatables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_07_145116_chatables.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->uuid('chat_id')->nullable();
20: $table->foreign('chat_id')->references('id')->on('chats')->onDelete('set null');
21: $table->morphs('chatable');
22: $table->timestamps();
```

### `chats`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_07_31_135626_chats.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_07_31_135626_chats.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->string('type')->default('private');
20: $table->unsignedTinyInteger('status')->default(1);
21: $table->timestamps();
```

### `cities`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_20_071843_cities.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_20_071843_cities.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('slug');
21: $table->unsignedBigInteger('province_id')->nullable();
22: $table->foreign('province_id')->references('id')->on('provinces')->onDelete('cascade');
23: $table->timestamps();
```

### `clans`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_30_100146_clans.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_30_100146_clans.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('description')->nullable();
21: $table->string('region')->nullable();
22: $table->text('clanPicture')->nullable();
23: $table->unsignedBigInteger('creator_id')->nullable();
24: $table->bigInteger('ranking')->default(0);
25: $table->foreign('creator_id')->references('id')->on('users')->onDelete('cascade');
26: $table->timestamps();
```

### `comment_report`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_11_01_080927_create_comment_report.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_01_080927_create_comment_report.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
19: $table->unsignedBigInteger('user_id')->index();
21: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
22: $table->timestamps();
```

- TABLE — [2025_05_24_175920_make_report_comment_morph_able.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_05_24_175920_make_report_comment_morph_able.php) ([پیوست](migrations/093-108.md))

```text
18: $table->morphs('reportable');
```

- TABLE — [2026_09_10_015035_add_morphable_to_comment_report_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_10_015035_add_morphable_to_comment_report_table.php) ([پیوست](migrations/093-108.md))

```text
13: $table->string('reportable_type')->nullable()->after('user_id');
14: $table->unsignedBigInteger('reportable_id')->nullable()->after('reportable_type');
17: DB::statement("
```

- TABLE — [2026_09_11_025746_make_comment_id_nullable_in_comment_report.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_11_025746_make_comment_id_nullable_in_comment_report.php) ([پیوست](migrations/093-108.md))

```text
14: $table->dropForeign(['comment_id']);
```

- TABLE — [2026_09_11_025746_make_comment_id_nullable_in_comment_report.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_11_025746_make_comment_id_nullable_in_comment_report.php) ([پیوست](migrations/093-108.md))

```text
18: $table->unsignedBigInteger('comment_id')->nullable()->change();
```

- TABLE — [2026_09_11_025746_make_comment_id_nullable_in_comment_report.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_11_025746_make_comment_id_nullable_in_comment_report.php) ([پیوست](migrations/093-108.md))

```text
22: $table->foreign('comment_id')->references('id')->on('comments')->onDelete('cascade');
```

- TABLE — [2026_09_11_112114_add_message_to_comment_report_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_11_112114_add_message_to_comment_report_table.php) ([پیوست](migrations/093-108.md))

```text
12: $table->text('message')->nullable()->after('user_id');
```

### `commentables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_08_29_114556_commentables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_08_29_114556_commentables.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('comment_id');
20: $table->foreign('comment_id')->references('id')->on('comments')->onDelete('cascade');
21: $table->morphs('commentable');
22: $table->timestamps();
```

### `comments`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_08_29_114300_comments.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_08_29_114300_comments.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('user_id');
20: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
21: $table->unsignedBigInteger('parent_id')->nullable();
22: $table->string('title')->nullable();
23: $table->text('content')->nullable();
24: $table->text('user_tags')->nullable();
25: $table->morphs('commentable');
26: $table->unsignedTinyInteger('publish')->default(0);
27: $table->timestamps();
```

### `competition_admins`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_08_18_033049_create_competition_admins_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_08_18_033049_create_competition_admins_table.php) ([پیوست](migrations/077-092.md))

```text
18: $table->id();
19: $table->unsignedBigInteger('competition_id');
20: $table->unsignedBigInteger('user_id');
22: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade')->index();
23: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->index();
25: $table->timestamps();
```

- TABLE — [2026_11_14_000001_add_permissions_to_competition_admins_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_14_000001_add_permissions_to_competition_admins_table.php) ([پیوست](migrations/109-117.md))

```text
12: $table->unsignedBigInteger('inviter_id')->nullable()->after('user_id');
13: $table->json('permissions')->nullable()->after('inviter_id');
14: $table->tinyInteger('status')->default(1)->after('permissions');
16: $table->foreign('inviter_id')->references('id')->on('users')->nullOnDelete();
17: $table->unique(['competition_id', 'user_id']);
```

### `competition_bans`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_04_15_185207_create_competition_bans_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_04_15_185207_create_competition_bans_table.php) ([پیوست](migrations/077-092.md))

```text
15: $table->id();
16: $table->unsignedBigInteger('user_id');
17: $table->unsignedBigInteger('competition_id');
18: $table->unsignedBigInteger('creator_id');
19: $table->text('reason');
20: $table->boolean('permanent')->default(false);
21: $table->timestamp('end_at')->nullable();
22: $table->timestamps();
24: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
25: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
26: $table->foreign('creator_id')->references('id')->on('users')->onDelete('cascade');
```

### `competition_discount_codes`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_09_10_022207_create_competition_discount_codes_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_09_10_022207_create_competition_discount_codes_table.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->string('code')->unique();
19: $table->float('amount');
20: $table->integer('status')->default(0)->index();
21: $table->unsignedBigInteger('competition_id');
22: $table->unsignedBigInteger('user_id');
25: $table->foreign('competition_id', 'competition_discount_codes_competition_id_foreign')
26: ->references('id')->on('competitions')->onDelete('cascade');
29: $table->foreign('user_id', 'competition_discount_codes_user_id_foreign')
30: ->references('id')->on('users')->onDelete('cascade');
32: $table->timestamps();
```

### `competition_groups`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_02_034521_competition_groups.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_02_034521_competition_groups.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id');
19: $table->string('group_name');
20: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
21: $table->dateTime('start_at')->nullable();
22: $table->dateTime('end_at')->nullable();
23: $table->timestamps();
```

### `competition_logs`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_11_02_045029_create_competition_logs.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_02_045029_create_competition_logs.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id')->index();
19: $table->unsignedBigInteger('type')->index();
20: $table->text('data');
21: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
22: $table->timestamps();
```

- TABLE — [2024_04_25_182553_add_additional_data_to_competition_logs_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_04_25_182553_add_additional_data_to_competition_logs_table.php) ([پیوست](migrations/077-092.md))

```text
18: $table->json('additional_data')->nullable();
```

### `competition_manual_entries`
وضعیت: تعریف ساخت دارد

- CREATE — [2025_09_19_182025_create_competition_manual_entries_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_09_19_182025_create_competition_manual_entries_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->id();
18: $table->timestamps();
```

### `competition_restrictions`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_09_16_232609_create_competition_restrictions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_09_16_232609_create_competition_restrictions_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id');
19: $table->integer('min_age')->nullable();
20: $table->integer('max_age')->nullable();
21: $table->unsignedTinyInteger('gender')->nullable();
22: $table->integer('province')->nullable();
23: $table->integer('city')->nullable();
24: $table->integer('ranking_from')->nullable();
25: $table->integer('ranking_to')->nullable();
26: $table->timestamps();
```

### `competition_revisions`
وضعیت: تعریف ساخت دارد

- CREATE — [2026_11_06_000003_create_competition_revisions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_06_000003_create_competition_revisions_table.php) ([پیوست](migrations/109-117.md))

```text
14: $table->id();
15: $table->unsignedBigInteger('competition_id');
16: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
17: $table->unsignedBigInteger('user_id')->nullable();
18: $table->json('payload')->nullable();
19: $table->json('media')->nullable();
20: $table->tinyInteger('status')->default(0);
21: $table->text('admin_note')->nullable();
22: $table->unsignedBigInteger('reviewed_by')->nullable();
23: $table->dateTime('reviewed_at')->nullable();
24: $table->timestamps();
25: $table->index(['competition_id', 'status']);
```

### `competitions`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_125000_competitions.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_125000_competitions.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('country_id')->nullable();
20: $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
21: $table->unsignedBigInteger('province_id')->nullable();
22: $table->foreign('province_id')->references('id')->on('provinces')->onDelete('set null');
23: $table->unsignedBigInteger('city_id')->nullable();
24: $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
25: $table->unsignedBigInteger('user_id');
26: $table->unsignedBigInteger('game_id')->nullable();
27: $table->unsignedBigInteger('event_id')->nullable();
28: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
29: $table->foreign('game_id')->references('id')->on('games')->onDelete('set null');
30: $table->foreign('event_id')->references('id')->on('events')->onDelete('set null');
31: $table->string('title');
32: $table->text('content')->nullable();
33: $table->string('excerpt')->nullable();
34: $table->string('slug')->unique();
35: $table->string('entry_price')->default(0);
36: $table->string('type');
37: $table->tinyInteger('status')->default(0);
38: $table->unsignedBigInteger('capacity')->nullable();
39: $table->string('address')->nullable();
40: $table->boolean('publish');
41: $table->boolean('is_online');
42: $table->boolean('is_public');
43: $table->boolean('is_team');
44: $table->dateTime('start_at')->nullable();
45: $table->dateTime('end_at')->nullable();
46: $table->timestamps();
```

- TABLE — [2024_03_25_191851_add_step_colum_to_competition_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_25_191851_add_step_colum_to_competition_table.php) ([پیوست](migrations/061-076.md))

```text
17: $table->integer('step')->default(0);
```

- TABLE — [2024_04_22_052805_add_allow_send_s_m_scloum.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_04_22_052805_add_allow_send_s_m_scloum.php) ([پیوست](migrations/077-092.md))

```text
18: $table->integer('want_send_sms')->default(0);
```

- TABLE — [2025_08_23_002203_add_start_at_update_count_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_08_23_002203_add_start_at_update_count_to_competitions_table.php) ([پیوست](migrations/093-108.md))

```text
(اعلان بدون تعریف ستون قابل استخراج؛ فایل اصلی بررسی شود)
```

- TABLE — [2025_09_03_173114_add_registration_deadline_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_09_03_173114_add_registration_deadline_to_competitions_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->dateTime('registration_deadline')->nullable();
```

- TABLE — [2025_09_13_221531_add_elimination_mode_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_09_13_221531_add_elimination_mode_to_competitions_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->string('elimination_mode', 10)->nullable()->default('single')->index();
```

- TABLE — [2026_09_25_000001_add_missing_columns_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_25_000001_add_missing_columns_to_competitions_table.php) ([پیوست](migrations/093-108.md))

```text
17: if (!Schema::hasColumn('competitions', 'third_place')) {
18: $table->boolean('third_place')->default(0)->after('publish');
21: if (!Schema::hasColumn('competitions', 'is_fake')) {
22: $table->boolean('is_fake')->default(0)->after('is_team');
```

- TABLE — [2026_11_06_000002_add_approval_and_slider_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_06_000002_add_approval_and_slider_to_competitions_table.php) ([پیوست](migrations/109-117.md))

```text
13: $table->tinyInteger('approval_status')->default(0)->after('publish');
14: $table->text('approval_note')->nullable()->after('approval_status');
15: $table->dateTime('approved_at')->nullable()->after('approval_note');
16: $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at');
17: $table->boolean('show_in_slider')->default(0)->after('approved_by');
18: $table->integer('slider_order')->nullable()->after('show_in_slider');
```

- TABLE — [2026_11_13_000001_add_start_at_update_count_column_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_13_000001_add_start_at_update_count_column_to_competitions_table.php) ([پیوست](migrations/109-117.md))

```text
20: $table->unsignedTinyInteger('start_at_update_count')->default(0);
```

### `complaints`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_08_14_113321_create_complaints_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_08_14_113321_create_complaints_table.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
19: $table->unsignedBigInteger('user_id');
20: $table->unsignedBigInteger('competition_id');
21: $table->unsignedBigInteger('ticket_id')->nullable();
22: $table->unsignedBigInteger('competitor_user_id');
24: $table->string('status');
25: $table->timestamps();
28: $table->string('matchable_id');
29: $table->string('matchable_type');
31: $table->index(['user_id', 'status']);
36: $table->foreign('user_id', 'fk_complaints_user')->references('id')->on('users')->onDelete('cascade')->index();
37: $table->foreign('competitor_user_id', 'fk_competitor_user')->references('id')->on('users')->onDelete('cascade')->index();
38: $table->foreign('competition_id', 'fk_complaints_competition')->references('id')->on('competitions')->onDelete('cascade')->index();
39: $table->foreign('ticket_id', 'fk_complaints_ticket')->references('id')->on('tickets')->onDelete('set null');
```

### `consolables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_09_16_111422_consoleables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_09_16_111422_consoleables.php) ([پیوست](migrations/029-044.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('console_id');
19: $table->foreign('console_id')->references('id')->on('consoles')->onDelete('cascade');
20: $table->morphs('consolable');
```

### `consoles`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_09_16_111409_consoles.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_09_16_111409_consoles.php) ([پیوست](migrations/029-044.md))

```text
17: $table->id();
18: $table->string('name');
19: $table->string('faName')->nullable();
20: $table->string('slug')->unique();
21: $table->string('icon')->nullable();
22: $table->string('description')->nullable();
23: $table->timestamps();
```

### `countries`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_20_071804_countries.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_20_071804_countries.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('code');
21: $table->integer('phonecode');
22: $table->timestamps();
```

### `discount`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_11_07_094859_create_discount.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_07_094859_create_discount.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->string('name');
19: $table->bigInteger('value');
20: $table->date('start_at')->nullable();
21: $table->date('end_at')->nullable();
22: $table->timestamps();
```

### `email_feed`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_30_105304_email_feed.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_30_105304_email_feed.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('email')->unique();
```

### `events`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_124900_events.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_124900_events.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('user_id')->nullable();
20: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
21: $table->string('title');
22: $table->text('eventPicture')->nullable();
23: $table->text('content')->nullable();
24: $table->string('excerpt')->nullable();
25: $table->string('slug')->unique();
26: $table->timestamps();
```

### `failed_jobs`
وضعیت: تعریف ساخت دارد

- CREATE — [2019_08_19_000000_create_failed_jobs_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2019_08_19_000000_create_failed_jobs_table.php) ([پیوست](migrations/001-012.md))

```text
17: $table->id();
18: $table->string('uuid')->unique();
19: $table->text('connection');
20: $table->text('queue');
21: $table->longText('payload');
22: $table->longText('exception');
23: $table->timestamp('failed_at')->useCurrent();
```

### `faq`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_09_13_105303_faq.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_09_13_105303_faq.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('slug')->nullable()->unique();
20: $table->text('question')->nullable();
21: $table->text('answer')->nullable();
22: $table->unsignedBigInteger('user_id')->nullable();
23: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
24: $table->unsignedBigInteger('responder_id')->nullable();
25: $table->foreign('responder_id')->references('id')->on('users')->onDelete('cascade');
26: $table->unsignedTinyInteger('status')->default(1);
27: $table->unsignedTinyInteger('important')->default(0);
28: $table->timestamps();
```

### `financials`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_21_155745_financials.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_21_155745_financials.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('user_id')->references('id')->on('users')->onDelete('cascade');
20: $table->morphs('financialable');
21: $table->timestamps();
```

### `frozen_assets`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_30_103545_frozen_assets.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_30_103545_frozen_assets.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('user_id');
20: $table->unsignedBigInteger('competition_id')->nullable();
21: $table->string('amount')->default('0');
22: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
23: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
24: $table->unsignedTinyInteger('status')->default(1);
25: $table->string('type')->nullable();
26: $table->timestamps();
```

### `games`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_101148_games.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_101148_games.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('faName')->nullable();
21: $table->unsignedTinyInteger('publish')->default(0);
22: $table->string('slug')->unique();
23: $table->text('excerpt')->nullable();
24: $table->text('content')->nullable();
25: $table->text('gamePictures')->nullable();
26: $table->text('rankingData')->nullable();
27: $table->unsignedBigInteger('user_id')->nullable();
28: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
29: $table->timestamps();
```

### `group_matches`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_06_160340_competition_group_matchings.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_06_160340_competition_group_matchings.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id');
19: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
20: $table->unsignedBigInteger('group_competition_id');
21: $table->foreign('group_competition_id')->references('id')->on('competition_groups')->onDelete('cascade');
22: $table->uuid('host_id');
23: $table->foreign('host_id')->references('id')->on('participants')->onDelete('cascade');
24: $table->string('host_score')->nullable();
26: $table->uuid('guest_id');
27: $table->foreign('guest_id')->references('id')->on('participants')->onDelete('cascade');
28: $table->string('guest_score')->nullable();
29: $table->string('winner')->nullable()->comment('Host Or Guest Or Tie');
30: $table->unsignedTinyInteger('status')->default(1);
32: $table->dateTime('start_at')->nullable();
33: $table->dateTime('end_at')->nullable();
34: $table->timestamps();
```

### `identity`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_06_11_034806_identity.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_06_11_034806_identity.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->unsignedBigInteger('user_id')->references('id')->on('users')->onDelete('set null');
20: $table->string('key');
21: $table->text('value');
22: $table->unsignedTinyInteger('status')->default(0);
23: $table->timestamps();
```

### `invites`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_02_13_093157_invites.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_02_13_093157_invites.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->unsignedBigInteger('user_id')->references('id')->on('users')->onDelete('cascade');
20: $table->unsignedBigInteger('competition_id')->references('id')->on('competitions')->onDelete('cascade');
21: $table->morphs('invited');
22: $table->tinyInteger('status')->default(1);
23: $table->timestamps();
```

### `league_matches`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_28_183143_create_league_matches.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_28_183143_create_league_matches.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id');
19: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
20: $table->unsignedBigInteger('league_weeks_id');
21: $table->foreign('league_weeks_id')->references('id')->on('league_weeks')->onDelete('cascade');
22: $table->uuid('host_id');
23: $table->foreign('host_id')->references('id')->on('participants')->onDelete('cascade');
24: $table->string('host_score')->nullable();
26: $table->uuid('guest_id');
27: $table->foreign('guest_id')->references('id')->on('participants')->onDelete('cascade');
28: $table->string('guest_score')->nullable();
29: $table->string('winner')->nullable()->comment('Host Or Guest Or Tie');
30: $table->unsignedTinyInteger('status')->default(1);
32: $table->dateTime('start_at')->nullable();
33: $table->dateTime('end_at')->nullable();
34: $table->timestamps();
```

### `league_weeks`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_28_174925_create_league_weeks.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_28_174925_create_league_weeks.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('competition_id');
19: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
20: $table->integer('week');
21: $table->dateTime('start_at')->nullable();
22: $table->dateTime('end_at')->nullable();
23: $table->timestamps();
```

### `likeables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_11_02_085114_likeables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_11_02_085114_likeables.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('user_id');
20: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
21: $table->string('action')->nullable();
22: $table->string('value')->nullable();
23: $table->morphs('likeable');
24: $table->timestamps();
```

### `lists`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_09_08_120251_lists.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_09_08_120251_lists.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('menu_id')->nullable()->unique();
21: $table->integer('parent_id')->nullable();
22: $table->text('url')->nullable();
23: $table->unsignedBigInteger('user_id');
24: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
25: $table->timestamps();
```

### `match_result_proposals`
وضعیت: تعریف ساخت دارد

- CREATE — [2026_11_06_000001_create_match_result_proposals_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_06_000001_create_match_result_proposals_table.php) ([پیوست](migrations/109-117.md))

```text
14: $table->id();
15: $table->string('matchable_id');
16: $table->string('matchable_type');
17: $table->unsignedBigInteger('competition_id')->index();
18: $table->unsignedBigInteger('user_id');
19: $table->unsignedBigInteger('responder_id')->nullable();
20: $table->unsignedSmallInteger('host_score')->nullable();
21: $table->unsignedSmallInteger('guest_score')->nullable();
22: $table->string('winner', 64);
23: $table->unsignedTinyInteger('status')->default(0);
24: $table->timestamps();
26: $table->index(['matchable_type', 'matchable_id']);
```

### `match_time_conversations`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_23_040304_create_match_time_conversation_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_23_040304_create_match_time_conversation_table.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->morphs('matchable');
19: $table->foreignUuid('participant_id')->constrained()->onDelete('cascade');
20: $table->foreignId('user_id')->constrained()->onDelete('cascade');
21: $table->timestamp('start_at')->nullable();
22: $table->integer('status')->default('0');
23: $table->timestamps();
```

### `matches`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_12_07_085954_matches.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_12_07_085954_matches.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->unsignedBigInteger('competition_id');
20: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
21: $table->unsignedTinyInteger('step')->nullable();
22: $table->uuid('host_id')->nullable();
23: $table->string('host_score')->nullable();
24: $table->uuid('guest_id')->nullable();
25: $table->string('guest_score')->nullable();
26: $table->string('winner')->nullable()->comment('Host Or Guest Or Tie');
27: $table->unsignedTinyInteger('status')->default(1);
28: $table->dateTime('start_at')->nullable();
29: $table->dateTime('end_at')->nullable();
30: $table->boolean('is_final')->default(0);
31: $table->timestamps();
```

- TABLE — [2025_09_18_000001_add_bracket_columns_to_matches_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2025_09_18_000001_add_bracket_columns_to_matches_table.php) ([پیوست](migrations/093-108.md))

```text
12: if (!Schema::hasColumn('matches', 'bracket')) {
13: $table->string('bracket', 10)->default('winners')->index();
15: if (!Schema::hasColumn('matches', 'bracket_round')) {
16: $table->unsignedTinyInteger('bracket_round')->nullable()->default(1)->index();
```

- TABLE — [2026_09_25_000002_add_is_third_place_to_matches_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_25_000002_add_is_third_place_to_matches_table.php) ([پیوست](migrations/093-108.md))

```text
12: if (!Schema::hasColumn('matches', 'is_third_place')) {
13: $table->boolean('is_third_place')->default(0)->after('is_final');
```

### `matches_step_dead_line`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_09_02_020243_create_table_matches_step_dead_line.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_09_02_020243_create_table_matches_step_dead_line.php) ([پیوست](migrations/077-092.md))

```text
18: $table->id();
19: $table->bigInteger("competition_id");
20: $table->integer("step");
21: $table->dateTime('end_at')->nullable();
22: $table->timestamps();
```

### `medals`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_08_151842_medals.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_08_151842_medals.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('competition_id');
20: $table->foreign('competition_id')->index()->references('id')->on('competitions')->onDelete('cascade');
21: $table->uuid('participant_id');
22: $table->foreign('participant_id')->index()->references('id')->on('participants')->onDelete('cascade');
23: $table->string('type')->nullable();
24: $table->unsignedInteger('placement');
25: $table->unsigedInteger('has_prize');
26: $table->timestamps();
27: $table->index(["placement", "has_prize"]);
```

### `media`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_03_28_095357_media.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_03_28_095357_media.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->unsignedBigInteger('user_id')->references('id')->on('users')->onDelete('set null');
20: $table->string('name');
21: $table->string('description')->nullable();
22: $table->string('type')->nullable();
23: $table->text('path')->nullable();
24: $table->timestamps();
```

### `messages`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_23_062300_messages.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_23_062300_messages.php) ([پیوست](migrations/045-060.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->uuid('id')->primary();
19: $table->uuid('chat_id')->nullable();
20: $table->foreign('chat_id')->references('id')->on('chats')->onDelete('set null');
21: $table->unsignedBigInteger('from_id');
22: $table->string('from_type');
23: $table->string('contentType');
24: $table->unsignedBigInteger('reply_id')->nullable();
25: $table->tinyInteger('seen')->default(0);
26: $table->text('message');
27: $table->timestamps();
```

### `meta`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_083114_meta.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_083114_meta.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->morphs('metable');
20: $table->string('key');
21: $table->text('value')->nullable();
22: $table->timestamps();
```

### `model_has_permissions`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_011426_create_permission_tables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_011426_create_permission_tables.php) ([پیوست](migrations/077-092.md))

```text
55: $table->unsignedBigInteger($pivotPermission);
57: $table->string('model_type');
58: $table->unsignedBigInteger($columnNames['model_morph_key']);
59: $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');
61: $table->foreign($pivotPermission)
62: ->references('id')
63: ->on($tableNames['permissions'])
64: ->onDelete('cascade');
66: $table->unsignedBigInteger($columnNames['team_foreign_key']);
67: $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');
69: $table->primary([$columnNames['team_foreign_key'], $pivotPermission, $columnNames['model_morph_key'], 'model_type'],
72: $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
```

### `model_has_roles`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_011426_create_permission_tables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_011426_create_permission_tables.php) ([پیوست](migrations/077-092.md))

```text
79: $table->unsignedBigInteger($pivotRole);
81: $table->string('model_type');
82: $table->unsignedBigInteger($columnNames['model_morph_key']);
83: $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');
85: $table->foreign($pivotRole)
86: ->references('id')
87: ->on($tableNames['roles'])
88: ->onDelete('cascade');
90: $table->unsignedBigInteger($columnNames['team_foreign_key']);
91: $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');
93: $table->primary([$columnNames['team_foreign_key'], $pivotRole, $columnNames['model_morph_key'], 'model_type'],
96: $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'],
```

### `notifications`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_11_01_080224_create_notifications_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_11_01_080224_create_notifications_table.php) ([پیوست](migrations/029-044.md))

```text
17: $table->uuid('id')->primary();
18: $table->string('type');
19: $table->morphs('notifiable');
20: $table->text('data');
21: $table->timestamp('read_at')->nullable();
22: $table->timestamps();
```

### `options`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_06_01_101926_options.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_06_01_101926_options.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('key')->unique();
20: $table->text('value')->nullable();
21: $table->timestamps();
```

### `orderables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_23_034121_orderables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_23_034121_orderables.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('order_id');
20: $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
21: $table->morphs('orderable');
22: $table->timestamps();
```

### `orders`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_140000_orders.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_140000_orders.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->char('payment_id', 32)->index();
20: $table->unsignedBigInteger('user_id');
21: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
22: $table->unsignedBigInteger('payed');
23: $table->unsignedBigInteger('real_amount');
24: $table->string('payed_for')->nullable();
25: $table->unsignedBigInteger('payed_for_id')->nullable();
26: $table->string('discount_type',350)->nullable();
27: $table->unsignedBigInteger('discount')->nullable();
28: $table->string('driver')->nullable();
29: $table->unsignedTinyInteger('status')->default(1);
30: $table->text('invoice_details')->nullable();
31: $table->string('transaction_id')->nullable();
32: $table->text('transaction_result')->nullable();
33: $table->timestamps();
```

- TABLE — [2022_05_15_150935_updated_orders_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_15_150935_updated_orders_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->boolean('isPro')->default(false);
```

- TABLE — [2026_09_26_000001_add_gift_withdraw_to_orders_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_26_000001_add_gift_withdraw_to_orders_table.php) ([پیوست](migrations/093-108.md))

```text
19: $table->bigInteger('gift_withdraw')->default(0)->after('real_amount');
```

- TABLE — [2026_09_26_000002_add_wallet_share_to_orders_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_26_000002_add_wallet_share_to_orders_table.php) ([پیوست](migrations/093-108.md))

```text
19: $table->bigInteger('wallet_share')->default(0)->after('gift_withdraw');
```

### `pages`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_30_112957_pages.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_30_112957_pages.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('title');
20: $table->string('slug')->unique();
21: $table->unsignedBigInteger('user_id');
22: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
23: $table->json('pagePictures')->nullable();
24: $table->text('content')->nullable();
25: $table->string('excerpt')->nullable();
26: $table->unsignedTinyInteger('is_custom')->default(0);
27: $table->unsignedTinyInteger('publish')->default(0);
28: $table->timestamps();
```

### `participant_group`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_03_06_034951_participant_group.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_03_06_034951_participant_group.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->uuid('participant_id');
19: $table->unsignedBigInteger('user_id');
20: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
22: $table->unsignedInteger('rank')->nullable();
23: $table->boolean('allow_to_go_next_step')->nullable();
24: $table->unsignedBigInteger('group_id');
25: $table->foreign('participant_id')->references('id')->on('participants')->onDelete('cascade');
26: $table->foreign('group_id')->references('id')->on('competition_groups')->onDelete('cascade');
27: $table->timestamps();
```

### `participants`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_125010_participants.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_125010_participants.php) ([پیوست](migrations/013-028.md))

```text
17: $table->uuid('id')->primary();
18: $table->unsignedBigInteger('competition_id')->nullable();
19: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('set null');
20: $table->morphs('participant');
21: $table->tinyInteger('status')->default(1);
22: $table->unsignedBigInteger('placement')->nullable();
23: $table->unsignedSmallInteger('quota')->default('1');
24: $table->timestamps();
```

### `password_resets`
وضعیت: تعریف ساخت دارد

- CREATE — [2014_10_12_100000_create_password_resets_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2014_10_12_100000_create_password_resets_table.php) ([پیوست](migrations/001-012.md))

```text
17: $table->unsignedBigInteger('user_id')->index();
18: $table->string('token');
19: $table->timestamps();
```

### `permissions`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_011426_create_permission_tables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_011426_create_permission_tables.php) ([پیوست](migrations/077-092.md))

```text
29: $table->bigIncrements('id');
30: $table->string('name');
31: $table->string('guard_name');
32: $table->timestamps();
34: $table->unique(['name', 'guard_name']);
```

### `plans`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_05_15_152610_create_plans_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_05_15_152610_create_plans_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->id();
18: $table->string('name');
19: $table->integer('amount');
20: $table->integer('days');
21: $table->timestamps();
```

### `privileges`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_040344_create_routes_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_040344_create_routes_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->id();
18: $table->string('name')->unique();
19: $table->string('uri');
20: $table->string('method');
21: $table->string('prefix')->nullable();
22: $table->string('label');
23: $table->boolean('is_menu')->default(0);
24: $table->integer('parent_id')->default(0);
25: $table->integer('priority')->default(0);
26: $table->text('description');
27: $table->unsignedBigInteger('permission_id')->index();
30: $table->timestamps();
```

### `provinces`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_20_071835_provinces.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_20_071835_provinces.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('name');
20: $table->string('slug');
21: $table->unsignedBigInteger('country_id')->nullable();
22: $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
23: $table->timestamps();
```

### `role_has_permissions`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_011426_create_permission_tables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_011426_create_permission_tables.php) ([پیوست](migrations/077-092.md))

```text
102: $table->unsignedBigInteger($pivotPermission);
103: $table->unsignedBigInteger($pivotRole);
105: $table->foreign($pivotPermission)
106: ->references('id')
107: ->on($tableNames['permissions'])
108: ->onDelete('cascade');
110: $table->foreign($pivotRole)
111: ->references('id')
112: ->on($tableNames['roles'])
113: ->onDelete('cascade');
115: $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
```

### `roles`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_17_011426_create_permission_tables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_17_011426_create_permission_tables.php) ([پیوست](migrations/077-092.md))

```text
39: $table->bigIncrements('id');
41: $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();
42: $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');
44: $table->string('name');
45: $table->string('guard_name');
46: $table->timestamps();
48: $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
50: $table->unique(['name', 'guard_name']);
```

### `rules`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_11_16_063703_rules.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_11_16_063703_rules.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('slug')->nullable()->unique();
20: $table->text('title');
21: $table->text('content')->nullable();
22: $table->unsignedBigInteger('user_id')->nullable();
23: $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
24: $table->unsignedTinyInteger('status')->default(0);
25: $table->timestamps();
```

### `shortlinks`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_10_30_065527_shortlinks.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_10_30_065527_shortlinks.php) ([پیوست](migrations/029-044.md))

```text
17: $table->id();
18: $table->string('code')->unique();
19: $table->text('link');
20: $table->timestamps();
```

### `site_earn_log`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_11_01_025126_create_site_earn_log.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_01_025126_create_site_earn_log.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->float('amount');
19: $table->float('type');
20: $table->morphs('earnable');
21: $table->timestamps();
```

### `sms_token`
وضعیت: تعریف ساخت دارد

- CREATE — [2022_10_26_152017_create_sms_token.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_10_26_152017_create_sms_token.php) ([پیوست](migrations/045-060.md))

```text
17: $table->id();
18: $table->string('number')->index();
19: $table->string('code', 5);
20: $table->integer('count');
21: $table->timestamp('exp_time')->nullable();
22: $table->timestamps();
```

### `taggables`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_07_17_050840_taggables.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_07_17_050840_taggables.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('tag_id');
20: $table->foreign('tag_id')->references('id')->on('tags')->onDelete('cascade');
21: $table->morphs('taggable');
22: $table->timestamps();
```

### `tags`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_07_15_053611_tags.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_07_15_053611_tags.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('slug')->unique();
20: $table->string('name');
21: $table->timestamps();
```

### `ticket_messages`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_23_052736_ticket_messages.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_23_052736_ticket_messages.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('ticket_id');
20: $table->foreign('ticket_id')->references('id')->on('tickets')->onDelete('cascade');
21: $table->unsignedBigInteger('user_id');
22: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
23: $table->text('content');
24: $table->timestamps();
```

### `tickets`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_23_044627_tickets.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_23_044627_tickets.php) ([پیوست](migrations/013-028.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('subject');
20: $table->unsignedBigInteger('user_id');
21: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
22: $table->unsignedBigInteger('competition_id')->nullable();
23: $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('set null');
24: $table->unsignedTinyInteger('status')->default(1);
25: $table->timestamps();
```

### `tweets`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_08_29_075041_tweets.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_08_29_075041_tweets.php) ([پیوست](migrations/029-044.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->unsignedBigInteger('parent_id')->nullable();
20: $table->foreign('parent_id')->references('id')->on('tweets')->cascadeOnDelete();
21: $table->unsignedBigInteger('from_id');
22: $table->foreign('from_id')->references('id')->on('users')->onDelete('cascade');
23: $table->unsignedBigInteger('to_id');
24: $table->foreign('to_id')->references('id')->on('users')->onDelete('cascade');
25: $table->string('title')->nullable();
26: $table->string('type');
27: $table->text('content');
28: $table->unsignedTinyInteger('publish')->default(1);
29: $table->timestamps();
```

- TABLE — [2023_09_25_074057_change_publish_column_in_tweets_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_09_25_074057_change_publish_column_in_tweets_table.php) ([پیوست](migrations/061-076.md))

```text
17: $table->boolean('publish')->default(false)->change();
```

- TABLE — [2026_09_09_014706_add_repost_id_to_tweets_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_09_014706_add_repost_id_to_tweets_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->unsignedBigInteger('repost_id')->nullable()->after('parent_id');
18: $table->foreign('repost_id')->references('id')->on('tweets')->nullOnDelete();
```

- TABLE — [2026_11_25_000001_add_comments_closed_to_tweets_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_25_000001_add_comments_closed_to_tweets_table.php) ([پیوست](migrations/109-117.md))

```text
12: $table->boolean('comments_closed')->default(false)->after('publish');
```

### `unregistered_users`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_084429_unregistered_users.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_084429_unregistered_users.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('email')->nullable();
20: $table->string('name');
21: $table->timestamps();
```

### `user`
وضعیت: فقط تغییر؛ تعریف ساخت یافت نشد

- TABLE — [2024_07_26_042317_add__v_i_p_to__user_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_07_26_042317_add__v_i_p_to__user_table.php) ([پیوست](migrations/077-092.md))

```text
18: $table->boolean('is_VIP')->default(0)->index();
```

### `user_logs`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_11_02_073402_create_user_logs.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_11_02_073402_create_user_logs.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('user_id')->index();
19: $table->unsignedBigInteger('type')->index();
20: $table->text('data');
21: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
22: $table->timestamps();
```

### `user_profile_games`
وضعیت: تعریف ساخت دارد

- CREATE — [2023_09_22_091057_create_user_profile_games_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_09_22_091057_create_user_profile_games_table.php) ([پیوست](migrations/061-076.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('user_id');
19: $table->unsignedBigInteger('console_id');
20: $table->string('account_name');
21: $table->timestamps();
23: $table->unique(['account_name', 'console_id']);
25: $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
```

### `user_reports`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_11_09_161808_create_create_user_reports_tables_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_11_09_161808_create_create_user_reports_tables_table.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('reporter_id');
19: $table->unsignedBigInteger('reported_user_id');
20: $table->text('message')->nullable();
21: $table->tinyInteger('status')->default(0);
22: $table->timestamps();
24: $table->foreign('reporter_id')->references('id')->on('users')->onDelete('cascade');
25: $table->foreign('reported_user_id')->references('id')->on('users')->onDelete('cascade');
```

### `user_restrictions`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_10_19_011106_create_user_restrictions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_10_19_011106_create_user_restrictions_table.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->foreignId('user_id')->index()->constrained()->onDelete('cascade');
19: $table->string('restriction_type');
20: $table->boolean('is_active')->default(true);
21: $table->timestamps();
```

### `users`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_05_22_074429_users.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_05_22_074429_users.php) ([پیوست](migrations/001-012.md))

```text
17: $table->charset = 'utf8mb4';
18: $table->id();
19: $table->string('phone')->unique()->nullable();
20: $table->string('email')->unique()->nullable();
21: $table->string('username')->unique();
22: $table->string('fname')->nullable();
23: $table->string('lname')->nullable();
24: $table->string('provider')->default('Local');
25: $table->string('displayName')->nullable();
26: $table->timestamp('phone_verified_at')->nullable();
27: $table->timestamp('email_verified_at')->nullable();
28: $table->string('password');
29: $table->unsignedBigInteger('country_id')->nullable();
30: $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
31: $table->unsignedBigInteger('province_id')->nullable();
32: $table->foreign('province_id')->references('id')->on('provinces')->onDelete('set null');
33: $table->unsignedBigInteger('city_id')->nullable();
34: $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
35: $table->date('birthday')->nullable();
36: $table->tinyInteger('type')->default(2);
37: $table->tinyInteger('gender')->default(0);
38: $table->text('joined_teams')->nullable();
39: $table->string('status')->nullable();
40: $table->json('socials')->nullable();
41: $table->timestamp('last_seen')->nullable();
43: $table->unsignedBigInteger('wallet')->default(0);
44: $table->string('rank')->default(0);
45: $table->rememberToken();
46: $table->timestamps();
```

- TABLE — [2022_11_14_220451_addclms_allow_permisions.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2022_11_14_220451_addclms_allow_permisions.php) ([پیوست](migrations/045-060.md))

```text
17: $table->boolean('allowSocialActivities')->default(false);
18: $table->boolean('allowTournamentsActivities')->default(false);
```

- TABLE — [2023_06_19_115440_add_receive_sms_field_to_users_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_06_19_115440_add_receive_sms_field_to_users_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->boolean('receive_sms')->default(true);
```

- TABLE — [2023_06_22_000658_add_code_melli_to_users_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_06_22_000658_add_code_melli_to_users_table.php) ([پیوست](migrations/045-060.md))

```text
17: $table->text('code_melli')->default('');
18: $table->text('cart_number')->default('');
```

- TABLE — [2023_09_22_052424_add_profile_visibility_to_users_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_09_22_052424_add_profile_visibility_to_users_table.php) ([پیوست](migrations/045-060.md))

```text
12: $table->boolean('profile_visibility')->default(false);
```

- TABLE — [2023_09_25_065031_change_loc_age_gender.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2023_09_25_065031_change_loc_age_gender.php) ([پیوست](migrations/061-076.md))

```text
17: $table->boolean('change_state')->default(false);
18: $table->boolean('change_city')->default(false);
19: $table->boolean('change_age')->default(false);
20: $table->boolean('change_gender')->default(false);
```

- TABLE — [2024_07_16_043459_add_new_fields_to_users_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_07_16_043459_add_new_fields_to_users_table.php) ([پیوست](migrations/077-092.md))

```text
18: $table->integer('inactive')->default(0)->index();
```

- TABLE — [2024_07_16_055501_add_deleted_at_to_users_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_07_16_055501_add_deleted_at_to_users_table.php) ([پیوست](migrations/077-092.md))

```text
18: $table->softDeletes();
```

### `views`
وضعیت: تعریف ساخت دارد

- CREATE — [2026_02_08_011127_create_views_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_02_08_011127_create_views_table.php) ([پیوست](migrations/093-108.md))

```text
17: $table->id();
18: $table->morphs('viewable');
19: $table->ipAddress('ip')->nullable();
20: $table->timestamps();
```

### `visits`
وضعیت: تعریف ساخت دارد

- CREATE — [2021_10_30_123800_create_visits_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2021_10_30_123800_create_visits_table.php) ([پیوست](migrations/029-044.md))

```text
17: $table->bigIncrements('id');
18: $table->string('primary_key');
19: $table->string('secondary_key')->nullable();
20: $table->unsignedBigInteger('score');
21: $table->text('list')->nullable();
22: $table->timestamp('expired_at')->nullable();
23: $table->timestamps();
24: $table->unique(['primary_key', 'secondary_key']);
```

### `wallet_transactions`
وضعیت: تعریف ساخت دارد

- CREATE — [2024_09_27_033807_create_wallet_transactions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2024_09_27_033807_create_wallet_transactions_table.php) ([پیوست](migrations/077-092.md))

```text
17: $table->id();
18: $table->unsignedBigInteger('user_id')->index();
19: $table->decimal('amount', 15, 2);
20: $table->string('description',350)->index();
21: $table->text('data');
22: $table->smallInteger('type');
25: $table->string('transactionable_type');
26: $table->unsignedBigInteger('transactionable_id');
29: $table->index(['transactionable_type', 'transactionable_id'], 'trans_type_id_index');
31: $table->timestamps();
34: $table->foreign('user_id', 'user_wallet_transactions')->references('id')->on('users')->onDelete('cascade');
```

## عملیات داده/فایل و SQL خام
- [2026_09_10_015035_add_morphable_to_comment_report_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_09_10_015035_add_morphable_to_comment_report_table.php)
- [2026_11_06_000002_add_approval_and_slider_to_competitions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_06_000002_add_approval_and_slider_to_competitions_table.php)
- [2026_11_06_000003_create_competition_revisions_table.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_06_000003_create_competition_revisions_table.php)
- [2026_11_12_000001_make_fake_matches_scores_nullable.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_12_000001_make_fake_matches_scores_nullable.php)
- [2026_11_14_000002_move_chat_media_to_private_disk.php](https://github.com/DenaSon/atorit/blob/0a262abae578a272d10572332393ee8e72bf4a49/database/migrations/2026_11_14_000002_move_chat_media_to_private_disk.php)
- fake_matches: تغییر شرطی SQL خام؛ CREATE در مهاجرت‌های بررسی‌شده وجود ندارد.
- انتقال رسانه چت: عملیات فایل public/private همراه تغییر محتوای JSON؛ در بازنویسی فقط با طرح انتقال ایمن و کنترل صحت اجرا شود.
