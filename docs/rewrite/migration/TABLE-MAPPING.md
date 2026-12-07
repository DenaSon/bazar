# ماتریس نگاشت جدول‌های منبع به دامنه مقصد

شناسه AT-RW-MIG-MAP-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [MIGRATION-PLAN.md](../MIGRATION-PLAN.md)، [DATA-MODEL.md](../DATA-MODEL.md)، [TABLE-DICTIONARY.md](../data/TABLE-DICTIONARY.md)، [DATA-CONTRACTS.md](../architecture/DATA-CONTRACTS.md)، [RELEASE-MAP.md](../roadmap/RELEASE-MAP.md).
87 نام دارای تعریف CREATE (82 لفظی + 5 پویا) در 117 migration مرجع؛ نه schema واقعی تولید. TM شناسه مستقل نگاشت؛ نام مقصد مفهوم منطقی است و نام جدول/ستون فیزیکی یا قرارداد DDL نیست. مالک اصلی از BC مرحله 12.04 و موارد چندمالک به معنای write مستقیم مشترک نیست؛ هر فیلد به مالک واقعی نگاشت شود. تمام TM در انتظار G0/G1؛ هیچ داده/ستون واقعی مقصد یا نگاشت نهایی تأیید نشده. ستون «داده/تبدیل» از شواهد ایستا و طرح مقصد ترکیب شده و به عنوان نامزد علامت‌گذاری شده است. سیاست پیش‌فرض حفظ سابقه و عدم حذف؛ موارد ephemeral، secret و failed_jobs نباید به صورت فعال وارد شوند؛ بایگانی محدود فقط با مجوز و retention. R2 scope داده را حذف نمی‌کند.

## DAT-01 — هویت، حساب و دسترسی (14 جدول)

مالک کار [MG-003](../backlog/CROSS-CUTTING.md)، [W-MG-003](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-001 | [users](../data/TABLE-DICTIONARY.md#L1548) | BC-01/07/05 | Account/Profile؛ مانده و رتبه با مالک مستقل | شناسه کاربر، وضعیت/soft delete، رمز سازگار، wallet، rank و meta مرتبط؛ فیلدهای احراز محرمانه | حساب یکتا و بازیابی، مانده/رتبه قبل و بعد، منع دسترسی اضافی |
| TM-002 | [password_resets](../data/TABLE-DICTIONARY.md#L1205) | BC-01 | ResetChallenge جدید؛ بایگانی حداقلی در صورت الزام | عدم انتقال توکن فعال؛ reset جدید با مالکیت حساب | توکن قدیمی غیرقابل استفاده و مسیر بازیابی فعال |
| TM-003 | [sms_token](../data/TABLE-DICTIONARY.md#L1354) | BC-01 | OtpChallenge جدید؛ بدون replay | شماره/هدف چالش و وضعیت قدیمی فقط شاهد لازم با masking | عدم پذیرش OTP قدیم یا ارسال پیامک import |
| TM-004 | [identity](../data/TABLE-DICTIONARY.md#L770) | BC-01 | VerificationRequest/PrivateAsset | UUID و user reference، وضعیت و مدارک؛ private | رابطه مالک، وضعیت و checksum؛ غیرمالک ممنوع |
| TM-005 | [cards](../data/TABLE-DICTIONARY.md#L109) | BC-01/07 | BankReference | UUID/مالک، داده بانکی و status؛ mask و رمزنگاری طبق سیاست | تطبیق مالک و مرجع تسویه؛ عدم افشای جزئیات |
| TM-006 | [user_restrictions](../data/TABLE-DICTIONARY.md#L1535) | BC-01 | AccountRestriction | scope و بازه/وضعیت واقعی؛ منع تبدیل به ban سراسری خودکار | حساب محدود، مدت و دسترسی مطابق سیاست |
| TM-007 | [user_profile_games](../data/TABLE-DICTIONARY.md#L1504) | BC-01/02 | GameIdentity | شناسه کاربر/بازی/پلتفرم و مقدار هویت بازی | رابطه معتبر و unique در scope مصوب |
| TM-008 | [unregistered_users](../data/TABLE-DICTIONARY.md#L1468) | BC-01/03 | LegacyGuest/InviteIdentity | شماره/شناسه و رابطه شرکت‌کننده؛ عدم ادغام صرفاً بر اساس شماره بدون تأیید | مشارکت و دعوت معلق محفوظ؛ بازیابی مالکیت |
| TM-009 | [privileges](../data/TABLE-DICTIONARY.md#L1242) | BC-01/13 | LegacyGrant → EffectivePermission | مفهوم role/privilege قدیم و منبع grant؛ deny-by-default | مقایسه مجوز مؤثر، هیچ ارتقای ناخواسته |
| TM-010 | [permissions](../data/TABLE-DICTIONARY.md#L1216) | BC-01/13 | PermissionCatalog | نام/guard و mapping عملیات مصوب | مجوز یکتا؛ ناشناخته quarantine |
| TM-011 | [roles](../data/TABLE-DICTIONARY.md#L1296) | BC-01/13 | RoleCatalog | نام/guard و role سراسری مستقل از تفویض رقابت | نقش مؤثر و ممنوعیت اعطای خودکار |
| TM-012 | [model_has_permissions](../data/TABLE-DICTIONARY.md#L1027) | BC-01/13 | DirectGrant | نوع مدل/ID و permission map؛ guard | تطبیق grant و orphan، غیرمجاز رد |
| TM-013 | [model_has_roles](../data/TABLE-DICTIONARY.md#L1047) | BC-01/13 | RoleAssignment | نوع مدل/ID و role map | تطبیق نقش و guard، deny پیش‌فرض |
| TM-014 | [role_has_permissions](../data/TABLE-DICTIONARY.md#L1277) | BC-01/13 | RolePermission | role/permission map و scope | ماتریس مجوز مؤثر و منع escalation |

## DAT-02 — جغرافیا و کاتالوگ بازی (8 جدول)

مالک کار [MG-004](../backlog/CROSS-CUTTING.md)، [W-MG-004](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-015 | [countries](../data/TABLE-DICTIONARY.md#L602) | BC-02 | CountryReference | شناسه/نام/کد واقعی و مرجع استان | تطبیق کاتالوگ و شناسه |
| TM-016 | [provinces](../data/TABLE-DICTIONARY.md#L1262) | BC-02 | ProvinceReference | country map و شناسه استان | parent معتبر |
| TM-017 | [cities](../data/TABLE-DICTIONARY.md#L198) | BC-02 | CityReference | province map و شناسه شهر | parent معتبر و اتصال پروفایل |
| TM-018 | [games](../data/TABLE-DICTIONARY.md#L725) | BC-02/05 | GameCatalog + RankingReference | slug و status، rankingData فقط با قرارداد رتبه، فایل‌ها و ارتباطات | URL و داده مرجع، رتبه تاریخی بدون recompute |
| TM-019 | [consoles](../data/TABLE-DICTIONARY.md#L587) | BC-02 | PlatformCatalog | شناسه و ارتباط بازی | فهرست معتبر و ارتباط پروفایل |
| TM-020 | [categories](../data/TABLE-DICTIONARY.md#L125) | BC-02/12/06 | CategoryCatalog | نوع/هدف دسته‌بندی و parent واقعی؛ عدم ادغام نام مشترک | scope محتوا/تیکت/کاتالوگ معتبر |
| TM-021 | [categorizables](../data/TABLE-DICTIONARY.md#L143) | BC-02/12/06 | TypedCategoryLink | category و morph target map | رابطه و discriminator معتبر |
| TM-022 | [consolables](../data/TABLE-DICTIONARY.md#L575) | BC-02 | GamePlatformLink | platform و morph target map | جفت معتبر بدون orphan |

## DAT-03 — تورنمنت و شرکت‌کننده (11 جدول)

مالک کار [MG-005](../backlog/CROSS-CUTTING.md)، [W-MG-005](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-023 | [competitions](../data/TABLE-DICTIONARY.md#L459) | BC-03/07 | Competition/Revision/FinancialReference | مالک، بازی، event، status و approval مستقل، entry_price و قواعد/زمان؛ plans/tags drift | تطبیق رقابت فعال، ظرفیت، قیمت و visibility |
| TM-024 | [events](../data/TABLE-DICTIONARY.md#L641) | BC-03 | LegacyEvent / Event candidate | ساختار و ارتباط واقعی؛ قابلیت عملیاتی اثبات نشده؛ R2 مشروط | رکورد و ارتباط محفوظ بدون ایجاد event جدید |
| TM-025 | [participants](../data/TABLE-DICTIONARY.md#L1189) | BC-03 | Entry | UUID، competition nullable، participant morph، status/placement/quota | roster، ظرفیت، جایگاه و دعوت بدون ثبت‌نام مجدد |
| TM-026 | [invites](../data/TABLE-DICTIONARY.md#L785) | BC-03 | Invitation | رقابت، دعوت‌شونده morph و وضعیت/انقضای واقعی | pending و مصرف‌شده، مالکیت و عدم replay |
| TM-027 | [competition_restrictions](../data/TABLE-DICTIONARY.md#L421) | BC-03 | EligibilityRule | رقابت و شرایط/نوع واقعی | نتیجه eligibility در fixture مصوب |
| TM-028 | [competition_bans](../data/TABLE-DICTIONARY.md#L338) | BC-03 | CompetitionRestriction | رقابت و subject و scope/زمان؛ عدم اجرای مجدد محرومیت | اثر تاریخی محفوظ؛ بدون نتیجه ۳–۰ جدید |
| TM-029 | [competition_admins](../data/TABLE-DICTIONARY.md#L314) | BC-03 | DelegatedGrant | competition/user/inviter و permissions JSON/status | دعوت معلق، unique و scope مجوز؛ revoke |
| TM-030 | [competition_revisions](../data/TABLE-DICTIONARY.md#L439) | BC-03 | CompetitionRevision | payload/media JSON، درخواست‌دهنده/بازبین و approval | نسخه منتشر و پیش‌نویس تفکیک و رابطه فایل |
| TM-031 | [competition_manual_entries](../data/TABLE-DICTIONARY.md#L411) | BC-03 | LegacyManualRecord candidate | ساختار حداقلی؛ مصرف و ستون واقعی باز؛ FR-047 R2 | حفظ شاهد، عدم تولید نتیجه/پول |
| TM-032 | [competition_logs](../data/TABLE-DICTIONARY.md#L391) | BC-03/13 | CompetitionAudit | actor/رقابت و payload/status؛ retention | تاریخچه و actor، masking |
| TM-033 | [clans](../data/TABLE-DICTIONARY.md#L213) | BC-03 | LegacyTeamRecord candidate | شواهد ساختاری، مالک/roster واقعی نامعلوم؛ FR-204…207 R2 | حفظ ارتباط، بدون ساخت عضویت فرضی |

## DAT-04 — موتور بازی و نتیجه (9 جدول)

مالک کار [MG-006](../backlog/CROSS-CUTTING.md)، [W-MG-006](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-034 | [matches](../data/TABLE-DICTIONARY.md#L907) | BC-04 | Match/DrawRevision | UUID، host/guest participant UUID nullable، score/winner رشته، bracket/step/time/status | حریف/Bye، نتیجه/مرحله/تاریخ معتبر بدون قرعه مجدد |
| TM-035 | [competition_groups](../data/TABLE-DICTIONARY.md#L376) | BC-04 | Group | رقابت و نام/شناسه گروه | تعداد و عضویت گروه‌ها |
| TM-036 | [participant_group](../data/TABLE-DICTIONARY.md#L1171) | BC-04 | GroupMembership | group/participant/user map و allow_to_go_next_step | عضویت و صعود واقعی، بدون پیشروی مجدد |
| TM-037 | [group_matches](../data/TABLE-DICTIONARY.md#L746) | BC-04 | Match(format=group) | PK عددی با namespace مستقل، group/competition و host/guest UUID | نتیجه و گروه و ارجاع پیشنهاد معتبر |
| TM-038 | [league_weeks](../data/TABLE-DICTIONARY.md#L824) | BC-04 | LeagueWeek | competition و week | ترتیب هفته و رابطه بازی |
| TM-039 | [league_matches](../data/TABLE-DICTIONARY.md#L800) | BC-04 | Match(format=league) | PK عددی مستقل، week/competition و host/guest UUID | بازی/هفته/نتیجه و مهلت معتبر |
| TM-040 | [matches_step_dead_line](../data/TABLE-DICTIONARY.md#L946) | BC-04 | StageDeadline | competition و step/end_at؛ شرط hasTable ناسازگار | مهلت و zone، عدم ایجاد job تکراری |
| TM-041 | [match_time_conversations](../data/TABLE-DICTIONARY.md#L892) | BC-04 | TimeProposal | matchable type/id، participant/user، status/time | پیشنهاد/پاسخ و deadline واقعی |
| TM-042 | [match_result_proposals](../data/TABLE-DICTIONARY.md#L872) | BC-04 | ResultProposal | matchable رشته، competition/user/responder، امتیاز/winner/status | قید تعلق match و نتیجه؛ پیشنهاد pending بدون finalize |

## DAT-05 — رتبه و جوایز (1 جدول)

مالک کار [MG-007](../backlog/CROSS-CUTTING.md)، [W-MG-007](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-043 | [medals](../data/TABLE-DICTIONARY.md#L959) | BC-05 | Award/MedalHistory | competition و participant، placement/type/has_prize؛ typo migration | رابطه مدال، رتبه/پرداخت مستقل؛ عدم صدور مجدد |

## DAT-06 — مالی و اشتراک (9 جدول)

مالک کار [MG-008](../backlog/CROSS-CUTTING.md)، [W-MG-008](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-044 | [orders](../data/TABLE-DICTIONARY.md#L1108) | BC-07 | Order/PaymentAttempt/Receipt | payed/real_amount/discount، payment_id/driver/status و product morph، wallet_used/share/gift_withdraw؛ داده خام امن | تطبیق سفارش/سهم/receipt؛ pending و late callback |
| TM-045 | [orderables](../data/TABLE-DICTIONARY.md#L1094) | BC-07 | OrderLineReference | order و نوع/ID محصول؛ تطبیق با payed_for | عدم تحویل دوباره، اقلام و مجموع سفارش |
| TM-046 | [financials](../data/TABLE-DICTIONARY.md#L694) | BC-07 | LegacyFinancialHistory/JournalLink | user و financialable type/id؛ تاریخچه مرجع نه مانده مستقل | رابطه با سفارش/تراکنش/hold، عدم double count |
| TM-047 | [frozen_assets](../data/TABLE-DICTIONARY.md#L707) | BC-07 | Hold/LegacyHoldHistory | user/competition، amount رشته، type/status و مالک/هدف | hold فعال و آزادشده، مانده تعهد و عدم capture مجدد |
| TM-048 | [wallet_transactions](../data/TABLE-DICTIONARY.md#L1660) | BC-07 | LegacyWalletHistory/JournalLink | decimal(15,2)، type CREDIT/DEBIT، transactionable و data walletBalance؛ واحد مصوب | مجموع جهت و هر حساب، عدم بازسازی کور مانده |
| TM-049 | [site_earn_log](../data/TABLE-DICTIONARY.md#L1341) | BC-07 | LegacyRevenueHistory/JournalLink | amount/type float و earnable morph؛ واحد/rounding مصوب | درآمد به تفکیک نوع و عدم دوباره‌شماری |
| TM-050 | [plans](../data/TABLE-DICTIONARY.md#L1229) | BC-08 | PlanVersion | name/amount/days؛ رابطه اشتراک فعال از منابع واقعی | حق/مدت فعال، قیمت تاریخی، بدون خرید/تمدید |
| TM-051 | [discount](../data/TABLE-DICTIONARY.md#L616) | BC-08 | DiscountRule/History | scope/status/usage و قرارداد ستون واقعی | باقیمانده/مصرف، عدم reset استفاده |
| TM-052 | [competition_discount_codes](../data/TABLE-DICTIONARY.md#L357) | BC-08 | CompetitionDiscount | competition/owner/code unique، amount float/status | قیمت/مصرف و scope مصوب |

## DAT-07 — شبکه اجتماعی (8 جدول)

مالک کار [MG-009](../backlog/CROSS-CUTTING.md)، [W-MG-009](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-053 | [tweets](../data/TABLE-DICTIONARY.md#L1428) | BC-09 | Post/Reply/Repost | from/to، parent/repost، type/content/publish/comments_closed | تعداد/زنجیره/visibility؛ بدون اعلان انتشار |
| TM-054 | [comments](../data/TABLE-DICTIONARY.md#L295) | BC-09/12 | Comment | user/parent و commentable morph؛ رابطه با pivot مستقل | زنجیره، وضعیت و سیاست دیدگاه |
| TM-055 | [commentables](../data/TABLE-DICTIONARY.md#L281) | BC-09/12 | TypedCommentLink | comment_id و morph target؛ تطبیق ارتباط مستقیم | عدم تکرار نظر یا orphan |
| TM-056 | [likeables](../data/TABLE-DICTIONARY.md#L839) | BC-09 | Reaction/Rating | actor/target morph و action/value | معنای عمل، شمارش و unique مصوب |
| TM-057 | [blocks](../data/TABLE-DICTIONARY.md#L47) | BC-09 | BlockRelation | blocker/blocked unique | حفظ جهت بلاک و دسترسی |
| TM-058 | [comment_report](../data/TABLE-DICTIONARY.md#L231) | BC-06 | ContentReport | comment_id و reportable type/id؛ duplicate migration | تطبیق گزارش قدیم/جدید و صف رسیدگی |
| TM-059 | [user_reports](../data/TABLE-DICTIONARY.md#L1519) | BC-06 | UserReport | reporter/reported_user و message/status | مالک/هدف و وضعیت |
| TM-060 | [bad_words](../data/TABLE-DICTIONARY.md#L36) | BC-06 | ModerationRule | فهرست و وضعیت واقعی؛ بازبینی سیاست | قواعد نسخه‌دار، عدم اعمال مجدد روی سابقه |

## DAT-08 — پیام‌رسان (3 جدول)

مالک کار [MG-010](../backlog/CROSS-CUTTING.md)، [W-MG-010](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-061 | [chats](../data/TABLE-DICTIONARY.md#L185) | BC-10 | Conversation | UUID و status/archive واقعی | شمارش و حفظ گفتگوی فعال/آرشیوی |
| TM-062 | [chatables](../data/TABLE-DICTIONARY.md#L171) | BC-10 | ConversationMembership | chat UUID و chatable morph | عضویت دقیق و عدم دسترسی غیرعضو |
| TM-063 | [messages](../data/TABLE-DICTIONARY.md#L994) | BC-10 | Message/Receipt/AssetLink | UUID، chat_id nullable، from_type/id، reply_id عددی، contentType و JSON؛ original/preview | ترتیب، unread، reply و فایل؛ بدون replay |

## DAT-09 — پشتیبانی و شکایت (3 جدول)

مالک کار [MG-011](../backlog/CROSS-CUTTING.md)، [W-MG-011](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-064 | [tickets](../data/TABLE-DICTIONARY.md#L1411) | BC-06 | TicketCase | user/competition و دسته/status | مالکیت و وضعیت پرونده |
| TM-065 | [ticket_messages](../data/TABLE-DICTIONARY.md#L1395) | BC-06 | TicketMessage/PrivateAssetLink | ticket/user، محتوا و پیوست public سابق | زنجیره پیام، checksum و private policy |
| TM-066 | [complaints](../data/TABLE-DICTIONARY.md#L553) | BC-06 | CompetitionComplaint | user/competitor/competition/ticket nullable، matchable رشته | رابطه صحیح match و وضعیت اعتراض؛ بدون تغییر نتیجه |

## DAT-10 — محتوا و کشف (11 جدول)

مالک کار [MG-012](../backlog/CROSS-CUTTING.md)، [W-MG-012](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-067 | [blog_posts](../data/TABLE-DICTIONARY.md#L76) | BC-12 | Article/VideoContent | مالک، slug/visibility و تنظیم publish/slider/comment | URL و انتشار و تعامل قدیمی محفوظ |
| TM-068 | [blog_postables](../data/TABLE-DICTIONARY.md#L62) | BC-12 | TypedContentLink | blog post و target morph | ارتباط معتبر و بدون تکرار |
| TM-069 | [pages](../data/TABLE-DICTIONARY.md#L1151) | BC-12 | Page | slug و وضعیت/محتوا واقعی | redirect و visibility |
| TM-070 | [faq](../data/TABLE-DICTIONARY.md#L674) | BC-12 | FAQ | دسته/محتوا/وضعیت واقعی | رابطه دسته و نمایش |
| TM-071 | [rules](../data/TABLE-DICTIONARY.md#L1312) | BC-12/03 | RuleContent/Reference | محتوا/ارتباط و نسخه در صورت شاهد | متن و ارتباط رقابت بدون فرض ruleset |
| TM-072 | [lists](../data/TABLE-DICTIONARY.md#L855) | BC-12 | NavigationMenu | ساختار Menu و ترتیب/پیوند واقعی | لینک و visibility مجاز |
| TM-073 | [tags](../data/TABLE-DICTIONARY.md#L1382) | BC-12/09 | TagCatalog | نام/slug/scope واقعی | یکتایی و alias |
| TM-074 | [taggables](../data/TABLE-DICTIONARY.md#L1368) | BC-12/09 | TypedTagLink | tag و morph target | بدون orphan و افشای private |
| TM-075 | [media](../data/TABLE-DICTIONARY.md#L978) | BC-12/13 | AssetMetadata | path/disk و metadata/crop؛ manifest مستقل | checksum original/thumbnail و مالکیت |
| TM-076 | [shortlinks](../data/TABLE-DICTIONARY.md#L1329) | BC-02 | LegacyURLAlias | مسیر/هدف واقعی، redirect allow-list | عدم loop/open redirect و حفظ لینک مجاز |
| TM-077 | [email_feed](../data/TABLE-DICTIONARY.md#L630) | BC-12/11 | LegacyFeedRecord candidate | ساختار صرف؛ قرارداد مصرف/رضایت باز | حفظ شاهد؛ هیچ ارسال خودکار |

## DAT-11 — زیرساخت، اعلان و آمار (10 جدول)

مالک کار [MG-013](../backlog/CROSS-CUTTING.md)، [W-MG-013](../wbs/DISCOVERY-MIGRATION.md). نگاشت منطقی نامزد؛ همه ردیف‌ها نیازمند schema واقعی، قرارداد فیلد و تصویب G1.

| شناسه جدول | جدول و شاهد ایستا | مالک مقصد | موجودیت منطقی نامزد | داده/تبدیل ضروری | کنترل پذیرش اختصاصی |
|---|---|---|---|---|---|
| TM-078 | [meta](../data/TABLE-DICTIONARY.md#L1013) | مالکان موضوعی BC-01/03/05/07/08/13 | TypedDomainFields + LegacyMetadata | metable_type/id، key/value؛ تفکیک giftWallet، رتبه، VIP و سایر کلیدها فقط با شواهد | فهرست کلید و مالک/نوع؛ توازن و عدم انتشار اسرار |
| TM-079 | [options](../data/TABLE-DICTIONARY.md#L1081) | BC-13 و مالکان دامنه | TypedSettings | key/value و تمایز محیط/تجاری؛ secret منتقل نشود | allow-list و تأیید هر کلید، بدون reset قواعد |
| TM-080 | [notifications](../data/TABLE-DICTIONARY.md#L1067) | BC-11 | NotificationHistory | notifiable morph، متن/JSON و read state | گیرنده و خوانده‌شده؛ عدم ارسال مجدد |
| TM-081 | [adminNotifications](../data/TABLE-DICTIONARY.md#L23) | BC-11/13 | AdminNotificationHistory | نام camelCase، actor/recipient/payload واقعی | حفظ case-sensitive و scope مدیر |
| TM-082 | [activity_log](../data/TABLE-DICTIONARY.md#L9) | BC-13 | AuditHistory | user_id/action/section/activity JSON و زمان؛ retention | actor/outcome و masking |
| TM-083 | [user_logs](../data/TABLE-DICTIONARY.md#L1490) | BC-01/13 | AccountAuditHistory | user و نوع/زمان واقعی؛ retention | مالک و تاریخچه مجاز |
| TM-084 | [chart_data](../data/TABLE-DICTIONARY.md#L157) | BC-13 | HistoricalMetric/Archive | تعریف شاخص، زمان و مخرج واقعی | تطبیق آمار؛ عدم فرض یکسانی شاخص |
| TM-085 | [views](../data/TABLE-DICTIONARY.md#L1632) | BC-13 و مالک محتوا | ViewHistory/Aggregate | viewable morph و actor/time واقعی | تطبیق شمارش طبق مخرج مصوب |
| TM-086 | [visits](../data/TABLE-DICTIONARY.md#L1644) | BC-13 | VisitHistory/Aggregate | داده بازدید و شناسه/حریم خصوصی واقعی | شمارش و retention، عدم ورود شناسه حساس به سند |
| TM-087 | [failed_jobs](../data/TABLE-DICTIONARY.md#L659) | BC-13 | RestrictedOperationalArchive candidate | payload/exception و اسرار احتمالی؛ پیش‌فرض بدون import صف | عدم replay؛ تصمیم retention و حذف امن |

## ۱۲. موجودی خارج از 87 جدول

| نام/نوع شاهد | وضعیت | اقدام G0/G1 |
|---|---|---|
| [user](../data/TABLE-DICTIONARY.md#L1481) | ALTER و نه CREATE؛ MIG-001 | بررسی وجود واقعی، VIP و منبع معتبر؛ عدم ساخت جدول فرضی |
| fake_matches | SQL شرطی و FakeMatch؛ MIG-004 | بررسی schema و مصرف/رابطه؛ حفظ داده در صورت وجود و تعیین اثر آزمایشی |
| jobs، personal_access_tokens | تعریف CREATE متناظر در محدوده مرجع اثبات نشده | inventory واقعی و سیاست drain/revoke؛ هیچ replay یا انتقال token فعال |
| migrations لاراول | جدول داخلی خارج از شمارش | ثبت فهرست اجرا شده برای lineage؛ schema مقصد از migration جدید، نه replay تاریخچه قدیمی |
| Announcement، ComplaintCategory، Checkout و pivot/ستون‌های بدون CREATE متناظر | مدل/ارجاع به تنهایی شاهد جدول واقعی نیست | inventory و تطبیق مسیر مصرف و schema؛ افزایش مخرج واقعی در صورت کشف |
| داده فایل/کدهای provider/queue/cache/session و جدول‌های دستی احتمالی | منبع عملیاتی خارج از inventory ثابت | کشف مجاز، طبقه‌بندی، مالک و سیاست صریح؛ secrets در vault نه در snapshot عمومی |

## ۱۳. قرارداد تکمیل نگاشت فیلد

برای هر ستون واقعی و هر کلید JSON/meta/options ثبت شود: TM، source table/field/schema hash/type/null/default/PK/FK/unique، مقصد entity/field/schema version، قاعده تبدیل و واحد/precision، lookup/ID map، sensitivity، سیاست disposition، معیار تطبیق، DEC و approval. وضعیت هر فیلد یکی از preserve/transform/archive/exclude-approved/quarantine باشد؛ exclude فقط با دلیل و sign-off؛ فیلد ناشناخته quarantine یا توقف بر اساس اهمیت. نمونه قالب بدون داده واقعی: source=orders.wallet_share، target=OrderLine/PaymentAllocation (نامزد)، قاعده=بعد از تعیین DEC-024/025 و تطبیق wallet_used، کنترل=مجموع سهم در برابر مبلغ/receipt، وضعیت=در انتظار G0/G1. نمونه دیگر messages.reply_id: ابتدا نوع و معنای واقعی، سپس نگاشت typed source reference، هرگز cast کور به UUID.

کنترل: 87/87 TM یکتا، 11/11 DAT، MG-003…013. نگاشت فیزیکی همه فیلدها، schema واقعی و اعتبار ارتباطات از نمونه داده هنوز باز است؛ GAP-015 بسته نشده.
