# قراردادهای منطقی داده و یکپارچگی

شناسه AT-RW-ARCH-DATA-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [ARCHITECTURE.md](../ARCHITECTURE.md)، [DATA-MODEL.md](../DATA-MODEL.md)، [MIGRATION-PLAN.md](../MIGRATION-PLAN.md)، [SRS.md](../SRS.md)، [DECISIONS.md](../DECISIONS.md). همه نام‌ها و قراردادهای این سند طرح پیشنهادی هستند؛ schema/DDL یا API نهایی نیستند.

## ۱. مالکیت خانواده‌های داده

| خانواده فعلی | تعداد جدول | مالک پیشنهادی | جهت نگاشت (نامزد) | قید تصمیم |
|---|---:|---|---|---|
| DAT-01 | 14 | BC-01؛ BC-13 مدیریت تخصیص، BC-07 مصرف حساب تاییدشده | user/account/profile/identity verification/bank reference/role grants؛ OTP موقت جدا | DEC-005…009/027/040/041 |
| DAT-02 | 8 | BC-02 | game/platform/category/geography؛ داده مرجع و رابطه نوع‌دار | DEC-013/014/040 |
| DAT-03 | 11 | BC-03 | competition/revision/entry/invite/delegation؛ team/event/manual ساختاری مشروط | DEC-015…018/040 |
| DAT-04 | 9 | BC-04 | stages/groups/weeks/matches/proposals/deadlines/draw revision | DEC-019/020/040 |
| DAT-05 | 1 | BC-05 | medals، placement، rank history؛ rank در meta/users نیز | DEC-021/040 |
| DAT-06 | 9 | BC-07 و BC-08 | journal/postings/accounts/holds/orders/attempts/refunds/withdrawals؛ plans/entitlement/discount reservations | DEC-024…030/040 |
| DAT-07 | 8 | BC-09 و BC-06 | post/reply/reaction/follow/block؛ report/moderation | DEC-012/031/032/041 |
| DAT-08 | 3 | BC-10 | conversation/member/message/receipt؛ رسانه با BC-13 | DEC-031/034/036 |
| DAT-09 | 3 | BC-06 | ticket/message/complaint/decision؛ اثر نتیجه از BC-04 | DEC-023/034/041 |
| DAT-10 | 11 | BC-12 و BC-02 | content/page/asset/menu/tags؛ shortlink در Discovery؛ email_feed تعیین تکلیف | DEC-014/033/040 |
| DAT-11 | 10 | BC-11/13 و مالکان دامنه‌ای کلیدهای meta/options | notification/delivery/audit/projection/operational records؛ هر کلید meta به مالک موضوعی | DEC-034…041/043 |
| مجموع | 87 | 13 حوزه | حفظ سابقه موردنیاز، نگاشت واقعی در 12.08 | schema تولید باز |

11 خانواده، 87 جدول شناخته‌شده مطابق DATA-MODEL؛ تعداد و نام جداول مقصد تعیین نشده. 93 فایل Models و 117 migration در مستندات مرجع، نه تعداد جدول مقصد. mapping ستون، داده خارج از migration و morph alias نیازمند schema واقعی است.

## ۲. قراردادهای داده و تراکنش

- شناسه عددی/ULID/UUID برای aggregate جدید پس از تصمیم schema؛ legacy ID map مستقل با unique (source, entity_type, legacy_id). نامک و URL قدیمی با alias/redirect و policy؛ عدم افشای شناسه دلیل امنیت نیست.
- رابطه‌های حیاتی صریح و FK در صورت سازگاری؛ polymorphism فقط در دامنه‌ای که ارزش آن از کاهش قید بیشتر باشد، morph map پایدار. از meta چندمنظوره برای پول، رتبه، role و status پرهیز؛ metadata غیرحیاتی schema/version مشخص.
- زمان UTC در ذخیره‌سازی، timezone و تقویم نمایشی فارسی طبق قرارداد؛ deadline به timestamp قطعی و rules version وابسته. currency و precision به DEC-024؛ no float برای مبلغ قطعی.
- write مالکانه: هر aggregate از use case مالک تغییر کند؛ عملیات چنددامنه‌ای با orchestration و transaction واحد محلی؛ query projection کنترل‌شده می‌تواند read-only join کند. Isolation و lock order با تست MySQL، deadlock retry محدود.
- قید unique و version برای جلوگیری از تکرار. Constraint نمونه: یک نتیجه نهایی فعال برای match + version، یک provider receipt برای provider + external ID، یک journal business key در scope، یک outbox event ID، یک consumer inbox (consumer, event ID)، یک entitlement مصرف‌شده به ازای fulfillment؛ کلید دقیق بعد از تصمیم سهمیه و schema.
- حافظه cache، session و notification منابع حقیقت دامنه نیستند. invalidation پس از commit؛ cache key شامل scope/نسخه و visibility؛ cache عمومی هرگز داده private را شامل نشود.

## ۳. قراردادهای هماهنگی میان حوزه‌ها

| شناسه | تولیدکننده/مصرف‌کننده | عملیات/داده حداقلی | اتمیک و شکست | DEC |
|---|---|---|---|---|
| CT-001 | Identity → Competition/Finance | Eligibility(actor, account status, verification, game identity, policy version) | بررسی دوباره قبل از commit؛ عدم انتقال credential | 005/006/007/018/027 |
| CT-002 | Plans → Competition/Finance | Quote/Entitlement(user, product, amount, limits, expires, rules version) | snapshot سفارش، reservation مصرف؛ قیمت از client پذیرفته نشود | 024/029/030 |
| CT-003 | Competition ↔ Finance از orchestrator | Reserve/Release capacity, hold, order reference, expiry | local atomic برای write مشترک؛ timeout و پرداخت دیررس در reconciliation | 018/024/025/026 |
| CT-004 | Provider → Finance | VerifiedPayment(provider, attempt, reference, amount, currency, outcome) | verify بیرون lock؛ unique receipt و local atomic؛ replay بدون اثر اضافه | 025/037 |
| CT-005 | Match Engine → Ranking | FinalizedResult(match, result version, participants, score, rules version) | نتیجه و intent پایدار؛ ranking یکتا و قابل بازسازی؛ در صورت لازم sync قبل از صعود | 019/020/021 |
| CT-006 | Ranking → Finance | AwardIntent(competition, placement, result version, beneficiary, amount) | entitlement ثابت؛ journal/hold مستقل و idempotent؛ correction مصوب | 021/024/026 |
| CT-007 | Trust → Match Engine/Identity | AuthorizedDecision(case, actor, target, reason, expected version) | بررسی policy و نسخه؛ نتیجه/محدودیت تنها در مالک؛ audit | 005/020/023/032 |
| CT-008 | Social/Content → Discovery | PublishedProjection(entity, visibility, version, safe display fields) | projection eventual؛ مجوز در read path دوباره بررسی؛ عدم افشای pending | 012/014/031 |
| CT-009 | Messaging/Support/Identity → Platform Storage | AuthorizedFileAccess(actor, membership/ownership, file id, purpose) | policy قبل از URL/download؛ immutable key؛ no raw path | 034/041 |
| CT-010 | Domain → Notifications | NotificationIntent(event, recipient scope, template key, channel preference) | outbox/consumer inbox؛ عدم ارسال مجدد ناموجه؛ charge via Finance | 035/038 |
| CT-011 | Domain → Realtime | StateChanged(entity id, revision, safe payload, channel scope) | پس از commit؛ missed event/refetch، duplicate safe؛ broadcast منبع حقیقت نیست | 036/038 |
| CT-012 | Domain → Reporting/Admin | Safe read projection + audit event | read model مستقل؛ کنترل سطح دسترسی؛ درآمد از Finance contract | 024/039/041 |
| CT-013 | Platform → Providers | typed request/response, correlation, timeout, retry classification | failure/retry/reconcile؛ هیچ provider secret در payload/audit | 025/035/037 |
| CT-014 | Migration → Domain | snapshot/map/version/import outcome, source reference | import mode بدون اعلان/پرداخت/رتبه مجدد؛ validation و checksum | 040/043 |

هیچ payload، route یا جدول نام‌گذاری‌شده در این جدول API فیزیکی مصوب نیست؛ طراحی قرارداد و OpenAPI در مرحله توسعه پس از کاتالوگ عملیات DEC-002.

## ۴. رخدادها و تحویل قابل اعتماد

پیشنهاد Domain Event envelope: event_id، event_type، schema_version، occurred_at، aggregate_type/id/version، actor_ref (در صورت نیاز)، correlation_id، causation_id، payload حداقلی و scope. همه با allow-list و بدون OTP، token، اطلاعات بانکی کامل یا فایل خصوصی. نمونه نام‌های مفهومی CompetitionPublished، EntryConfirmed، MatchResultFinalized، RankingUpdated، AwardIntentCreated، PaymentVerified، RefundRequested، TicketReplied، MessageCreated.

Outbox transactional برای اثر بیرونی و پردازش ضروری پس از commit. worker با claim/lease، retry محدود و backoff، consumer inbox unique و اثر idempotent؛ crash بعد از تحویل ولی قبل از ack به تکرار منجر می‌شود؛ ادعای exactly-once شبکه‌ای ممنوع. اگر مصرف‌کننده نیاز به ترتیب دارد aggregate version و gap handling/refetch؛ queue transport به تنهایی ordering سراسری تضمین نمی‌کند. notify/broadcast ممکن است دیر برسند ولی منبع حقیقت DB پایدار بماند. برای invariant داخل یک تراکنش از event async به عنوان قفل جایگزین استفاده نشود. اعلان و گزارش eventual consistency؛ ظرفیت، finalization، ledger/hold strong local consistency. Provider خارجی eventual با receipt و reconciliation.

## ۵. نمونه قرارداد API و خطا

| گروه | ورودی/خروجی موردنیاز | ملاحظه |
|---|---|---|
| Public read | فهرست، فیلتر، pagination، slug، visibility | فقط فیلد عمومی؛ cache ایمن؛ 404/403 طبق سیاست |
| Auth | identifier/challenge/token/session، وضعیت verification | نه credential در خروجی؛ rate limit و revoke |
| Competition command | expected_version، action DTO، idempotency key حسب عملیات | مالک/تفویض/state/eligibility؛ conflict قابل پیگیری |
| Match proposal/finalization | match ID، expected version، score/time، actor | نتیجه/تایم state machine و قاعده اعتراض |
| Finance command | order/reference، amount از quote معتبر، idempotency key | snapshot و verify، عدم پذیرش price client، status واقعی |
| Support/message/upload | member/owner scope، media id، cursor | private و MIME/size، خطا بدون path داخلی |
| Admin operation | actor/permission، subject، reason، expected version | audit و bulk result per-item |
| Callback | provider event/reference و verify contract | untrusted until verified؛ CSRF/authorization جبرانی متناسب |
| Realtime | scoped channel، event id/revision، safe payload | auth مستقل، refetch و reconnect |

پیشنهاد status codes مطابق عملیات: 401 عدم احراز، 403 عدم مجوز، 404 نبود/پنهان‌سازی مصوب، 409 conflict/state، 422 validation، 429 rate limit، 5xx خطای غیرمنتظره؛ outcome و correlation ID، بدون stack trace. قرارداد نهایی status/error code، نسخه، idempotency scope/TTL، pagination و schema برای هر endpoint در DEC-002/008 و TR-011/012. Web/Livewire، API و jobs همان application action و policy را مصرف می‌کنند؛ منطق دوگانه ممنوع.

## ۶. انتقال داده و کنترل کیفیت

G0…G7 از MIGRATION-PLAN حفظ؛ پس از architecture approval، 12.08 mapping نسخه‌دار از schema واقعی. انتقال ابتدا مرجع/هویت، سپس رقابت/مشارکت/بازی/نتیجه، رتبه و مالی به ترتیب dependency واقعی، سپس اجتماع/پیام/CMS/اعلان و projections. مالی ترتیب دقیق و opening balances مستقل؛ migration job/observer به صورت عادی رویداد جدید تولید نکند. فایل ابتدا copy/manifest/checksum و تست مالک/غیرمالک، بعد تصمیم حذف منبع. OTP/session/queue pending به صورت پیش‌فرض قابل replay نیست؛ تعیین تکلیف callback و سفارش باز؛ retention و دسترسی source read-only. هیچ عملیات انتقال اجرا نشده است.

## ۷. معیار بازبینی

CT-001…014 قرارداد منطقی و موقت؛ یک مالک write، تست منفی دسترسی، concurrency و idempotency؛ هیچ state/action بدون تصمیم مصوب. هر قرارداد به FR/DEC/AC و آزمون مرتبط در BACKLOG متصل شود. نام/نوع ستون، cardinality، currency، formula، provider، payload، topology و SLA همچنان بازند.
