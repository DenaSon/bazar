# فهرست ردیابی و وابستگی Backlog

شناسه AT-RW-BL-INDEX-012 | نسخه 0.1.0 | تاریخ 2026-12-04
مرجع [BACKLOG.md](../BACKLOG.md)، [SRS.md](../SRS.md)، [RELEASE-MAP.md](../roadmap/RELEASE-MAP.md)، [TRACEABILITY.md](../TRACEABILITY.md).
هر رکورد FR/AC یک داستان اصلی دارد؛ هر داستان چند وظیفه با خروجی قابل تخمین دارد. ردیف‌های این فهرست ارجاع‌اند و effort جدید نیستند. پیوندها به خط شناسنامه داستان در پیوست‌ها هستند؛ وابستگی از متن story اخذ شده. وابستگی داستان به معنی قرارداد/داده/قابلیت موردنیاز برای پذیرش است، نه الزام پایان کامل همه storyهای قبلی پیش از شروع. تقدم عملیاتی task-level و critical path در WBS با تفکیک طراحی قرارداد، پیاده‌سازی محلی و آزمون integration تعیین می‌شود. هیچ کار انجام نشده.

## ۱. فهرست 84 داستان و رکورد تعریف

| داستان | موضوع | بسته | انتشار | FRهای مالک | تعداد TK | داستان‌های وابسته (قرارداد/پذیرش) | DEC مرتبط |
|---|---|---|---|---|---:|---|---|
| [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | ممیزی و تاریخچه | M0 | R1 | FR-128 | 4 | بستر مشترک/تصمیم مرتبط | DEC-039، DEC-042 |
| [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27) | قرارداد اتصال بیرونی | M0 | R1 | FR-131 | 3 | بستر مشترک/تصمیم مرتبط | DEC-008، DEC-010، DEC-034، DEC-037، DEC-038، DEC-042، DEC-044، DEC-046 |
| [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | ذخیره و تحویل فایل | M0 | R1 | FR-132 | 3 | بستر مشترک/تصمیم مرتبط | DEC-008، DEC-010، DEC-034، DEC-037، DEC-038، DEC-042، DEC-044، DEC-046 |
| [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | رخداد، صف و زمان‌بندی | M0 | R1 | FR-133، FR-134 | 4 | [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27) | DEC-008، DEC-010، DEC-034، DEC-037، DEC-038، DEC-042، DEC-044، DEC-046 |
| [US-M0-05](R1-FOUNDATION-COMMERCE.md#L89) | بومی‌سازی | M0 | R1 | FR-135 | 3 | بستر مشترک/تصمیم مرتبط | DEC-008، DEC-010، DEC-034، DEC-037، DEC-038، DEC-042، DEC-044، DEC-046 |
| [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | چرخه حساب و احراز | M1 | R1 | FR-006، FR-007، FR-008، FR-010، FR-012 | 4 | [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-005، DEC-006، DEC-007، DEC-008، DEC-009، DEC-013، DEC-012، DEC-034، DEC-041 |
| [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134) | API auth و عامل دوم | M1 | R1 | FR-011، FR-211 | 4 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | DEC-005، DEC-006، DEC-007، DEC-008، DEC-009، DEC-004 |
| [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | پروفایل، onboarding و ترجیحات | M1 | R1 | FR-013، FR-014، FR-015، FR-016 | 4 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-013، DEC-012، DEC-034، DEC-041 |
| [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180) | مدارک و حساب بانکی | M1 | R1 | FR-017، FR-110 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-013، DEC-012، DEC-034، DEC-041، DEC-005، DEC-032 |
| [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | مدیریت حساب، نقش و محدودیت | M1 | R1 | FR-018، FR-109، FR-122، FR-123 | 4 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-013، DEC-012، DEC-034، DEC-041، DEC-005، DEC-032، DEC-010 |
| [US-M1-06](R1-FOUNDATION-COMMERCE.md#L225) | جغرافیا و تنظیمات سایت | M1 | R1 | FR-125 | 3 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-005، DEC-010، DEC-013، DEC-032 |
| [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245) | پوسته و صفحات عمومی | M2 | R1 | FR-002، FR-004، FR-118، FR-119 | 4 | [US-M0-05](R1-FOUNDATION-COMMERCE.md#L89)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | DEC-014، DEC-012، DEC-033 |
| [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269) | کاتالوگ بازی و پلتفرم | M2 | R1 | FR-033، FR-034، FR-035 | 3 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-014، DEC-013 |
| [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | محتوا و رسانه پایه | M2 | R1 | FR-115، FR-117، FR-120 | 3 | [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | DEC-014، DEC-033 |
| [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313) | کشف و جست‌وجو | M2 | R1 | FR-001، FR-003، FR-005 | 3 | [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245)، [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291)، [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-014، DEC-012 |
| [US-M2-05](R1-FOUNDATION-COMMERCE.md#L335) | نقشه سایت و نگهداری مجاز | M2 | R1 | FR-129 | 3 | [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291)، [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-039، DEC-042 |
| [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355) | دفتر، مانده و hold | M3 | R1 | FR-081، FR-082، FR-086 | 4 | [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6)، [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | DEC-024، DEC-027، DEC-028 |
| [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | سفارش و پرداخت | M3 | R1 | FR-087، FR-088، FR-089، FR-090، FR-091 | 5 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-024، DEC-025، DEC-026، DEC-029 |
| [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404) | برداشت و رسیدگی | M3 | R1 | FR-083، FR-084 | 3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180) | DEC-024، DEC-027، DEC-028 |
| [US-M3-04](R1-FOUNDATION-COMMERCE.md#L425) | انتقال هدیه | M3 | R1 | FR-085 | 3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | DEC-024، DEC-027، DEC-028 |
| [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | وجوه مسابقه و بازپرداخت | M3 | R1 | FR-092، FR-093، FR-094، FR-095 | 4 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | DEC-024، DEC-025، DEC-026، DEC-029 |
| [US-M3-06](R1-FOUNDATION-COMMERCE.md#L469) | درآمد و گزارش مالی | M3 | R1 | FR-096 | 3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | DEC-024، DEC-025، DEC-026، DEC-029 |
| [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | طرح و حقوق Pro | M3 | R1 | FR-097، FR-098، FR-099، FR-252 | 4 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | DEC-029، DEC-030، DEC-004 |
| [US-M3-08](R1-FOUNDATION-COMMERCE.md#L513) | کد تخفیف | M3 | R1 | FR-100، FR-101 | 3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | DEC-029، DEC-030 |
| [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534) | ایجاد پیش‌نویس رقابت | M4 | R1 | FR-040، FR-041، FR-042 | 4 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156)، [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180)، [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445)، [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | DEC-017، DEC-018، DEC-019، DEC-024، DEC-029 |
| [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557) | انتشار و بازبینی | M4 | R1 | FR-043، FR-044، FR-124 | 3 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-017، DEC-018، DEC-019، DEC-024، DEC-029، DEC-005، DEC-010، DEC-013، DEC-032 |
| [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579) | چرخه و پنل رقابت | M4 | R1 | FR-045، FR-046 | 3 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | DEC-017، DEC-018، DEC-019، DEC-024، DEC-029 |
| [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | ثبت‌نام، سهمیه و دعوت | M4 | R1 | FR-048، FR-049، FR-050، FR-053، FR-054 | 5 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156)، [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269)، [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445)، [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489)، [US-M3-08](R1-FOUNDATION-COMMERCE.md#L513) | DEC-018، DEC-024، DEC-025، DEC-026 |
| [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | تفویض و محرومیت رقابت | M4 | R1 | FR-052، FR-055، FR-056، FR-057، FR-058 | 4 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-018، DEC-024، DEC-025، DEC-026، DEC-005، DEC-017 |
| [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651) | صفحات رقابت و براکت | M4 | R1 | FR-036، FR-037، FR-038، FR-039 | 3 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-012، DEC-014، DEC-017، DEC-036 |
| [US-M5-01](R1-MATCH-SOCIAL.md#L6) | قرعه حذفی و نسخه‌بندی | M5 | R1 | FR-059، FR-060، FR-065 | 4 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | DEC-019، DEC-020، DEC-021 |
| [US-M5-02](R1-MATCH-SOCIAL.md#L29) | گروه و لیگ رفت‌وبرگشت | M5 | R1 | FR-061، FR-062، FR-220 | 4 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | DEC-019، DEC-020، DEC-021، DEC-004 |
| [US-M5-03](R1-MATCH-SOCIAL.md#L52) | صعود و جایگاه گروهی/حذفی | M5 | R1 | FR-063، FR-064، FR-222 | 4 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-02](R1-MATCH-SOCIAL.md#L29)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-019، DEC-020، DEC-021، DEC-004 |
| [US-M5-04](R1-MATCH-SOCIAL.md#L75) | زمان و برنامه بازی | M5 | R1 | FR-066، FR-067، FR-068 | 3 | [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-01](R1-MATCH-SOCIAL.md#L6) | DEC-020، DEC-021، DEC-023 |
| [US-M5-05](R1-MATCH-SOCIAL.md#L97) | نتیجه و نهایی‌سازی | M5 | R1 | FR-069، FR-070، FR-072 | 4 | [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-04](R1-MATCH-SOCIAL.md#L75)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-020، DEC-021، DEC-023 |
| [US-M5-06](R1-MATCH-SOCIAL.md#L120) | مهلت و چهار حالت خودکار | M5 | R1 | FR-071، FR-243، FR-244، FR-245، FR-246 | 4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-04](R1-MATCH-SOCIAL.md#L75)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-020، DEC-021، DEC-023، DEC-004 |
| [US-M5-07](R1-MATCH-SOCIAL.md#L145) | رتبه و سابقه | M5 | R1 | FR-073، FR-074، FR-075، FR-077، FR-218 | 4 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-02](R1-MATCH-SOCIAL.md#L29)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-021، DEC-026، DEC-033، DEC-004 |
| [US-M5-08](R1-MATCH-SOCIAL.md#L170) | توزیع جایزه | M5 | R1 | FR-076 | 3 | [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | DEC-021، DEC-026، DEC-033 |
| [US-M5-09](R1-MATCH-SOCIAL.md#L190) | شکایت و تصمیم | M5 | R1 | FR-078، FR-079، FR-080 | 4 | [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-023، DEC-020 |
| [US-M5-10](R1-MATCH-SOCIAL.md#L213) | براکت زنده | M5 | R1 | FR-209 | 3 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-036، DEC-004 |
| [US-M5-11](R1-MATCH-SOCIAL.md#L233) | اثر محرومیت | M5 | R1 | FR-251 | 3 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-018، DEC-004 |
| [US-M6-01](R1-MATCH-SOCIAL.md#L253) | روابط و تعامل | M6 | R1 | FR-024، FR-025، FR-026، FR-027 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-012، DEC-031 |
| [US-M6-02](R1-MATCH-SOCIAL.md#L276) | خوراک و دیوار | M6 | R1 | FR-019، FR-020، FR-021، FR-022، FR-023 | 4 | [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-012، DEC-031 |
| [US-M6-03](R1-MATCH-SOCIAL.md#L301) | چت خصوصی | M6 | R1 | FR-028، FR-029، FR-030، FR-031 | 4 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-031، DEC-036، DEC-034 |
| [US-M6-04](R1-MATCH-SOCIAL.md#L325) | تیکت و پشتیبانی | M6 | R1 | FR-102، FR-103، FR-104، FR-105 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-09](R1-MATCH-SOCIAL.md#L190)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-023، DEC-034 |
| [US-M6-05](R1-MATCH-SOCIAL.md#L348) | گزارش تخلف و moderation | M6 | R1 | FR-106، FR-107، FR-108 | 3 | [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-005، DEC-012، DEC-032 |
| [US-M6-06](R1-MATCH-SOCIAL.md#L370) | اعلان و ارسال تراکنشی | M6 | R1 | FR-111، FR-112، FR-113، FR-236 | 4 | [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67)، [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156)، [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | DEC-035، DEC-036، DEC-038، DEC-004 |
| [US-M7-01](R1-MATCH-SOCIAL.md#L394) | داشبورد مدیریت | M7 | R1 | FR-121 | 3 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557)، [US-M6-04](R1-MATCH-SOCIAL.md#L325)، [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404)، [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180) | DEC-005، DEC-010، DEC-013، DEC-032 |
| [US-M7-02](R1-MATCH-SOCIAL.md#L414) | آمار و شاخص‌ها | M7 | R1 | FR-126، FR-127 | 3 | [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6)، [US-M3-06](R1-FOUNDATION-COMMERCE.md#L469)، [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | DEC-039، DEC-042 |
| [US-M7-03](R1-MATCH-SOCIAL.md#L435) | API پایه و سازگاری | M7 | R1 | FR-130 | 3 | [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134)، [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-008، DEC-010، DEC-034، DEC-037، DEC-038، DEC-042، DEC-044، DEC-046 |
| [US-S1-01](R2-EXTENSIONS.md#L6) | ورود اجتماعی و تداوم حساب | S1 | R2 | FR-009 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27) | DEC-005، DEC-006، DEC-007، DEC-008، DEC-009 |
| [US-S1-02](R2-EXTENSIONS.md#L26) | آرشیو و مخاطبان چت | S1 | R2 | FR-032، FR-223 | 3 | [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M6-03](R1-MATCH-SOCIAL.md#L301) | DEC-031، DEC-036، DEC-034، DEC-004 |
| [US-S1-03](R2-EXTENSIONS.md#L47) | رقابت دستی و آزمایشی | S1 | R2 | FR-047 | 3 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | DEC-017، DEC-018، DEC-019، DEC-024، DEC-029 |
| [US-S1-04](R2-EXTENSIONS.md#L67) | دعوت شماره ثبت‌نشده | S1 | R2 | FR-051 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M6-06](R1-MATCH-SOCIAL.md#L370) | DEC-018، DEC-024، DEC-025، DEC-026 |
| [US-S1-05](R2-EXTENSIONS.md#L87) | اعلان همگانی و عدم فعالیت | S1 | R2 | FR-114 | 3 | [US-M6-06](R1-MATCH-SOCIAL.md#L370)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67)، [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | DEC-035، DEC-036، DEC-038 |
| [US-S1-06](R2-EXTENSIONS.md#L107) | تعامل مقاله | S1 | R2 | FR-116 | 3 | [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M6-05](R1-MATCH-SOCIAL.md#L348)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | DEC-014، DEC-033 |
| [US-S1-07](R2-EXTENSIONS.md#L127) | بازبینی ثبت‌نام | S1 | R2 | FR-201 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | DEC-004، DEC-007 |
| [US-S1-08](R2-EXTENSIONS.md#L147) | براکت منتخب، اسلایدر و تیزر | S1 | R2 | FR-210، FR-213، FR-249 | 3 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313)، [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291)، [US-M5-10](R1-MATCH-SOCIAL.md#L213) | DEC-004، DEC-014، DEC-036، DEC-033 |
| [US-S1-09](R2-EXTENSIONS.md#L169) | کتابخانه رسانه | S1 | R2 | FR-212 | 3 | [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-033، DEC-004، DEC-034 |
| [US-S1-10](R2-EXTENSIONS.md#L189) | عملیات گروهی مدیریت | S1 | R2 | FR-228 | 3 | [US-M6-05](R1-MATCH-SOCIAL.md#L348)، [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201)، [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | DEC-032، DEC-004 |
| [US-S1-11](R2-EXTENSIONS.md#L209) | مدیریت دستگاه‌ها | S1 | R2 | FR-230 | 3 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109)، [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134) | DEC-009، DEC-004 |
| [US-S2-01](R2-EXTENSIONS.md#L229) | دوحذفی | S2 | R2 | FR-202 | 3 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-02](R1-MATCH-SOCIAL.md#L29)، [US-M5-03](R1-MATCH-SOCIAL.md#L52)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-019، DEC-004 |
| [US-S2-02](R2-EXTENSIONS.md#L249) | تیم و حاکمیت | S2 | R2 | FR-204، FR-205، FR-206 | 3 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156)، [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-S1-04](R2-EXTENSIONS.md#L67)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | DEC-015، DEC-004 |
| [US-S2-03](R2-EXTENSIONS.md#L271) | رقابت تیمی | S2 | R2 | FR-207 | 4 | [US-S2-02](R2-EXTENSIONS.md#L249)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M5-08](R1-MATCH-SOCIAL.md#L170)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | DEC-015، DEC-004 |
| [US-S2-04](R2-EXTENSIONS.md#L292) | حکم قهرمانی | S2 | R2 | FR-208 | 3 | [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M5-08](R1-MATCH-SOCIAL.md#L170)، [US-M6-06](R1-MATCH-SOCIAL.md#L370)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-033، DEC-004 |
| [US-S2-05](R2-EXTENSIONS.md#L312) | ایونت مستقل و ترکیبی | S2 | R2 | FR-215، FR-216 | 4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | DEC-016، DEC-004 |
| [US-S2-06](R2-EXTENSIONS.md#L334) | Free for all | S2 | R2 | FR-221 | 3 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-019، DEC-004 |
| [US-S2-07](R2-EXTENSIONS.md#L354) | لیگ قهرمانان | S2 | R2 | FR-229 | 3 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-02](R1-MATCH-SOCIAL.md#L29)، [US-M5-03](R1-MATCH-SOCIAL.md#L52) | DEC-019، DEC-004 |
| [US-S2-08](R2-EXTENSIONS.md#L374) | تاریخچه و سوابق رودررو | S2 | R2 | FR-232، FR-235 | 3 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M5-04](R1-MATCH-SOCIAL.md#L75)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145) | DEC-021، DEC-004، DEC-022 |
| [US-S2-09](R2-EXTENSIONS.md#L395) | حذفی رفت‌وبرگشت | S2 | R2 | FR-237 | 3 | [US-M5-01](R1-MATCH-SOCIAL.md#L6)، [US-M5-03](R1-MATCH-SOCIAL.md#L52)، [US-M5-05](R1-MATCH-SOCIAL.md#L97)، [US-M5-07](R1-MATCH-SOCIAL.md#L145)، [US-M5-02](R1-MATCH-SOCIAL.md#L29) | DEC-019، DEC-004 |
| [US-S3-01](R2-EXTENSIONS.md#L415) | ورودی پویا | S3 | R2 | FR-203 | 3 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445)، [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | DEC-030، DEC-004 |
| [US-S3-02](R2-EXTENSIONS.md#L435) | دونیت | S3 | R2 | FR-217 | 3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | DEC-030، DEC-004 |
| [US-S3-03](R2-EXTENSIONS.md#L455) | پیامک دسته‌ای برگزارکننده | S3 | R2 | FR-219 | 3 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600)، [US-S1-04](R2-EXTENSIONS.md#L67)، [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355)، [US-M6-06](R1-MATCH-SOCIAL.md#L370)، [US-S1-05](R2-EXTENSIONS.md#L87) | DEC-035، DEC-004 |
| [US-S3-04](R2-EXTENSIONS.md#L475) | بنر تبلیغاتی | S3 | R2 | FR-224 | 3 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313)، [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | DEC-033، DEC-004 |
| [US-S3-05](R2-EXTENSIONS.md#L495) | اسپانسر و تأمین جایزه | S3 | R2 | FR-225، FR-234 | 4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651)، [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534)، [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626)، [US-M5-08](R1-MATCH-SOCIAL.md#L170)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445)، [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | DEC-033، DEC-004، DEC-030 |
| [US-S3-06](R2-EXTENSIONS.md#L517) | اعتبارسنجی بانکی و محدودیت پرداخت | S3 | R2 | FR-226، FR-227 | 4 | [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180)، [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404)، [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378)، [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27) | DEC-027، DEC-004 |
| [US-S4-01](R2-EXTENSIONS.md#L539) | گروه اجتماعی | S4 | R2 | FR-233 | 3 | [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M6-05](R1-MATCH-SOCIAL.md#L348) | DEC-031، DEC-004 |
| [US-S4-02](R2-EXTENSIONS.md#L559) | آلبوم، نظرسنجی و رشتو | S4 | R2 | FR-238، FR-239، FR-240 | 4 | [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | DEC-004، DEC-031 |
| [US-S4-03](R2-EXTENSIONS.md#L582) | ویرایش، جست‌وجو و واکنش متنوع | S4 | R2 | FR-241، FR-242، FR-247 | 4 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313)، [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253) | DEC-031، DEC-004، DEC-012 |
| [US-S4-04](R2-EXTENSIONS.md#L605) | استوری | S4 | R2 | FR-248 | 3 | [US-M6-02](R1-MATCH-SOCIAL.md#L276)، [US-M6-01](R1-MATCH-SOCIAL.md#L253)، [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-031، DEC-004 |
| [US-S4-05](R2-EXTENSIONS.md#L625) | Push مرورگر | S4 | R2 | FR-250 | 3 | [US-M6-03](R1-MATCH-SOCIAL.md#L301)، [US-M6-06](R1-MATCH-SOCIAL.md#L370)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-036، DEC-004 |
| [US-S5-01](R2-EXTENSIONS.md#L645) | API جامع | S5 | R2 | FR-214 | 3 | [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134)، [US-M7-03](R1-MATCH-SOCIAL.md#L435)، [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27)، [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | DEC-004، DEC-002، DEC-008 |
| [US-X0-01](R2-EXTENSIONS.md#L665) | تعریف Head to Head | X0 | HOLD | FR-231 | 2 | بستر مشترک/تصمیم مرتبط | DEC-022، DEC-004 |
| [US-X0-02](R2-EXTENSIONS.md#L684) | تعریف «استزیم» | X0 | HOLD | FR-253 | 2 | بستر مشترک/تصمیم مرتبط | DEC-022، DEC-004 |

### وابستگی متقابل

0 خوشه وابستگی متقابل در گراف story-level وجود دارد؛ این خوشه‌ها نقص الگوریتم یا schedule غیرقابل اجرا اثبات نمی‌کنند. باید قراردادهای لازم ابتدا در TX-002 طراحی، پیاده‌سازی محلی جدا، و هماهنگی در M8/S6 آزموده شود. نباید یال‌های این گراف را مستقیماً finish-to-start وارد WBS کرد.

هیچ خوشه چندداستانی یافت نشد.

پیش‌نیاز سخت انتشار: R1 پس از M8 و RG-00…05؛ R2 پس از R1 و RG-06/07 و S6. برای R2، دعوت ثبت‌نشده FR-051 شرط کار پیامک دسته‌ای و دعوت تیم مطابق TRACEABILITY است. قراردادهای مشترک زیرساخت و مدل داده از M0؛ ترتیب داخل داستان: آماده‌سازی contract/schema/policy پیش از Action، FE پس از contract mock یا همزمان، QA محلی پس از خروجی قابل آزمون؛ آزمون یکپارچه و migration طبق [CROSS-CUTTING.md](CROSS-CUTTING.md). وظایف صرفاً DISC بعد از دریافت شاهد و تصویب؛ HOLD بدون کار ساخت.

## ۲. ردیابی معکوس تمام 188 رکورد

| FR / AC | قابلیت | انتشار | بسته | داستان اصلی | TR | وضعیت منبع نقشه راه |
|---|---|---|---|---|---|---|
| FR-001 / AC-001 | خانه و کشف | R1 | M2 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-002 / AC-002 | ناوبری و ظاهر | R1 | M2 | [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-003 / AC-003 | جست‌وجوی سراسری | R1 | M2 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-004 / AC-004 | صفحات معرفی | R1 | M2 | [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-005 / AC-005 | کشف برگزارکننده و لینک کوتاه | R1 | M2 | [US-M2-04](R1-FOUNDATION-COMMERCE.md#L313) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-006 / AC-006 | ثبت‌نام استاندارد | R1 | M1 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-007 / AC-007 | ثبت‌نام و ورود OTP | R1 | M1 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-008 / AC-008 | ورود با گذرواژه | R1 | M1 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-009 / AC-009 | ورود اجتماعی | R2 | S1 | [US-S1-01](R2-EXTENSIONS.md#L6) | — | مشروط به تصمیم/شاهد |
| FR-010 / AC-010 | بازیابی و خروج | R1 | M1 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-011 / AC-011 | احراز API | R1 | M1 | [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-012 / AC-012 | تکمیل پروفایل | R1 | M1 | [US-M1-01](R1-FOUNDATION-COMMERCE.md#L109) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-013 / AC-013 | آشنایی اولیه | R1 | M1 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-014 / AC-014 | پروفایل عمومی و داخلی | R1 | M1 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-015 / AC-015 | تنظیمات حساب | R1 | M1 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-016 / AC-016 | ترجیحات و شناسه بازی | R1 | M1 | [US-M1-03](R1-FOUNDATION-COMMERCE.md#L156) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-017 / AC-017 | مدارک و اطلاعات بانکی | R1 | M1 | [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-018 / AC-018 | غیرفعال‌سازی حساب | R1 | M1 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-019 / AC-019 | خوراک اجتماعی | R1 | M6 | [US-M6-02](R1-MATCH-SOCIAL.md#L276) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-020 / AC-020 | انتشار پست | R1 | M6 | [US-M6-02](R1-MATCH-SOCIAL.md#L276) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-021 / AC-021 | تأیید دیوار | R1 | M6 | [US-M6-02](R1-MATCH-SOCIAL.md#L276) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-022 / AC-022 | پاسخ و بازنشر | R1 | M6 | [US-M6-02](R1-MATCH-SOCIAL.md#L276) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-023 / AC-023 | مدیریت پست | R1 | M6 | [US-M6-02](R1-MATCH-SOCIAL.md#L276) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-024 / AC-024 | دنبال‌کردن | R1 | M6 | [US-M6-01](R1-MATCH-SOCIAL.md#L253) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-025 / AC-025 | بلاک و رفع بلاک | R1 | M6 | [US-M6-01](R1-MATCH-SOCIAL.md#L253) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-026 / AC-026 | واکنش و امتیاز | R1 | M6 | [US-M6-01](R1-MATCH-SOCIAL.md#L253) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-027 / AC-027 | ذخیره و دنبال‌کردن محتوا | R1 | M6 | [US-M6-01](R1-MATCH-SOCIAL.md#L253) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-028 / AC-028 | فهرست و ایجاد چت | R1 | M6 | [US-M6-03](R1-MATCH-SOCIAL.md#L301) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-029 / AC-029 | پیام و رسانه | R1 | M6 | [US-M6-03](R1-MATCH-SOCIAL.md#L301) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-030 / AC-030 | وضعیت و حذف پیام | R1 | M6 | [US-M6-03](R1-MATCH-SOCIAL.md#L301) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-031 / AC-031 | حضور و ارتباط بلادرنگ | R1 | M6 | [US-M6-03](R1-MATCH-SOCIAL.md#L301) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-032 / AC-032 | آرشیو گفتگو | R2 | S1 | [US-S1-02](R2-EXTENSIONS.md#L26) | — | مشروط به تصمیم/شاهد |
| FR-033 / AC-033 | صفحه بازی و کشف | R1 | M2 | [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-034 / AC-034 | مدیریت کاتالوگ | R1 | M2 | [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-035 / AC-035 | شناسه پلتفرم | R1 | M2 | [US-M2-02](R1-FOUNDATION-COMMERCE.md#L269) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-036 / AC-036 | فهرست رقابت | R1 | M4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-037 / AC-037 | جزئیات رقابت | R1 | M4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-038 / AC-038 | نمای براکت و جدول | R1 | M4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-039 / AC-039 | محتوای رقابت | R1 | M4 | [US-M4-06](R1-FOUNDATION-COMMERCE.md#L651) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-040 / AC-040 | شرایط ایجاد | R1 | M4 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-041 / AC-041 | تعریف رقابت | R1 | M4 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-042 / AC-042 | هزینه ایجاد و پیش‌پرداخت | R1 | M4 | [US-M4-01](R1-FOUNDATION-COMMERCE.md#L534) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-043 / AC-043 | درخواست انتشار | R1 | M4 | [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-044 / AC-044 | ویرایش و بازبینی | R1 | M4 | [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-045 / AC-045 | چرخه حیات | R1 | M4 | [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-046 / AC-046 | مسابقات من و مدیریت تنظیمات | R1 | M4 | [US-M4-03](R1-FOUNDATION-COMMERCE.md#L579) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-047 / AC-047 | رقابت دستی/آزمایشی | R2 | S1 | [US-S1-03](R2-EXTENSIONS.md#L47) | — | مشروط به تصمیم/شاهد |
| FR-048 / AC-048 | ثبت‌نام و بلیت | R1 | M4 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-049 / AC-049 | سهمیه و شانس مجدد | R1 | M4 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-050 / AC-050 | دعوت ثبت‌شده | R1 | M4 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-051 / AC-051 | دعوت ثبت‌نشده | R2 | S1 | [US-S1-04](R2-EXTENSIONS.md#L67) | — | مشروط به تصمیم/شاهد |
| FR-052 / AC-052 | محدودیت و محرومیت رقابت | R1 | M4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-053 / AC-053 | انصراف و بازپرداخت | R1 | M4 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-054 / AC-054 | سوابق مشارکت | R1 | M4 | [US-M4-04](R1-FOUNDATION-COMMERCE.md#L600) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-055 / AC-055 | دعوت مدیر | R1 | M4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-056 / AC-056 | مدیریت مجوز تفویضی | R1 | M4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-057 / AC-057 | اجرای عملیات مجاز | R1 | M4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-058 / AC-058 | تنظیمات محدود و رسانه | R1 | M4 | [US-M4-05](R1-FOUNDATION-COMMERCE.md#L626) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-059 / AC-059 | انتخاب قالب | R1 | M5 | [US-M5-01](R1-MATCH-SOCIAL.md#L6) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-060 / AC-060 | قرعه حذفی و Bye | R1 | M5 | [US-M5-01](R1-MATCH-SOCIAL.md#L6) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-061 / AC-061 | گروه‌بندی | R1 | M5 | [US-M5-02](R1-MATCH-SOCIAL.md#L29) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-062 / AC-062 | لیگ و هفته‌ها | R1 | M5 | [US-M5-02](R1-MATCH-SOCIAL.md#L29) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-063 / AC-063 | صعود گروهی | R1 | M5 | [US-M5-03](R1-MATCH-SOCIAL.md#L52) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-064 / AC-064 | پیشروی حذفی و رده سوم | R1 | M5 | [US-M5-03](R1-MATCH-SOCIAL.md#L52) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-065 / AC-065 | بازقرعه و تغییر مشارکت | R1 | M5 | [US-M5-01](R1-MATCH-SOCIAL.md#L6) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-066 / AC-066 | برنامه بازی‌های من | R1 | M5 | [US-M5-04](R1-MATCH-SOCIAL.md#L75) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-067 / AC-067 | مهلت مرحله | R1 | M5 | [US-M5-04](R1-MATCH-SOCIAL.md#L75) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-068 / AC-068 | مذاکره زمان | R1 | M5 | [US-M5-04](R1-MATCH-SOCIAL.md#L75) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-069 / AC-069 | پیشنهاد نتیجه | R1 | M5 | [US-M5-05](R1-MATCH-SOCIAL.md#L97) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-070 / AC-070 | ثبت مستقیم و ترتیب بازی‌ها | R1 | M5 | [US-M5-05](R1-MATCH-SOCIAL.md#L97) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-071 / AC-071 | مهلت و تأیید خودکار | R1 | M5 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-072 / AC-072 | اثر نتیجه | R1 | M5 | [US-M5-05](R1-MATCH-SOCIAL.md#L97) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-073 / AC-073 | رتبه و جست‌وجو | R1 | M5 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-074 / AC-074 | محاسبه رتبه و مهارت | R1 | M5 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-075 / AC-075 | جایگاه و مدال | R1 | M5 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-076 / AC-076 | جایزه | R1 | M5 | [US-M5-08](R1-MATCH-SOCIAL.md#L170) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-077 / AC-077 | رتبه برگزارکننده | R1 | M5 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-078 / AC-078 | ثبت اعتراض | R1 | M5 | [US-M5-09](R1-MATCH-SOCIAL.md#L190) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-079 / AC-079 | رسیدگی و ارجاع | R1 | M5 | [US-M5-09](R1-MATCH-SOCIAL.md#L190) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-080 / AC-080 | اثر تصمیم شکایت | R1 | M5 | [US-M5-09](R1-MATCH-SOCIAL.md#L190) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-081 / AC-081 | موجودی و سوابق | R1 | M3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-082 / AC-082 | دارایی مسدود | R1 | M3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-083 / AC-083 | درخواست برداشت | R1 | M3 | [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-084 / AC-084 | لغو و رسیدگی برداشت | R1 | M3 | [US-M3-03](R1-FOUNDATION-COMMERCE.md#L404) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-085 / AC-085 | انتقال هدیه | R1 | M3 | [US-M3-04](R1-FOUNDATION-COMMERCE.md#L425) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-086 / AC-086 | کنترل مالی مدیریتی | R1 | M3 | [US-M3-01](R1-FOUNDATION-COMMERCE.md#L355) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-087 / AC-087 | سفارش محصول | R1 | M3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-088 / AC-088 | پرداخت درگاه | R1 | M3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-089 / AC-089 | پرداخت کیف پول | R1 | M3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-090 / AC-090 | پرداخت ترکیبی | R1 | M3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-091 / AC-091 | تأیید پرداخت و نهایی‌سازی | R1 | M3 | [US-M3-02](R1-FOUNDATION-COMMERCE.md#L378) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-092 / AC-092 | کمیسیون رقابت | R1 | M3 | [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-093 / AC-093 | ورودی و آزادسازی | R1 | M3 | [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-094 / AC-094 | تأمین جایزه | R1 | M3 | [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-095 / AC-095 | لغو و بازپرداخت | R1 | M3 | [US-M3-05](R1-FOUNDATION-COMMERCE.md#L445) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-096 / AC-096 | درآمد و گزارش مالی | R1 | M3 | [US-M3-06](R1-FOUNDATION-COMMERCE.md#L469) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-097 / AC-097 | طرح‌ها و تعرفه | R1 | M3 | [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-098 / AC-098 | خرید و تمدید | R1 | M3 | [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-099 / AC-099 | محدودیت امکانات | R1 | M3 | [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-100 / AC-100 | تخفیف مدیریتی | R1 | M3 | [US-M3-08](R1-FOUNDATION-COMMERCE.md#L513) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-101 / AC-101 | تخفیف مسابقه | R1 | M3 | [US-M3-08](R1-FOUNDATION-COMMERCE.md#L513) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-102 / AC-102 | ایجاد و فهرست تیکت | R1 | M6 | [US-M6-04](R1-MATCH-SOCIAL.md#L325) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-103 / AC-103 | گفتگو و پیوست | R1 | M6 | [US-M6-04](R1-MATCH-SOCIAL.md#L325) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-104 / AC-104 | مدیریت پشتیبانی | R1 | M6 | [US-M6-04](R1-MATCH-SOCIAL.md#L325) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-105 / AC-105 | تیکت مرتبط با رقابت | R1 | M6 | [US-M6-04](R1-MATCH-SOCIAL.md#L325) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-106 / AC-106 | گزارش تخلف | R1 | M6 | [US-M6-05](R1-MATCH-SOCIAL.md#L348) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-107 / AC-107 | رسیدگی گزارش و محتوا | R1 | M6 | [US-M6-05](R1-MATCH-SOCIAL.md#L348) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-108 / AC-108 | ضد هرزنامه و محتوا | R1 | M6 | [US-M6-05](R1-MATCH-SOCIAL.md#L348) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-109 / AC-109 | محدودیت حساب | R1 | M1 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-110 / AC-110 | بازبینی هویت و بانک | R1 | M1 | [US-M1-04](R1-FOUNDATION-COMMERCE.md#L180) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-111 / AC-111 | صندوق اعلان | R1 | M6 | [US-M6-06](R1-MATCH-SOCIAL.md#L370) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-112 / AC-112 | اعلان رویداد و اقدام | R1 | M6 | [US-M6-06](R1-MATCH-SOCIAL.md#L370) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-113 / AC-113 | پیامک و ایمیل | R1 | M6 | [US-M6-06](R1-MATCH-SOCIAL.md#L370) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-114 / AC-114 | اعلان همگانی و عدم فعالیت | R2 | S1 | [US-S1-05](R2-EXTENSIONS.md#L87) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-115 / AC-115 | وبلاگ و ویدئو | R1 | M2 | [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-116 / AC-116 | تعامل مقاله | R2 | S1 | [US-S1-06](R2-EXTENSIONS.md#L107) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-117 / AC-117 | مدیریت مطلب | R1 | M2 | [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-118 / AC-118 | برگه، قوانین و FAQ | R1 | M2 | [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-119 / AC-119 | منو و قالب | R1 | M2 | [US-M2-01](R1-FOUNDATION-COMMERCE.md#L245) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-120 / AC-120 | رسانه محتوا | R1 | M2 | [US-M2-03](R1-FOUNDATION-COMMERCE.md#L291) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-121 / AC-121 | داشبورد مدیریت | R1 | M7 | [US-M7-01](R1-MATCH-SOCIAL.md#L394) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-122 / AC-122 | مدیریت کاربران | R1 | M1 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-123 / AC-123 | نقش و مجوز | R1 | M1 | [US-M1-05](R1-FOUNDATION-COMMERCE.md#L201) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-124 / AC-124 | نظارت رقابت | R1 | M4 | [US-M4-02](R1-FOUNDATION-COMMERCE.md#L557) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-125 / AC-125 | مدیریت جغرافیا و تنظیمات | R1 | M1 | [US-M1-06](R1-FOUNDATION-COMMERCE.md#L225) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-126 / AC-126 | شمارش بازدید | R1 | M7 | [US-M7-02](R1-MATCH-SOCIAL.md#L414) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-127 / AC-127 | شاخص‌های مدیریتی | R1 | M7 | [US-M7-02](R1-MATCH-SOCIAL.md#L414) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-128 / AC-128 | تاریخچه و ممیزی | R1 | M0 | [US-M0-01](R1-FOUNDATION-COMMERCE.md#L6) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-129 / AC-129 | نقشه سایت و نگهداری | R1 | M2 | [US-M2-05](R1-FOUNDATION-COMMERCE.md#L335) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-130 / AC-130 | رابط API پایه | R1 | M7 | [US-M7-03](R1-MATCH-SOCIAL.md#L435) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-131 / AC-131 | اتصال ارائه‌دهنده | R1 | M0 | [US-M0-02](R1-FOUNDATION-COMMERCE.md#L27) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-132 / AC-132 | فایل عمومی و خصوصی | R1 | M0 | [US-M0-03](R1-FOUNDATION-COMMERCE.md#L47) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-133 / AC-133 | رویداد و کانال | R1 | M0 | [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-134 / AC-134 | صف و وظایف دوره‌ای | R1 | M0 | [US-M0-04](R1-FOUNDATION-COMMERCE.md#L67) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-135 / AC-135 | بومی‌سازی | R1 | M0 | [US-M0-05](R1-FOUNDATION-COMMERCE.md#L89) | — | پیشنهادی؛ تصویب دامنه باز |
| FR-201 / AC-201 | بازبینی اطلاعات ثبت‌نام — مهمان | R2 | S1 | [US-S1-07](R2-EXTENSIONS.md#L127) | TR-001 | مشروط به تصمیم/شاهد |
| FR-202 / AC-202 | دوحذفی — برگزارکننده | R2 | S2 | [US-S2-01](R2-EXTENSIONS.md#L229) | TR-002 | مشروط به تصمیم/شاهد |
| FR-203 / AC-203 | قیمت ورودی پویا — برگزارکننده | R2 | S3 | [US-S3-01](R2-EXTENSIONS.md#L415) | TR-003 | مشروط به تصمیم/شاهد |
| FR-204 / AC-204 | ساخت و پروفایل تیم — مالک تیم | R2 | S2 | [US-S2-02](R2-EXTENSIONS.md#L249) | TR-004 | مشروط به تصمیم/شاهد |
| FR-205 / AC-205 | عضویت تیم — مالک/کاپیتان/کاربر | R2 | S2 | [US-S2-02](R2-EXTENSIONS.md#L249) | TR-004 | مشروط به تصمیم/شاهد |
| FR-206 / AC-206 | حاکمیت تیم — مالک/کاپیتان | R2 | S2 | [US-S2-02](R2-EXTENSIONS.md#L249) | TR-004 | مشروط به تصمیم/شاهد |
| FR-207 / AC-207 | رقابت تیمی — تیم/برگزارکننده | R2 | S2 | [US-S2-03](R2-EXTENSIONS.md#L271) | TR-004 | مشروط به تصمیم/شاهد |
| FR-208 / AC-208 | حکم قهرمانی — سیستم/برنده | R2 | S2 | [US-S2-04](R2-EXTENSIONS.md#L292) | TR-005 | مشروط به تصمیم/شاهد |
| FR-209 / AC-209 | براکت زنده — بازدیدکننده مجاز | R1 | M5 | [US-M5-10](R1-MATCH-SOCIAL.md#L213) | TR-006 | پیشنهادی؛ تصویب دامنه باز |
| FR-210 / AC-210 | براکت منتخب در خانه — مدیر قالب | R2 | S1 | [US-S1-08](R2-EXTENSIONS.md#L147) | TR-007 | مشروط به تصمیم/شاهد |
| FR-211 / AC-211 | Authenticator — صاحب حساب | R1 | M1 | [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134) | TR-008 | مشروط به تصمیم/شاهد |
| FR-212 / AC-212 | کتابخانه رسانه — مدیر محتوا | R2 | S1 | [US-S1-09](R2-EXTENSIONS.md#L169) | TR-009 | مشروط به تصمیم/شاهد |
| FR-213 / AC-213 | بهبود اسلایدر — بازدیدکننده/مدیر قالب | R2 | S1 | [US-S1-08](R2-EXTENSIONS.md#L147) | TR-010 | مشروط به تصمیم/شاهد |
| FR-214 / AC-214 | API جامع — کلاینت مجاز | R2 | S5 | [US-S5-01](R2-EXTENSIONS.md#L645) | TR-011، TR-012 | مشروط به تصمیم/شاهد |
| FR-215 / AC-215 | ایونت غیررقابتی — برگزارکننده | R2 | S2 | [US-S2-05](R2-EXTENSIONS.md#L312) | TR-013 | مشروط به تصمیم/شاهد |
| FR-216 / AC-216 | ایونت ترکیبی — برگزارکننده | R2 | S2 | [US-S2-05](R2-EXTENSIONS.md#L312) | TR-014 | مشروط به تصمیم/شاهد |
| FR-217 / AC-217 | دونیت — کاربر/حامی | R2 | S3 | [US-S3-02](R2-EXTENSIONS.md#L435) | TR-015 | مشروط به تصمیم/شاهد |
| FR-218 / AC-218 | تاریخچه رتبه — سیستم/بازیکن | R1 | M5 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | TR-016 | مشروط به تصمیم/شاهد |
| FR-219 / AC-219 | ارسال پیامک دسته‌ای — برگزارکننده مجاز | R2 | S3 | [US-S3-03](R2-EXTENSIONS.md#L455) | TR-017 | مشروط به تصمیم/شاهد |
| FR-220 / AC-220 | رفت‌وبرگشت لیگ و گروه — برگزارکننده | R1 | M5 | [US-M5-02](R1-MATCH-SOCIAL.md#L29) | TR-018 | مشروط به تصمیم/شاهد |
| FR-221 / AC-221 | Free for all — برگزارکننده | R2 | S2 | [US-S2-06](R2-EXTENSIONS.md#L334) | TR-019 | مشروط به تصمیم/شاهد |
| FR-222 / AC-222 | جدول مشترک گروه‌ها — بازدیدکننده/بازیکن | R1 | M5 | [US-M5-03](R1-MATCH-SOCIAL.md#L52) | TR-020 | مشروط به تصمیم/شاهد |
| FR-223 / AC-223 | مخاطبان چت — کاربر | R2 | S1 | [US-S1-02](R2-EXTENSIONS.md#L26) | TR-021 | مشروط به تصمیم/شاهد |
| FR-224 / AC-224 | بنر تبلیغاتی — مدیر مجاز | R2 | S3 | [US-S3-04](R2-EXTENSIONS.md#L475) | TR-022 | مشروط به تصمیم/شاهد |
| FR-225 / AC-225 | اسپانسر رقابت — برگزارکننده | R2 | S3 | [US-S3-05](R2-EXTENSIONS.md#L495) | TR-023 | مشروط به تصمیم/شاهد |
| FR-226 / AC-226 | اعتبارسنجی هویت و بانک — کاربر/بازبین | R2 | S3 | [US-S3-06](R2-EXTENSIONS.md#L517) | TR-024 | مشروط به تصمیم/شاهد |
| FR-227 / AC-227 | پرداخت با حساب تأییدشده — کاربر | R2 | S3 | [US-S3-06](R2-EXTENSIONS.md#L517) | TR-025 | مشروط؛ مسدود امکان‌پذیری |
| FR-228 / AC-228 | عملیات گروهی مدیریت — مدیر مجاز | R2 | S1 | [US-S1-10](R2-EXTENSIONS.md#L189) | TR-026 | مشروط به تصمیم/شاهد |
| FR-229 / AC-229 | فرمت لیگ قهرمانان — برگزارکننده | R2 | S2 | [US-S2-07](R2-EXTENSIONS.md#L354) | TR-027 | مشروط به تصمیم/شاهد |
| FR-230 / AC-230 | نشست دستگاه‌ها — صاحب حساب | R2 | S1 | [US-S1-11](R2-EXTENSIONS.md#L209) | TR-028 | مشروط به تصمیم/شاهد |
| FR-231 / AC-231 | Head to Head — بازیگر تعیین‌نشده | HOLD | X0 | [US-X0-01](R2-EXTENSIONS.md#L665) | TR-029 | مسدود تعریف |
| FR-232 / AC-232 | صفحه تاریخچه مسابقات — بازیکن | R2 | S2 | [US-S2-08](R2-EXTENSIONS.md#L374) | TR-030 | مشروط به تصمیم/شاهد |
| FR-233 / AC-233 | گروه اجتماعی — کاربر/مدیر گروه | R2 | S4 | [US-S4-01](R2-EXTENSIONS.md#L539) | TR-031 | مشروط به تصمیم/شاهد |
| FR-234 / AC-234 | پیشنهاد اسپانسر — برگزارکننده/اسپانسر | R2 | S3 | [US-S3-05](R2-EXTENSIONS.md#L495) | TR-032 | مشروط به تصمیم/شاهد |
| FR-235 / AC-235 | سوابق رودررو — بازیکن | R2 | S2 | [US-S2-08](R2-EXTENSIONS.md#L374) | TR-033 | مشروط به تصمیم/شاهد |
| FR-236 / AC-236 | اعلان زنده — کاربر | R1 | M6 | [US-M6-06](R1-MATCH-SOCIAL.md#L370) | TR-034 | مشروط به تصمیم/شاهد |
| FR-237 / AC-237 | حذفی رفت‌وبرگشت — برگزارکننده | R2 | S2 | [US-S2-09](R2-EXTENSIONS.md#L395) | TR-035 | مشروط به تصمیم/شاهد |
| FR-238 / AC-238 | آلبوم پست — کاربر | R2 | S4 | [US-S4-02](R2-EXTENSIONS.md#L559) | TR-036، TR-040 | مشروط به تصمیم/شاهد |
| FR-239 / AC-239 | نظرسنجی — کاربر | R2 | S4 | [US-S4-02](R2-EXTENSIONS.md#L559) | TR-036، TR-040 | مشروط به تصمیم/شاهد |
| FR-240 / AC-240 | رشتو — کاربر | R2 | S4 | [US-S4-02](R2-EXTENSIONS.md#L559) | TR-036، TR-040 | مشروط به تصمیم/شاهد |
| FR-241 / AC-241 | ویرایش پست — مالک/مدیر مجاز | R2 | S4 | [US-S4-03](R2-EXTENSIONS.md#L582) | TR-037 | مشروط به تصمیم/شاهد |
| FR-242 / AC-242 | پست در جست‌وجو و هشتگ — کاربر واردشده | R2 | S4 | [US-S4-03](R2-EXTENSIONS.md#L582) | TR-038 | مشروط به تصمیم/شاهد |
| FR-243 / AC-243 | تأیید خودکار نتیجه — سیستم | R1 | M5 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | TR-039 | مشروط به تصمیم/شاهد |
| FR-244 / AC-244 | وظیفه ثبت نتیجه مدیر — سیستم/مدیر مجاز | R1 | M5 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | TR-039 | مشروط به تصمیم/شاهد |
| FR-245 / AC-245 | تأیید خودکار زمان — سیستم | R1 | M5 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | TR-039 | مشروط به تصمیم/شاهد |
| FR-246 / AC-246 | وظیفه ثبت زمان مدیر — سیستم/مدیر مجاز | R1 | M5 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | TR-039 | مشروط به تصمیم/شاهد |
| FR-247 / AC-247 | واکنش متنوع — کاربر | R2 | S4 | [US-S4-03](R2-EXTENSIONS.md#L582) | TR-041 | مشروط به تصمیم/شاهد |
| FR-248 / AC-248 | استوری — کاربر | R2 | S4 | [US-S4-04](R2-EXTENSIONS.md#L605) | TR-042 | مشروط به تصمیم/شاهد |
| FR-249 / AC-249 | تیزر هیرو — مدیر قالب/بازدیدکننده | R2 | S1 | [US-S1-08](R2-EXTENSIONS.md#L147) | TR-043 | مشروط به تصمیم/شاهد |
| FR-250 / AC-250 | اعلان Push مرورگر — کاربر | R2 | S4 | [US-S4-05](R2-EXTENSIONS.md#L625) | TR-044 | مشروط به تصمیم/شاهد |
| FR-251 / AC-251 | نتیجه محرومیت — سیستم/مدیر مجاز | R1 | M5 | [US-M5-11](R1-MATCH-SOCIAL.md#L233) | TR-045 | مشروط به تصمیم/شاهد |
| FR-252 / AC-252 | قفل امکانات Pro — کاربر/برگزارکننده | R1 | M3 | [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | TR-046 | مشروط به تصمیم/شاهد |
| FR-253 / AC-253 | «سیستم استزیم» — نامشخص | HOLD | X0 | [US-X0-02](R2-EXTENSIONS.md#L684) | TR-047 | مسدود تعریف |

## ۳. ردیابی 47 کارت ترلو

| TR و عنوان | FR | داستان مالک | انتشار | وضعیت |
|---|---|---|---|---|
| [TR-001](https://trello.com/c/MUPImWCf) پاپ‌آپ اطلاعات واردشده ثبت‌نام | FR-201 | [US-S1-07](R2-EXTENSIONS.md#L127) | R2 | بدون تغییر وضعیت منبع |
| [TR-002](https://trello.com/c/6MvgvES0) دوحذفی مستقل و پس از گروهی | FR-202 | [US-S2-01](R2-EXTENSIONS.md#L229) | R2 | بدون تغییر وضعیت منبع |
| [TR-003](https://trello.com/c/gInqTwgg) ورودی پویا | FR-203 | [US-S3-01](R2-EXTENSIONS.md#L415) | R2 | بدون تغییر وضعیت منبع |
| [TR-004](https://trello.com/c/yC3ZJKu2) تیم و رقابت تیمی | FR-204، FR-205، FR-206، FR-207 | [US-S2-02](R2-EXTENSIONS.md#L249)، [US-S2-03](R2-EXTENSIONS.md#L271) | R2 | بدون تغییر وضعیت منبع |
| [TR-005](https://trello.com/c/cshTla55) حکم قهرمانی خودکار | FR-208 | [US-S2-04](R2-EXTENSIONS.md#L292) | R2 | بدون تغییر وضعیت منبع |
| [TR-006](https://trello.com/c/a8csrkNi) وب‌سوکت براکت و نتیجه زنده | FR-209 | [US-M5-10](R1-MATCH-SOCIAL.md#L213) | R1 | بدون تغییر وضعیت منبع |
| [TR-007](https://trello.com/c/DJmQ0KKa) نمایش براکت منتخب در خانه | FR-210 | [US-S1-08](R2-EXTENSIONS.md#L147) | R2 | بدون تغییر وضعیت منبع |
| [TR-008](https://trello.com/c/4T5idLtC) ورود دومرحله‌ای authenticator | FR-211 | [US-M1-02](R1-FOUNDATION-COMMERCE.md#L134) | R1 | بدون تغییر وضعیت منبع |
| [TR-009](https://trello.com/c/qF05mv6I) رسانه شبیه وردپرس | FR-212 | [US-S1-09](R2-EXTENSIONS.md#L169) | R2 | بدون تغییر وضعیت منبع |
| [TR-010](https://trello.com/c/9qFFcQdB) اسلایدر مرتب‌تر و خلوت‌تر | FR-213 | [US-S1-08](R2-EXTENSIONS.md#L147) | R2 | بدون تغییر وضعیت منبع |
| [TR-011](https://trello.com/c/HyNpYM1S) API تمام امکانات سایت | FR-214 | [US-S5-01](R2-EXTENSIONS.md#L645) | R2 | بدون تغییر وضعیت منبع |
| [TR-012](https://trello.com/c/9nRoYks3) API تمام امکانات سایت | FR-214 | [US-S5-01](R2-EXTENSIONS.md#L645) | R2 | بدون تغییر وضعیت منبع |
| [TR-013](https://trello.com/c/th0PfOy5) ایونت غیررقابتی | FR-215 | [US-S2-05](R2-EXTENSIONS.md#L312) | R2 | بدون تغییر وضعیت منبع |
| [TR-014](https://trello.com/c/QtAvd6zt) ایونت ترکیبی چند مسابقه | FR-216 | [US-S2-05](R2-EXTENSIONS.md#L312) | R2 | بدون تغییر وضعیت منبع |
| [TR-015](https://trello.com/c/eUTw7Hfl) دونیت از لینک سایت/استریم | FR-217 | [US-S3-02](R2-EXTENSIONS.md#L435) | R2 | بدون تغییر وضعیت منبع |
| [TR-016](https://trello.com/c/Y0hLTzcA) اصلاح جدول رتبه و ثبت تغییرات | FR-218 | [US-M5-07](R1-MATCH-SOCIAL.md#L145) | R1 | بدون تغییر وضعیت منبع |
| [TR-017](https://trello.com/c/vQj7UbC5) لیست پیامک برگزارکننده از Excel/text/CSV | FR-219 | [US-S3-03](R2-EXTENSIONS.md#L455) | R2 | بدون تغییر وضعیت منبع |
| [TR-018](https://trello.com/c/Fnlbe4vN) لیگ و گروهی رفت‌وبرگشت | FR-220 | [US-M5-02](R1-MATCH-SOCIAL.md#L29) | R1 | بدون تغییر وضعیت منبع |
| [TR-019](https://trello.com/c/mJUIxTwk) Free for all | FR-221 | [US-S2-06](R2-EXTENSIONS.md#L334) | R2 | بدون تغییر وضعیت منبع |
| [TR-020](https://trello.com/c/Nc8hYILg) جدول یکپارچه رتبه مسابقات گروهی | FR-222 | [US-M5-03](R1-MATCH-SOCIAL.md#L52) | R1 | بدون تغییر وضعیت منبع |
| [TR-021](https://trello.com/c/BC4LWDYq) بارگذاری مخاطبان چت | FR-223 | [US-S1-02](R2-EXTENSIONS.md#L26) | R2 | بدون تغییر وضعیت منبع |
| [TR-022](https://trello.com/c/enIggpDc) بنر تبلیغاتی سایت | FR-224 | [US-S3-04](R2-EXTENSIONS.md#L475) | R2 | بدون تغییر وضعیت منبع |
| [TR-023](https://trello.com/c/I2JhNhal) اسپانسر و لوگو در مسابقه | FR-225 | [US-S3-05](R2-EXTENSIONS.md#L495) | R2 | بدون تغییر وضعیت منبع |
| [TR-024](https://trello.com/c/phl9zih2) اعتبارسنجی هویت و حساب/کارت | FR-226 | [US-S3-06](R2-EXTENSIONS.md#L517) | R2 | بدون تغییر وضعیت منبع |
| [TR-025](https://trello.com/c/huZgytBx) پرداخت فقط با حساب معرفی و تأییدشده | FR-227 | [US-S3-06](R2-EXTENSIONS.md#L517) | R2 | بدون تغییر وضعیت منبع |
| [TR-026](https://trello.com/c/6wWJaBAH) عملیات گروهی حذف/تأیید مدیریت | FR-228 | [US-S1-10](R2-EXTENSIONS.md#L189) | R2 | بدون تغییر وضعیت منبع |
| [TR-027](https://trello.com/c/4N5QXzqe) فرمت لیگ قهرمانان | FR-229 | [US-S2-07](R2-EXTENSIONS.md#L354) | R2 | بدون تغییر وضعیت منبع |
| [TR-028](https://trello.com/c/PHdxu548) مدیریت نشست فعال دستگاه‌ها | FR-230 | [US-S1-11](R2-EXTENSIONS.md#L209) | R2 | بدون تغییر وضعیت منبع |
| [TR-029](https://trello.com/c/IqpKQhFm) Head to Head | FR-231 | [US-X0-01](R2-EXTENSIONS.md#L665) | HOLD | بدون تغییر وضعیت منبع |
| [TR-030](https://trello.com/c/C4GnbHpa) صفحه تاریخچه مسابقات و تغییر رتبه/امتیاز کاربر | FR-232 | [US-S2-08](R2-EXTENSIONS.md#L374) | R2 | بدون تغییر وضعیت منبع |
| [TR-031](https://trello.com/c/XrLFihZn) گروه اجتماعی شبیه فیسبوک | FR-233 | [US-S4-01](R2-EXTENSIONS.md#L539) | R2 | بدون تغییر وضعیت منبع |
| [TR-032](https://trello.com/c/y65qxUPW) دعوت/پیشنهاد اسپانسر تأمین جایزه و تبلیغات | FR-234 | [US-S3-05](R2-EXTENSIONS.md#L495) | R2 | بدون تغییر وضعیت منبع |
| [TR-033](https://trello.com/c/JOxpXfCA) سوابق بازی دو نفر و تاریخچه شخصی | FR-235 | [US-S2-08](R2-EXTENSIONS.md#L374) | R2 | بدون تغییر وضعیت منبع |
| [TR-034](https://trello.com/c/t5v0TThZ) اعلان زنده، پیش‌نمایش، صدا | FR-236 | [US-M6-06](R1-MATCH-SOCIAL.md#L370) | R1 | بدون تغییر وضعیت منبع |
| [TR-035](https://trello.com/c/BZWzHSC1) حذفی رفت‌وبرگشت و گل خانه حریف/مجموع | FR-237 | [US-S2-09](R2-EXTENSIONS.md#L395) | R2 | بدون تغییر وضعیت منبع |
| [TR-036](https://trello.com/c/RuvzpbDs) نظرسنجی، آلبوم و thread | FR-238، FR-239، FR-240 | [US-S4-02](R2-EXTENSIONS.md#L559) | R2 | بدون تغییر وضعیت منبع |
| [TR-037](https://trello.com/c/5GtFIpSM) ویرایش پست اجتماعی | FR-241 | [US-S4-03](R2-EXTENSIONS.md#L582) | R2 | بدون تغییر وضعیت منبع |
| [TR-038](https://trello.com/c/HdovN9Jx) پست کاربر در تب هشتگ/جست‌وجو برای واردشده‌ها | FR-242 | [US-S4-03](R2-EXTENSIONS.md#L582) | R2 | بدون تغییر وضعیت منبع |
| [TR-039](https://trello.com/c/1nNupngL) آپشن تعیین زمان و نتیجه | FR-243، FR-244، FR-245، FR-246 | [US-M5-06](R1-MATCH-SOCIAL.md#L120) | R1 | بدون تغییر وضعیت منبع |
| [TR-040](https://trello.com/c/9tDSq0f9) آلبوم، نظرسنجی، رشتو | FR-238، FR-239، FR-240 | [US-S4-02](R2-EXTENSIONS.md#L559) | R2 | بدون تغییر وضعیت منبع |
| [TR-041](https://trello.com/c/ZW7MFmuc) واکنش متنوع افزون بر لایک/دیسلایک | FR-247 | [US-S4-03](R2-EXTENSIONS.md#L582) | R2 | بدون تغییر وضعیت منبع |
| [TR-042](https://trello.com/c/wnij1vPx) استوری | FR-248 | [US-S4-04](R2-EXTENSIONS.md#L605) | R2 | بدون تغییر وضعیت منبع |
| [TR-043](https://trello.com/c/iksGcUiB) تیزر در هیرو و اسلایدر اصلی | FR-249 | [US-S1-08](R2-EXTENSIONS.md#L147) | R2 | بدون تغییر وضعیت منبع |
| [TR-044](https://trello.com/c/cRcJ7Cu7) push چت و اعلان در مرورگر | FR-250 | [US-S4-05](R2-EXTENSIONS.md#L625) | R2 | بدون تغییر وضعیت منبع |
| [TR-045](https://trello.com/c/V9Px1yJt) نتیجه 3-0 بازی‌های آینده محروم‌شده | FR-251 | [US-M5-11](R1-MATCH-SOCIAL.md#L233) | R1 | بدون تغییر وضعیت منبع |
| [TR-046](https://trello.com/c/zydO7FBN) قفل امکانات Pro و لینک خرید | FR-252 | [US-M3-07](R1-FOUNDATION-COMMERCE.md#L489) | R1 | بدون تغییر وضعیت منبع |
| [TR-047](https://trello.com/c/JZvSEQD7) «سیستم استزیم» | FR-253 | [US-X0-02](R2-EXTENSIONS.md#L684) | HOLD | بدون تغییر وضعیت منبع |

## ۴. ردیابی 25 سفر UC

بازه‌های FR از SRS §8 استخراج شده‌اند؛ این‌ها همه داستان‌های دارای رابطه با سفرند، نه سناریوی تست دقیق یا الزام اجرای تمام قابلیت R2 برای R1. معیار برش سفر در ROADMAP §6؛ پذیرش یکپارچه توسط TX-009/R1 و TX-020/R2؛ در BACKLOG/WBS هیچ effort جدید از تعداد UC استنتاج نشود.

| UC | سفر | داستان‌های مرتبط R1 | داستان‌های مرتبط R2 | آزمون سراسری |
|---|---|---|---|---|
| UC-001 | ایجاد/انتشار رقابت | US-M4-01، US-M4-02، US-M4-03، US-M3-02، US-M3-05، US-M3-06، US-M3-07، US-M3-08 | US-S1-03 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-002 | بازبینی تغییرات | US-M4-01، US-M4-02، US-M4-03، US-M4-05، US-M7-01، US-M1-05، US-M1-06 | US-S1-03 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-003 | ثبت‌نام رقابت | US-M4-04، US-M4-05، US-M3-02، US-M3-05، US-M3-06، US-M3-07، US-M3-08 | US-S1-04 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-004 | دعوت بازیکن | US-M4-04، US-M4-05، US-M6-06 | US-S1-04، US-S1-05 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-005 | قرعه | US-M5-01، US-M5-02، US-M5-03، US-M4-04، US-M4-05 | US-S1-04 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-006 | زمان بازی | US-M5-04، US-M5-05، US-M5-06، US-M4-05، US-M6-06 | US-S1-05 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-007 | نتیجه بازی | US-M5-04، US-M5-05، US-M5-06، US-M5-09، US-M5-07، US-M5-08 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-008 | صعود گروه | US-M5-01، US-M5-02، US-M5-03، US-M5-07، US-M5-08 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-009 | مرحله حذفی و پایان | US-M5-01، US-M5-02، US-M5-03، US-M5-07، US-M5-08، US-M3-02، US-M3-05، US-M3-06 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-010 | پایان لیگ | US-M5-01، US-M5-02، US-M5-03، US-M5-07، US-M5-08، US-M3-02، US-M3-05، US-M3-06 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-011 | انصراف | US-M4-04، US-M4-05، US-M5-04، US-M5-05، US-M5-06، US-M3-02، US-M3-05، US-M3-06 | US-S1-04 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-012 | لغو رقابت | US-M4-01، US-M4-02، US-M4-03، US-M3-02، US-M3-05، US-M3-06، US-M6-06 | US-S1-03، US-S1-05 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-013 | شکایت نتیجه | US-M5-09، US-M6-04، US-M5-04، US-M5-05، US-M5-06 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-014 | پست دیوار | US-M6-02، US-M6-05، US-M1-05، US-M1-04، US-M6-06 | US-S1-05 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-015 | روابط و تعامل | US-M6-01، US-M6-02، US-M1-01، US-M1-03، US-M1-04، US-M1-05 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-016 | پشتیبانی و گزارش | US-M6-04، US-M6-05، US-M1-05، US-M1-04 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-017 | وظایف خودکار | US-M5-04، US-M5-05، US-M5-06، US-M6-06، US-M7-03، US-M0-02، US-M0-03، US-M0-04، US-M0-05 | US-S1-05 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-018 | پرداخت و نهایی‌سازی | US-M3-02، US-M3-05، US-M3-06، US-M3-01، US-M3-03، US-M3-04 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-019 | وجوه رقابت | US-M3-02، US-M3-05، US-M3-06، US-M5-07، US-M5-08، US-M3-01، US-M3-03، US-M3-04 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-020 | برداشت و هدیه | US-M3-01، US-M3-03، US-M3-04 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-021 | Pro و تخفیف | US-M3-07، US-M3-08، US-M3-02، US-M3-05، US-M3-06 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-022 | گزارش مالی | US-M3-02، US-M3-05، US-M3-06، US-M7-02، US-M0-01، US-M2-05 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-023 | ثبت‌نام و ورود حساب | US-M1-01، US-M1-02، US-M1-03، US-M1-04، US-M1-05 | US-S1-01 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-024 | گفتگوی خصوصی | US-M6-03، US-M7-03، US-M0-02، US-M0-03، US-M0-04، US-M0-05 | US-S1-02 | TX-009 / TX-020؛ برش مصوب ROADMAP |
| UC-025 | بازبینی هویت و نقش | US-M1-01، US-M1-03، US-M1-04، US-M1-05، US-M6-05، US-M7-01، US-M4-02، US-M1-06 | — | TX-009 / TX-020؛ برش مصوب ROADMAP |

## ۵. کنترل

84 شناسه US، 188 FR/AC، 47 TR، 25 UC؛ 282 شناسه TK در شناسنامه‌ها؛ 0 وابستگی توسعه تعریف‌شده در TRACEABILITY که بدون پیوند story در R1/R2 باقی مانده باشد (HOLD صرفاً اکتشافی). TX/MG/DS و NFR/CI در پیوست مستقل. پوشش ساختاری، نه تایید عملکرد یا برآورد.
