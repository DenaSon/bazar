# جریان‌های مالی و منطق حسابداری آتوریت — وضع موجود (AS-IS)

شناسه: AT-RW-FIN-001 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](ANALYSIS-GUIDE.md)  
مدل داده: [DATA-MODEL.md](DATA-MODEL.md) | [TABLE-DICTIONARY.md](data/TABLE-DICTIONARY.md)  
گردش‌های مرتبط: [WORKFLOWS.md](WORKFLOWS.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای جریان‌های مالی اصلی؛ تطبیق مانده‌ها و تراکنش‌های production انجام نشده است.

## ۱. دامنه و روش

این سند ساختار مالی و جریان پول در مخزن مرجع را توصیف می‌کند: کیف پول، سفارش، پرداخت درگاه، پرداخت با کیف پول، پرداخت ترکیبی، دارایی مسدود، تسویه، انتقال هدیه، اشتراک VIP، تخفیف، کمیسیون و درآمد سایت.

- تمام مبالغ و عملیات‌ها از روی کد و migrationها بررسی شده‌اند؛ هیچ تراکنش یا تغییر مانده واقعی اجرا نشده است.
- «سفارش»، «تراکنش کیف پول»، «دارایی مسدود» و «درآمد سایت» چهار مفهوم مستقل هستند.
- مقدارهای عددی در کد به‌طور معمول با تومان نمایش داده می‌شوند؛ واحد/دقت همه ستون‌ها در migration یکسان نیست و این تفاوت جداگانه ثبت شده است.
- وضعیت‌های محاسبه‌شده توسط accessor ممکن است هنگام خواندن رکورد، در پایگاه داده ذخیره شوند.
- تأیید پرداخت از سرویس درگاه، تطبیق مبلغ واقعی با مبلغ سفارش، عملیات بانکی دستی و وضعیت حسابداری production هنوز بررسی عملیاتی نشده‌اند.

## ۲. مدل مالی و منابع حقیقت

### ۲.۱. موجودیت‌ها

| موجودیت | محل داده | نقش |
|---|---|---|
| موجودی اصلی کاربر | users.wallet | مانده قابل‌استفاده کیف پول؛ مقدار مستقیماً روی User به‌روزرسانی می‌شود |
| موجودی هدیه | Meta با key=giftWallet | مانده جداگانه هدیه؛ جدول حساب مستقل ندارد |
| سفارش | orders | ثبت خرید، پرداخت، مبلغ اصلی، مبلغ پرداختی، درگاه و وضعیت |
| تراکنش کیف پول | wallet_transactions | ثبت افزایش/کاهش موجودی با نوع CREDIT/DEBIT و رابطه morph |
| دارایی مسدود | frozen_assets | ثبت مبالغ نگهداری‌شده برای جایزه، ورودی، لغو، برداشت و کد تخفیف |
| درآمد سایت | site_earn_log | ثبت درآمدهای کارمزد پرداخت، کمیسیون رقابت، VIP و لغو |
| مالی عمومی | financials | جدول morphable که توسط OrderObserver، WalletTransactionObserver و FrozenAssetsObserver پر می‌شود؛ در queryهای گزارش مالی بررسی‌شده مصرف مستقیم آن دیده نشد |
| تخفیف عمومی | discount | کد تخفیف مدیریتی |
| کد تخفیف رقابت | competition_discount_codes | کد اختصاصی رقابت با مبلغ و وضعیت مصرف |
| طرح VIP | plans | مبلغ و تعداد روز اشتراک |
| تنظیمات مالی | options | درصد درگاه، کمیسیون رقابت، کمیسیون لغو، cashback و سقف‌های VIP |

### ۲.۲. تفاوت مبلغ‌ها

| فیلد | مفهوم در مسیر بررسی‌شده |
|---|---|
| Order.real_amount | مبلغ مبنای خرید پیش از تخفیف؛ برای تشخیص Plan و تمدید VIP نیز استفاده می‌شود |
| Order.payed | مبلغ ثبت‌شده برای پرداخت جاری؛ در پرداخت درگاه شامل کارمزد درگاه است، در پرداخت ترکیبی عمدتاً بخش درگاه را نشان می‌دهد و در پرداخت Wallet مبلغ کل سفارش را نگه می‌دارد |
| Order.wallet_used | مبلغ کیف پول در پرداخت ترکیبی؛ در کد استفاده می‌شود، اما migration متناظر در مخزن مشاهده نشد |
| Order.wallet_share | ستون افزوده‌شده در migration برای سهم کیف پول در پرداخت ترکیبی؛ مسیرهای اصلی بررسی‌شده به‌جای آن wallet_used می‌نویسند |
| Order.gift_withdraw | سهم کیف پول هدیه استفاده‌شده |
| WalletTransaction.amount | مبلغ ثبت‌شده برای یک افزایش یا کاهش موجودی |
| FrozenAssets.amount | مبلغ نگهداری‌شده برای یک هدف مشخص |
| SiteEarn.amount | درآمد ثبت‌شده برای سایت |

Order.real_amount و Order.payed یک مفهوم نیستند. در پرداخت ترکیبی، برای بازسازی کل مبلغ خرید باید مبلغ درگاه، wallet_used و gift_withdraw با هم بررسی شوند؛ اتکا به payed به‌تنهایی کافی نیست.

### ۲.۳. نوع و وضعیت

| موجودیت | مقدار | معنی |
|---|---:|---|
| Order status | 0 | ناموفق |
| Order status | 1 | در انتظار پرداخت |
| Order status | 2 | تأییدشده |
| Order status | 3 | بازپرداخت‌شده |
| WalletTransaction type | 0 | CREDIT؛ افزایش |
| WalletTransaction type | 1 | DEBIT؛ کاهش |
| FrozenAssets status | 0 | ردشده |
| FrozenAssets status | 1 | در انتظار/مسدود |
| FrozenAssets status | 2 | تأییدشده |
| FrozenAssets status | 3 | بازگشت/لغوشده |
| CompetitionDiscountCode status | 0 | مصرف‌نشده |
| CompetitionDiscountCode status | 1 | مصرف‌شده |
| CompetitionDiscountCode status | 2 | رزروشده |

منابع: app/Enums/PaymentStatuses.php، app/Enums/FrozenAssetStatus.php، app/Enums/FrozenAssetTypes.php، app/Models/WalletTransaction.php، app/Models/Enums/CompetitionDiscountCodeStatus.php

## ۳. گردش سفارش تا پرداخت

### FIN-WF-001 — ایجاد سفارش

1. درخواست از app/Http/Controllers/api/WalletController::pay وارد OrderService::processOrder می‌شود.
2. OrderValidator نوع محصول، مبلغ، شناسه و داده‌های سفارش را اعتبارسنجی می‌کند.
3. اگر tariffId ارسال شده باشد، مبلغ از Plan خوانده می‌شود؛ در غیر این صورت amount درخواست استفاده می‌شود.
4. OrderService بر اساس orderable_type نوع عملیات را تعیین می‌کند:
   - بدون محصول یا wallet: افزایش کیف پول
   - Competitions: خرید سهمیه رقابت
   - User: خرید/فعال‌سازی VIP
5. DiscountService::applyDiscount پیش از اجرای روش پرداخت فراخوانی می‌شود.
6. OrderHandlerFactory یکی از handlerهای افزایش کیف پول، خرید رقابت یا فعال‌سازی Pro را می‌سازد؛ هر سه handler در نهایت PaymentService را فراخوانی می‌کنند.
7. PaymentService روش پرداخت را بر اساس درخواست wallet و موجودی کاربر انتخاب می‌کند.
8. سفارش در PaymentStrategy مربوطه ایجاد می‌شود؛ در روش درگاه، سفارش pending است و پس از callback تأیید می‌شود.

منابع: app/Http/Controllers/api/WalletController.php، app/Services/Order/OrderService.php، app/Services/Order/OrderValidator.php، app/Services/Order/OrderHandlerFactory.php، app/Services/Payment/PaymentService.php

### FIN-WF-002 — پرداخت درگاه

1. GatewayPayment مبلغ لازم را می‌گیرد و کارمزد درگاه را با feePercentage محاسبه می‌کند.
2. سفارش با driver درگاه، status=1، payment_id، payed و real_amount ایجاد می‌شود.
3. اگر مبلغ قابل پرداخت صفر یا کمتر باشد، مسیر Do_action_after_payed مستقیم اجرا می‌شود؛ در غیر این صورت فرم/درخواست درگاه باز می‌گردد.
4. callback با payment_id سفارش را پیدا می‌کند و وضعیت pending را بررسی می‌کند.
5. Payment::via(driver) عملیات verify را با مبلغ و transaction_id انجام می‌دهد.
6. پس از dispatch عملیات خرید، سفارش تأیید، درآمد کارمزد پرداخت ثبت و کد تخفیف رقابت مصرف‌شده می‌شود.
7. در شکست callback، سفارش ناموفق و در پرداخت ترکیبی سهم wallet_used بازپرداخت می‌شود.

منابع: app/Services/Payment/GatewayPayment.php، app/Http/Controllers/Frontend/CallbackController.php، app/Services/Order/OrderService.php

### FIN-WF-003 — پرداخت با کیف پول

1. اگر کاربر wallet=true انتخاب کند و موجودی کافی باشد، WalletPayment انتخاب می‌شود.
2. ابتدا سهم قابل‌استفاده giftWallet محاسبه می‌شود؛ سپس باقی مبلغ از wallet اصلی کسر می‌شود.
3. برای رقابت، سقف تعداد سفارش‌هایی که از giftWallet استفاده می‌کنند با 30 درصد ظرفیت رقابت مقایسه می‌شود.
4. purchaseAction محصول اجرا می‌شود.
5. سفارش با driver=wallet و status=2 ایجاد می‌شود.
6. سهم gift از Meta کیف پول هدیه کم می‌شود؛ سهم wallet اصلی از users.wallet کم و WalletTransaction از نوع DEBIT ایجاد می‌شود.
7. برای سهم giftWallet در مسیر بررسی‌شده WalletTransaction مستقل ایجاد نمی‌شود؛ مبلغ gift_withdraw روی Order ثبت می‌شود.

منابع: app/Services/Payment/WalletPayment.php، app/Models/User.php، app/Models/Order.php، app/Models/WalletTransaction.php

### FIN-WF-004 — پرداخت ترکیبی

1. اگر wallet=true و موجودی اصلی مثبت ولی کمتر از مبلغ درخواست باشد، CombinedPayment انتخاب می‌شود.
2. سهم هدیه قابل‌استفاده محاسبه می‌شود؛ سپس سهم کیف پول اصلی و باقیمانده درگاه تعیین می‌شوند.
3. کارمزد درگاه فقط روی باقیمانده درگاه محاسبه می‌شود.
4. Order با driver درگاه، payed شامل باقیمانده و کارمزد، wallet_used و gift_withdraw ایجاد می‌شود.
5. سهم کیف پول و هدیه پیش از تکمیل callback از موجودی‌ها کم می‌شوند.
6. اگر ساخت درخواست درگاه بلافاصله شکست بخورد، refundWallet اجرا می‌شود؛ در callback ناموفق نیز CallbackController::refundWalletUsed مسیر بازپرداخت را اجرا می‌کند.
7. در بازپرداخت callback، رکورد CREDIT مرتبط با Order برای جلوگیری از بازپرداخت تکراری بررسی می‌شود؛ gift_withdraw نیز برای جلوگیری از تکرار صفر می‌شود.

منابع: app/Services/Payment/CombinedPayment.php، app/Services/Payment/PaymentService.php، app/Http/Controllers/Frontend/CallbackController.php

### FIN-WF-005 — callback و نهایی‌سازی سفارش

1. CallbackController::Do_action_after_payed نوع پرداخت را از OrderService::handePayFor می‌گیرد.
2. dispatcherMethod عملیات افزایش کیف پول، فعال‌سازی VIP یا ثبت‌نام رقابت را اجرا می‌کند.
3. پس از بازگشت dispatcher، changeOrderStatusToConfirm سفارش را تأیید می‌کند.
4. سپس درآمد کارمزد تراکنش با IncomeService ثبت می‌شود.
5. کد تخفیف رقابت به وضعیت USED منتقل می‌شود.
6. برای شارژ کیف پول از فرم ایجاد رقابت، اطلاعات cache شده بعد از پرداخت برای ایجاد رقابت استفاده می‌شود؛ در نبود cache، مبلغ به کیف پول افزوده شده و پیام عدم ایجاد رقابت برگردانده می‌شود.

**مشاهده مهم:** خروجی dispatcher در Do_action_after_payed از نظر ok بررسی نمی‌شود. در خرید رقابت، اگر purchaseAction مقدار false برگرداند، runProcessPurchase صرفاً متن خطا برمی‌گرداند؛ callback همچنان سفارش را تأیید و درآمد را ثبت می‌کند. مسیر خطای واقعی که exception پرتاب کند رفتار متفاوت دارد.

**مشاهده مهم:** فراخوانی isCorrectAmountPaid در مسیر خرید رقابت کامنت شده است؛ بنابراین تطبیق مبلغ سفارش با قیمت فعلی محصول در این مسیر انجام‌شده تلقی نمی‌شود.

منابع: app/Http/Controllers/Frontend/CallbackController.php، app/Services/Order/OrderService.php

## ۴. کیف پول و محدودیت مصرف

### ۴.۱. کیف پول اصلی

- موجودی اصلی در users.wallet ذخیره می‌شود.
- تغییرات مستقیم با جمع/تفریق روی wallet انجام می‌شوند.
- WalletTransaction ردیف تاریخچه CREDIT/DEBIT را ثبت می‌کند؛ موجودی از جمع این جدول محاسبه نمی‌شود.
- داده data در WalletTransaction snapshot مقدار walletBalance را به شکل JSON نگه می‌دارد.
- amount در WalletTransaction در DB از نوع decimal(15,2) است، اما متد amount() مقدار را به integer تبدیل می‌کند.

### ۴.۲. کیف پول هدیه

- giftWallet در Meta با key=giftWallet ذخیره می‌شود.
- سقف مصرف هفت‌روزه در User::amountPayFromGiftWallet برابر 200,000 است.
- سقف مصرف هفت‌روزه کیف پول اصلی در User::amountPayFromWallet برابر 1,000,000 است.
- این سقف‌ها بر اساس سفارش‌های هفت روز اخیر و فیلدهای سفارش محاسبه می‌شوند؛ هفته، بازه متحرک 7 روزه است، نه هفته تقویمی.
- در مسیر CombinedPayment، سهم wallet در wallet_used ثبت می‌شود؛ اما amountPayFromWallet سهم ترکیبی را از wallet_share می‌خواند.
- amountPayFromGiftWallet سفارش‌های driver=wallet را می‌شمارد؛ سفارش CombinedPayment با driver درگاه از این query خارج می‌ماند.
- CombinedPayment سهم کیف پول را با موجودی خام محاسبه می‌کند و amountPayFromWallet را برای سقف هفتگی فراخوانی نمی‌کند.

نتیجه مشاهده‌شده: محاسبه سقف مصرف کیف پول/هدیه در پرداخت ترکیبی با مسیر پرداخت کامل از کیف پول یکسان نیست و ممکن است مصرف ترکیبی در شمارنده‌های هفتگی لحاظ نشود.

## ۵. جریان مالی رقابت

### FIN-WF-006 — کمیسیون ایجاد/ویرایش رقابت

1. رقابت پیش‌نویس در مسیر بررسی‌شده کمیسیون انتشار نمی‌پردازد.
2. برای رقابت منتشرشده، CompetitionDependencyGetters::calcSiteCommission مقدار ظرفیت × کمیسیون ثابت هر ظرفیت را محاسبه می‌کند.
3. مقدار commission از Options و بر اساس VIP یا regular بودن برگزارکننده انتخاب می‌شود.
4. siteCommissionProcess مقدار جدید را با آخرین SiteEarn نوع COMPETITION مقایسه می‌کند.
5. افزایش کمیسیون از wallet برگزارکننده کسر و WalletTransaction DEBIT ثبت می‌شود؛ کاهش کمیسیون به wallet برمی‌گردد و CREDIT ثبت می‌شود.
6. IncomeService::setIncomeFromCommissionOFCompetition آخرین رکورد درآمد کمیسیون همان رقابت را update می‌کند؛ اگر وجود نداشته باشد، رکورد جدید می‌سازد.

این کمیسیون بر اساس ظرفیت رقابت و نرخ تنظیم‌شده محاسبه می‌شود؛ با درصد درگاه یا درصد لغو رقابت یکی نیست.

منابع: app/Competition/Traits/CompetitionDependencyGetters.php، app/Competition/abstracts/BaseCompetitionStrategy.php، app/Services/Vip/CompetitionVIPFeatures.php، app/Models/Options.php، app/Services/IncomeService.php

### FIN-WF-007 — مسدودسازی ورودی رقابت

1. BuyTicketCommand پس از بازگشت از WalletController::pay، FrozenAssetsForEntrance را برای برگزارکننده و رقابت ایجاد می‌کند.
2. نوع asset برابر AS_ENTER و مبلغ برابر request.amount در همان لحظه است.
3. در این متد از wallet برگزارکننده کسر نمی‌شود؛ ردیف FrozenAssets مبلغ ورودی دریافت‌شده/مورد انتظار را به رقابت متصل می‌کند.
4. در پایان موفق رقابت، returnFrozenAssetsForEntrance تمام ردیف‌های AS_ENTER را جمع می‌کند، مبلغ را به wallet برگزارکننده می‌افزاید، WalletTransaction CREDIT می‌سازد و ردیف‌های freeze را حذف می‌کند.
5. ایجاد AS_ENTER بعد از pay() و پیش از callback نهایی در مسیر درگاه انجام می‌شود؛ در failure callback پاک‌سازی متناظر AS_ENTER در مسیر بررسی‌شده مشاهده نشد.
6. مسیر لغو رقابت بازپرداخت سفارش‌ها را انجام می‌دهد، اما پاک‌سازی AS_ENTER در CancelCompetitionCommand بررسی‌شده دیده نشد.

### FIN-WF-008 — مسدودسازی و پرداخت جایزه

1. AwardsManager مجموع جایزه‌ها را از داده Prizes محاسبه می‌کند.
2. در صورت وجود مبلغ، FrozenAssets با type=AS_AWARD برای برگزارکننده ایجاد و wallet او به همان مبلغ کاهش می‌یابد؛ WalletTransaction DEBIT ثبت می‌شود.
3. هنگام تغییر جوایز، freeze قبلی بازگردانده و freeze جدید ساخته می‌شود.
4. در پایان رقابت، Competition::SetAwards شرکت‌کنندگان بر اساس placement را می‌خواند، مبلغ هر جایزه را به wallet برنده اضافه و WalletTransaction CREDIT ثبت می‌کند.
5. در SetAwards بررسی‌شده، حذف/تغییر وضعیت FrozenAssets نوع AS_AWARD پس از توزیع جایزه دیده نشد.
6. اگر Prizes خالی باشد، SetAwards پیش از returnFrozenAssetsForCancellation مقدار false برمی‌گرداند؛ در نتیجه مسیر آزادسازی cancellation freeze که در انتهای SetAwards قرار دارد اجرا نمی‌شود.
7. AwardsManager::addAwardsToCompetition فقط در صورت وجود آیتم جایزه meta را updateOrCreate می‌کند؛ در ورودی خالی، حذف meta قبلی در همان متد مشاهده نشد.

منابع: app/Services/AwardsManager.php، app/Models/Competition/Competition.php

### FIN-WF-009 — ذخیره وثیقه لغو رقابت

1. برای رقابت منتشرشده، مبلغ اولیه وثیقه لغو با فرمول ظرفیت × entry_price × cancellationSiteCommission / 100 محاسبه می‌شود.
2. مبلغ از wallet برگزارکننده کسر، FrozenAssets با type=CANCELLATION_PRICE ساخته و WalletTransaction DEBIT ثبت می‌شود.
3. هنگام لغو رقابت غیرآنلاین، مبلغ جریمه بر اساس filledCapacity × entry_price × نرخ لغو محاسبه می‌شود.
4. اختلاف وثیقه اولیه و جریمه به wallet برگزارکننده برمی‌گردد و WalletTransaction CREDIT ثبت می‌شود؛ جریمه در SiteEarn نوع COMPETITION_CANCELLATION ثبت می‌شود.
5. در CancelCompetitionCommand، cancelWithPenaltyProcess فقط برای رقابت غیرآنلاین فراخوانی می‌شود؛ در مسیر آنلاین، بازگشت/پاک‌سازی CANCELLATION_PRICE در این شاخه مشاهده نشد.
6. در پایان عادی رقابت، returnFrozenAssetsForCancellation از انتهای SetAwards فراخوانی می‌شود؛ اما اگر جایزه‌ای وجود نداشته باشد، early return مانع اجرای آن است.

منابع: app/Competition/Traits/CancellationAssets.php، app/Competition/Commands/CancelCompetitionCommand.php، app/Models/Competition/Competition.php، app/Services/IncomeService.php

### FIN-WF-010 — لغو رقابت و بازپرداخت ثبت‌نام

1. CancelCompetitionCommand سفارش‌های رقابت را با payed>0 و status<3 می‌گیرد.
2. برای هر سفارش، مقدار payed به wallet کاربر اضافه و WalletTransaction CREDIT ایجاد می‌شود؛ status سفارش 3 می‌شود.
3. این مسیر برای پرداخت ترکیبی، wallet_used و gift_withdraw را جداگانه بازپرداخت نمی‌کند؛ برای پرداخت کامل از WalletPayment نیز مبلغ payed شامل gift است و کل آن به wallet اصلی برمی‌گردد.
4. سفارش status=0 نیز چون شرط status<3 دارد، در query قرار می‌گیرد.
5. FrozenAssets نوع AS_AWARD فقط از اولین رکورد پیدا‌شده بازگردانده می‌شود.
6. در این متد، AS_ENTER شرکت‌کنندگان حذف/تسویه نمی‌شود.
7. برای رقابت آنلاین، cancelWithPenaltyProcess اجرا نمی‌شود و مسیر refundCancellationFrozenAssets نیز در این command فراخوانی نمی‌شود.

منابع: app/Competition/Commands/CancelCompetitionCommand.php، app/Competition/Traits/CancellationAssets.php

## ۶. برداشت و تسویه

### FIN-WF-011 — درخواست برداشت جدید

1. PaymentsController::withdrawRequest هویت تأییدشده و کارت بانکی فعال کاربر را کنترل می‌کند.
2. حداقل مبلغ درخواست 100,000 و سقف روزانه بررسی‌شده 50,000,000 است.
3. OTP برای تأیید درخواست استفاده می‌شود.
4. FrozenAssets با type=withdraw_request و status=1 ایجاد می‌شود.
5. مبلغ از users.wallet کسر و WalletTransaction DEBIT ایجاد می‌شود.
6. اعلان برای کاربر/مدیریت ارسال می‌شود.
7. Admin CheckoutController::action رکورد FrozenAssets را با id و status=1 می‌گیرد؛ اگر status=0 شود مبلغ به wallet کاربر بازمی‌گردد و CREDIT ثبت می‌شود؛ اگر status=2 شود اطلاعات حساب در meta/result ثبت می‌شود.

در مسیر بررسی‌شده، ارسال واقعی وجه بانکی توسط API یا سرویس بانکی دیده نشد؛ status=2 و ثبت نتیجه در سیستم، به‌تنهایی اثبات انتقال وجه خارج از سیستم نیست.

### FIN-WF-012 — مسیر قدیمی تسویه

Dashboard/CheckoutController::checkoutRequest یک مسیر جدا دارد:
- مدل User از route دریافت می‌شود.
- اگر wallet مثبت و hasUserActiveCheckout=false باشد، کل wallet در FrozenAssets با type=as_wallet و status=1 ثبت می‌شود.
- در این متد کسر wallet یا WalletTransaction DEBIT دیده نشد.
- تطبیق user دریافتی با کاربر احراز‌شده در خود متد دیده نشد.
- type=as_wallet در FrozenAssetTypes تعریف نشده است؛ type() برای آن عنوان نامعتبر می‌دهد.
- Admin CheckoutController::action نیز صرفاً id و status=1 را بررسی می‌کند و type را محدود نمی‌کند.

این مسیر با withdraw_request جدید یکسان نیست و وضعیت فعال بودن هر دو در production نامشخص است.

### FIN-WF-013 — لغو درخواست برداشت

PaymentsController::cancelWithdraws در کد بررسی‌شده session/OTP را پاک می‌کند؛ حذف FrozenAssets، تغییر status، بازگشت wallet یا ثبت WalletTransaction در همان مسیر دیده نشد.

## ۷. انتقال کیف پول هدیه بین کاربران

### FIN-WF-014 — انتقال هدیه

1. کاربر مبدأ باید واجد شرایط احراز هویت و موجودی کیف پول اصلی کافی باشد.
2. حساب مقصد باید وجود داشته باشد؛ اگر meta با کلید identified موجود باشد و مقدار آن تأییدشده نباشد، انتقال رد می‌شود؛ نبودن meta به‌تنهایی باعث رد نیست.
3. حساب مقصد باید حداقل 48 ساعت عمر داشته باشد.
4. سقف‌های کد شامل 500,000 در روز، 2,000,000 در 7 روز، حداکثر 3 گیرنده در روز، 10 گیرنده در 7 روز و 14 گیرنده در 30 روز است؛ همچنین محدودیت انتقال تکراری به یک گیرنده وجود دارد.
5. OTP درخواست را تأیید می‌کند.
6. مبلغ از wallet مبدأ کسر، به giftWallet مقصد افزوده و WalletTransaction DEBIT برای مبدأ ثبت می‌شود.
7. WalletTransaction CREDIT برای giftWallet مقصد در مسیر بررسی‌شده ساخته نمی‌شود؛ اعتبار هدیه در Meta ذخیره می‌شود.

مشاهده کد: query builder مربوط به last7DaysTransactions پس از افزودن شرط receiver_id دوباره برای محاسبه تعداد گیرندگان و مجموع مبلغ استفاده می‌شود؛ شرط گیرنده قبلی روی query باقی می‌ماند و دامنه محاسبه سقف‌های هفت‌روزه را تغییر می‌دهد.

## ۸. VIP و تعرفه‌ها

### FIN-WF-015 — خرید و تمدید VIP

1. Plan شامل amount و days است.
2. خرید VIP از OrderService با orderable_type=User به ACTIVE_PRO_ACCOUNT نگاشت می‌شود.
3. CallbackController::doProAction طرح را با Plan::where('amount', order.real_amount) پیدا می‌کند.
4. اگر کاربر اشتراک فعال داشته باشد، مدت جدید به expired_at فعلی اضافه می‌شود؛ در غیر این صورت از زمان فعلی محاسبه می‌شود.
5. is_VIP=1 و Meta با key=isPro و expired_at ذخیره می‌شود.
6. User::isVIP هنگام بررسی، checkVipDeathLineTime را فراخوانی می‌کند؛ این متد is_VIP را بر اساس آخرین Meta isPro دوباره محاسبه و روی User ذخیره می‌کند.
7. VIPFeatures محدودیت ظرفیت، تعداد رقابت ماهانه، سقف جوایز، ورودی و امکان ارسال SMS را از Options می‌خواند.
8. کمیسیون رقابت برای VIP و کاربر عادی از گزینه‌های جدا خوانده می‌شود.

در پنل مدیریت دو کنترلر PlanController و TariffController به Plan متصل‌اند؛ در TariffController برخی قواعد unique به جدول tariffs اشاره می‌کنند، درحالی‌که مدل Plan از جدول plans استفاده می‌کند.

## ۹. تخفیف عمومی و کد اختصاصی رقابت

### FIN-WF-016 — تخفیف و کد رقابت

### تخفیف عمومی مدیریتی

- DiscountController تخفیف را در جدول discount ایجاد و می‌تواند ارتباط شهر، استان و رقابت را نیز مدیریت کند.
- DiscountService::findAdminDiscount کد را با name پیدا می‌کند، تاریخ، سن و نبود ارتباط competition را بررسی می‌کند.
- در مسیر خوانده‌شده، فیلتر cities/provinces در findAdminDiscount مشاهده نشد.
- DiscountService::applyDiscount مقدار تخفیف را از مبلغ کم و quantity را پیش از تکمیل پرداخت کاهش می‌دهد.
- در callback ناموفق، بازگرداندن quantity تخفیف عمومی در مسیر بررسی‌شده دیده نشد.
- getDiscountData برای کد عمومی مقدار code را از row.value می‌سازد، درحالی‌که کد جست‌وجوشده در name است.
- DiscountController::update نام/تاریخ/مقدار را update می‌کند؛ به‌روزرسانی pivotهای شهر/استان/رقابت و فیلدهای quantity/min_age/max_age در همان متد دیده نشد.
- migration ایجاد جدول discount فقط name، value، start_at و end_at را ایجاد می‌کند؛ ستون‌های quantity، min_age و max_age که مدل/کنترلر/سرویس استفاده می‌کنند در migrationهای بررسی‌شده پیدا نشدند.

### کد تخفیف اختصاصی رقابت

- CompetitionDiscountRequest فقط رقابت‌های منتشرشده و شروع‌نشده متعلق به کاربر را می‌پذیرد.
- ایجاد کد از DiscountCodeVIPService انجام می‌شود و برای VIP فعال است.
- مبلغ کد از wallet برگزارکننده کسر و FrozenAssets با type=discount ایجاد می‌شود.
- WalletTransaction DEBIT برای ایجاد کد در مسیر بررسی‌شده دیده نشد.
- حذف کد مصرف‌نشده، FrozenAssets را حذف، مبلغ را به wallet برمی‌گرداند و WalletTransaction CREDIT می‌سازد.
- وضعیت‌ها UN_USED=0، USED=1 و RESERVED=2 هستند.
- getValueOfDiscount وضعیت USED را رد می‌کند؛ بررسی تاریخ انقضا در مسیر خوانده‌شده مشاهده نشد.
- DiscountService::applyDiscount فراخوانی reservedCode را در مسیر بررسی‌شده انجام نمی‌دهد؛ خط مربوط به رزرو در کد کامنت شده است.
- CompetitionDiscountCode::getStatusAttribute وضعیت RESERVED را پس از بیش از یک دقیقه به UN_USED تبدیل و ذخیره می‌کند.
- callback موفق، کد رقابت را USED می‌کند.

## ۱۰. درآمد سایت و گزارش مالی مدیریت

### FIN-WF-017 — درآمد و گزارش

### درآمد سایت

| نوع | مقدار enum | مفهوم |
|---|---:|---|
| TAX_OF_PAYMENT | 0 | درآمد کارمزد درگاه/پرداخت |
| COMPETITION | 1 | کمیسیون ایجاد/مدیریت رقابت |
| SMS | 2 | هزینه پیامک |
| VIP | 3 | خرید VIP |
| COMPETITION_CANCELLATION | 4 | کمیسیون لغو رقابت |

- setIncomeFromTransaction در callback برای سفارش‌ها رکورد TAX_OF_PAYMENT می‌سازد.
- setIncomeFromVIPPromotion برای خرید VIP مبلغ real_amount را با نوع VIP ثبت می‌کند.
- setIncomeFromCommissionOFCompetition آخرین رکورد همان رقابت را update می‌کند؛ تاریخچه تغییر کمیسیون به شکل رکوردهای مستقل append نمی‌شود.
- setIncomeFromCommissionOFCancellation در مسیر لغو رقابت غیرآنلاین فراخوانی می‌شود.
- SiteEarn.amount در migration از نوع float است؛ enum نوع درآمد integer است.

### تفاوت دو پنل گزارش

- FinancialController مجموع Order.payed، WalletTransaction و FrozenAssets را نمایش می‌دهد.
- IncomeController از IncomeService و جدول SiteEarn برای درآمد سایت استفاده می‌کند.
- مجموع Order.payed درآمد خالص سایت نیست؛ مبلغ سفارش و درآمد کارمزد/کمیسیون دو شاخص متفاوت‌اند.
- query مجموع سفارش‌ها در FinancialController در کد بررسی‌شده همه statusها را در جمع پایه لحاظ می‌کند؛ عنوان گزارش از موفقیت پرداخت‌ها سخن می‌گوید، اما شرط status=CONFIRMED در همان جمع پایه دیده نشد.
- فیلتر lname در query دارایی‌های مسدود روی ستون lname اعمال می‌شود؛ این ستون در جدول frozen_assets در migration دیده نشد.
- فیلتر type در wallTransactions با شرط type>0 اعمال می‌شود؛ چون CREDIT=0 است، فیلتر مستقیم نوع CREDIT در این مسیر قابل انتخاب نیست.

## ۱۱. ساختار پایگاه داده و ناسازگاری‌های نوع داده

| جدول/فیلد | نوع migration | ملاحظه |
|---|---|---|
| users.wallet | unsignedBigInteger | موجودی اصلی صحیح/بدون اعشار |
| orders.payed و real_amount | unsignedBigInteger | مبلغ سفارش صحیح |
| orders.gift_withdraw | bigInteger | سهم کیف پول هدیه |
| orders.wallet_share | bigInteger | ستون سهم کیف پول در migration |
| orders.wallet_used | در migrationهای بررسی‌شده تعریف نشده | در مدل fillable و createOrderData/CombinedPayment استفاده می‌شود |
| wallet_transactions.amount | decimal(15,2) | دقت اعشاری |
| frozen_assets.amount | string | مبلغ مالی به صورت رشته ذخیره می‌شود |
| site_earn_log.amount | float | مبلغ درآمد با نوع اعشاری شناور |
| discount | name/value/start_at/end_at | مدل/کنترلر ستون‌های دیگری نیز مصرف می‌کنند |
| financials | morphs و user_id | migration برای user_id از references استفاده می‌کند اما foreign key صریح نمی‌سازد؛ down خالی است |

منابع migration:
- database/migrations/2021_05_22_140000_orders.php
- database/migrations/2026_09_26_000001_add_gift_withdraw_to_orders_table.php
- database/migrations/2026_09_26_000002_add_wallet_share_to_orders_table.php
- database/migrations/2021_05_30_103545_frozen_assets.php
- database/migrations/2022_05_21_155745_financials.php
- database/migrations/2023_11_01_025126_create_site_earn_log.php
- database/migrations/2024_09_27_033807_create_wallet_transactions_table.php
- database/migrations/2023_11_07_094859_create_discount.php
- database/migrations/2024_09_10_022207_create_competition_discount_codes_table.php
- database/migrations/2022_05_15_152610_create_plans_table.php

## ۱۲. یافته‌های مهم و ابهامات

این موارد توصیف کد و migration هستند؛ اثر واقعی آن‌ها روی schema و داده production هنوز تأیید نشده است.

1. OrderService::createOrderData فیلد wallet_used را در هر سفارش مقداردهی می‌کند؛ migration بررسی‌شده wallet_share را اضافه می‌کند و migration برای wallet_used مشاهده نشد.
2. CombinedPayment و CallbackController از wallet_used استفاده می‌کنند، اما User::amountPayFromWallet از wallet_share استفاده می‌کند.
3. سهم ترکیبی wallet و gift در شمارنده‌های هفتگی ممکن است لحاظ نشود؛ CombinedPayment driver درگاه دارد، wallet_used می‌نویسد و amountPayFromGiftWallet فقط driver=wallet را جمع می‌زند.
4. callback مبلغ واقعی verify شده را با مبلغ مورد انتظار سفارش مقایسه نمی‌کند؛ isCorrectAmountPaid در مسیر خرید رقابت کامنت شده است.
5. callback سفارش را پس از بازگشت dispatcher تأیید می‌کند، حتی اگر actionResult نشان دهد purchaseAction موفق نبوده است.
6. handleOrderableNotFound مبلغ integer را به increaseWallet می‌فرستد، درحالی‌که increaseWallet انتظار Order دارد.
7. Order status accessor سفارش pending قدیمی‌تر از دو ساعت را هنگام خواندن failed می‌کند؛ در همان accessor بازپرداخت wallet_used دیده نمی‌شود.
8. BuyTicketCommand پس از pay() و پیش از callback، AS_ENTER می‌سازد؛ مسیر failure callback پاک‌سازی این ردیف را نشان نداد.
9. CancelCompetitionCommand مبلغ payed را بازمی‌گرداند، نه ترکیب payed + wallet_used + gift_withdraw؛ در پرداخت ترکیبی این سه جزء از هم جدا هستند.
10. پرداخت کامل با WalletPayment، gift_withdraw را در payed نیز منعکس می‌کند؛ لغو رقابت کل payed را به wallet اصلی می‌افزاید، نه giftWallet.
11. AS_AWARD پس از توزیع جایزه در SetAwards حذف یا status آن تغییر داده نمی‌شود.
12. cancellation freeze در پایان عادی، از انتهای SetAwards آزاد می‌شود؛ در نبود جایزه، early return قبل از آزادسازی قرار دارد.
13. لغو رقابت آنلاین مسیر cancelWithPenaltyProcess و refundCancellationFrozenAssets را فراخوانی نمی‌کند.
14. گزارش مالی FinancialController و درآمد سایت IncomeController منابع و معنای متفاوت دارند.
15. جدول financials توسط OrderObserver، WalletTransactionObserver و FrozenAssetsObserver پر می‌شود؛ اما مصرف مستقیم آن در queryهای گزارش مالی بررسی‌شده دیده نشد. OrderObserver و برخی شاخه‌های FrozenAssetsObserver از auth()->user() برای user_id استفاده می‌کنند، نه الزاماً مالک رکورد مالی؛ در زمینه بدون کاربر احرازشده نیز احتمال خطا وجود دارد.
16. متدهای نمایش تاریخ FrozenAssets از is_null(updated_at) به جای خود تاریخ استفاده می‌کنند؛ مقدار بولی به verta داده می‌شود.
17. FrozenAssets::status برای fallback از کلید متنی app.frozenStatuses.{1} استفاده می‌کند.
18. مسیر قدیمی checkout از type=as_wallet استفاده می‌کند که در FrozenAssetTypes تعریف نشده است.
19. درخواست هدیه برای مقصدی که meta شناسایی ندارد، در شرط بررسی‌شده رد نمی‌شود؛ query builder بازه 7 روز نیز پس از where گیرنده دوباره استفاده می‌شود.
20. کد تخفیف عمومی quantity را پیش از تکمیل پرداخت کاهش می‌دهد و مسیر بازگرداندن آن در failure مشاهده نشد.
21. Discount migration با ستون‌های مورد استفاده در مدل و کنترلر هم‌خوانی کامل ندارد.
22. VIP status در User::isVIP با خواندن متا دوباره محاسبه و روی users ذخیره می‌شود.
23. SiteEarn برای کمیسیون رقابت آخرین رکورد را update می‌کند؛ بنابراین دفتر درآمد از نوع append-only نیست.

## ۱۳. مرزهای مرحله‌ای

| حوزه | مرحله |
|---|---|
| سرویس‌های واقعی درگاه، webhook، retry، timeout شبکه و اعتبارسنجی provider | 09 |
| امنیت callback، نگهداری اطلاعات بانکی، دسترسی storage و audit | 11 |
| تطبیق ledger با داده production، مانده افتتاحیه و انتقال تاریخچه مالی | 11 |
| تصمیم درباره مدل حسابداری، منبع حقیقت مانده و رفتار مطلوب | 12 |
| اولویت‌بندی و انتخاب دامنه MVP/نسخه تکمیلی | 12 |

این سند فقط AS-IS است. هیچ فرمول یا رفتار مالی در کد تغییر داده نشده و هیچ تصمیم TO-BE ثبت نشده است.


## ۱۴. تکمیل بازبینی مدل سفارش و انتخاب روش پرداخت

24. Order::getPayedForAttribute برای payed_for تهی مقدار wallet برمی‌گرداند؛ hasProduct صرفاً null نبودن payed_for را می‌سنجد، بنابراین سفارش شارژ کیف پول نیز در این helper به‌عنوان دارای محصول دیده می‌شود.
25. PaymentStatuses::CONFIRMED مقدار 2 دارد و Order::getStatusAttribute همین مقدار enum را به‌عنوان تعداد ساعت انقضای سفارش pending استفاده می‌کند؛ مقدار وضعیت و مدت timeout به هم وابسته شده‌اند.
26. WalletPayment و CombinedPayment برای محاسبه سهم gift به orderable->orders() و capacity دسترسی دارند. سفارش افزایش کیف پول orderable ندارد؛ اگر درخواست شارژ کیف پول با wallet=true ارسال شود، این مسیرها پیش از تکمیل پرداخت به orderable تهی دسترسی می‌زنند.
27. در PaymentService، انتخاب wallet با موجودی مثبتِ کمتر از مبلغ به CombinedPayment می‌رود؛ اگر wallet انتخاب شده ولی موجودی صفر باشد، مسیر WalletPayment انتخاب می‌شود و به جای fallback درگاه، اعتبار کافی ندارد.
28. Dashboard/WalletController::depositRequest در کد بررسی‌شده بدنه عملیاتی ندارد؛ مسیر شارژ قابل ردیابی از API WalletController::pay و OrderService می‌گذرد.

منابع تکمیلی: app/Models/Order.php، app/Enums/PaymentStatuses.php، app/Services/Payment/PaymentService.php، app/Services/Payment/WalletPayment.php، app/Services/Payment/CombinedPayment.php، app/Http/Controllers/Dashboard/WalletController.php.


### تکمیل مرتبط با جدول financials — مرحله 09
- OrderObserver هنگام ایجاد Order، Financial را از رابطه financials کاربر جاری ایجاد می‌کند؛ user_id از auth()->user() می‌آید، نه مستقیماً از Order.user_id.
- WalletTransactionObserver هنگام ایجاد تراکنش، Financial را با WalletTransaction.user_id ایجاد می‌کند.
- FrozenAssetsObserver برای status=4 از FrozenAssets.user_id استفاده می‌کند؛ در شاخه‌های دیگر user_id از auth()->user() گرفته می‌شود.
- این Observerها در EventServiceProvider ثبت شده‌اند. بنابراین جدول financials writer فعال دارد؛ اما منبع user_id در همه انواع رکورد یکسان نیست.
- گزارش‌های بررسی‌شده FinancialController و IncomeController مستقیماً از Order، WalletTransaction، FrozenAssets و SiteEarn query می‌گیرند؛ مصرف جدول financials در این صفحات مشاهده نشد.
