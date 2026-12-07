# گزارش مرحله 08 — تحلیل جامع سیستم مالی

شناسه: AT-RW-REV-08 | نسخه: 0.1.0 | تاریخ: 2026-12-04  
راهنما: [ANALYSIS-GUIDE.md](../ANALYSIS-GUIDE.md)  
مستند اصلی: [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md)  
مدل داده: [DATA-MODEL.md](../DATA-MODEL.md) و [TABLE-DICTIONARY.md](../data/TABLE-DICTIONARY.md)  
کد مرجع: [0a262abae578a272d10572332393ee8e72bf4a49](https://github.com/DenaSon/atorit/commit/0a262abae578a272d10572332393ee8e72bf4a49) (main)  
شاخه مستندات: docs/rewrite-analysis  
وضعیت: تحلیل ایستای جریان‌های مالی اصلی انجام شد؛ تطبیق مانده، تراکنش و عملیات بانکی production باز است.

## ۱. هدف و محدوده

مرحله 08 برای استخراج ساختار حساب‌های مالی، گردش سفارش و پرداخت، روش‌های پرداخت، callback، کیف پول و هدیه، دارایی مسدود، کمیسیون رقابت، جوایز، لغو/بازپرداخت، برداشت، انتقال هدیه، VIP، تخفیف و گزارش درآمد انجام شد.

تمرکز صرفاً بر منطق کد و schema مخزن بوده است. هیچ موجودی، سفارش، تراکنش، برداشت، پرداخت، کد تخفیف یا جایزه‌ای در محیط واقعی ایجاد یا تغییر داده نشد.

## ۲. منابع بررسی‌شده

### سفارش و پرداخت
- app/Services/Order/OrderService.php
- app/Services/Order/OrderValidator.php
- app/Services/Order/OrderHandlerFactory.php
- app/Services/Order/OrderableFactory.php
- app/Services/Order/IncreaseWalletHandler.php
- app/Services/Order/BuyCompetitionTicketHandler.php
- app/Services/Order/ActivateProAccountHandler.php
- app/Services/Payment/PaymentService.php
- app/Services/Payment/PaymentDTO.php
- app/Services/Payment/BasePaymentStrategy.php
- app/Services/Payment/GatewayPayment.php
- app/Services/Payment/WalletPayment.php
- app/Services/Payment/CombinedPayment.php
- app/Http/Controllers/api/WalletController.php
- app/Http/Controllers/Frontend/CallbackController.php
- app/Models/Order.php
- app/Enums/PaymentStatuses.php

### کیف پول، تراکنش و دارایی مسدود
- app/Models/User.php
- app/Models/WalletTransaction.php
- app/Models/FrozenAssets.php
- app/Enums/FrozenAssetStatus.php
- app/Enums/FrozenAssetTypes.php
- app/Http/Controllers/Dashboard/WalletController.php
- app/Http/Controllers/Dashboard/PaymentsController.php
- app/Http/Controllers/Dashboard/CheckoutController.php
- app/Http/Controllers/Admin/CheckoutController.php

### مالی رقابت، جوایز و درآمد سایت
- app/Competition/Traits/CancellationAssets.php
- app/Competition/Traits/CompetitionDependencyGetters.php
- app/Competition/abstracts/BaseCompetitionStrategy.php
- app/Competition/Commands/CancelCompetitionCommand.php
- app/Competition/Commands/Frontend/BuyTicketCommand.php
- app/Services/AwardsManager.php
- app/Services/IncomeService.php
- app/Models/SiteEarn.php
- app/Enums/SiteEarnTypesEnum.php
- app/Models/Competition/Competition.php

### VIP و تخفیف
- app/Services/Vip/VIPService.php
- app/Services/Vip/VIPFeatures.php
- app/Services/Vip/CompetitionVIPFeatures.php
- app/Services/Vip/DiscountCodeVIPService.php
- app/Services/Vip/DiscountCodeService.php
- app/Services/DiscountService.php
- app/Models/Plan.php
- app/Models/Discount.php
- app/Models/CompetitionDiscountCode.php
- app/Models/Options.php
- app/Http/Controllers/Admin/PlanController.php
- app/Http/Controllers/Admin/TariffController.php
- app/Http/Controllers/Admin/DiscountController.php
- app/Http/Controllers/Dashboard/CompetitionCouponController.php
- app/Http/Requests/Dashboard/CompetitionDiscountRequest.php
- app/Http/Controllers/Dashboard/ProController.php

### گزارش و schema
- app/Models/Financial.php
- app/Http/Controllers/Admin/FinancialController.php
- app/Http/Controllers/Admin/IncomeController.php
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

## ۳. خروجی مرحله

- [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md): مدل مالی، جریان‌های پرداخت، کیف پول، دارایی مسدود، برداشت، انتقال هدیه، VIP، تخفیف و درآمد سایت.
- [OPEN-QUESTIONS.md](../OPEN-QUESTIONS.md): پرسش‌ها و ریسک‌های جدید مرحله 08.
- [TABLE-DICTIONARY.md](../data/TABLE-DICTIONARY.md): مرجع schema migrationها که در این مرحله برای تطبیق کد و ستون‌ها استفاده شد.

## ۴. یافته‌های کلیدی

1. موجودی اصلی کاربر در users.wallet است؛ کیف پول هدیه در Meta ذخیره می‌شود. WalletTransaction تاریخچه تغییر را نگه می‌دارد اما منبع محاسبه موجودی نیست.
2. سفارش، تراکنش کیف پول، دارایی مسدود و درآمد سایت در جداول مستقل ثبت می‌شوند؛ جمع آن‌ها یک مانده واحد نیست.
3. سه راهبرد GatewayPayment، WalletPayment و CombinedPayment رفتارهای متفاوتی برای payed، wallet_used و gift_withdraw دارند.
4. migration سفارش‌ها ستون wallet_share را اضافه کرده، اما createOrderData و CombinedPayment از wallet_used استفاده می‌کنند؛ migration wallet_used در فهرست migrationهای بررسی‌شده مشاهده نشد.
5. callback مبلغ واقعی verify شده را در مسیر خرید رقابت با مبلغ مورد انتظار تطبیق نمی‌دهد؛ isCorrectAmountPaid کامنت شده است.
6. Do_action_after_payed نتیجه ناموفق dispatcher را به تنهایی مانع تأیید سفارش نمی‌کند؛ خریدی که purchaseAction مقدار false بدهد می‌تواند به سفارش confirmed برسد.
7. BuyTicketCommand پس از بازگشت از pay() دارایی AS_ENTER ایجاد می‌کند؛ در failure callback پاک‌سازی این دارایی مشاهده نشد.
8. لغو رقابت مبلغ Order.payed را به wallet اصلی برمی‌گرداند؛ سهم wallet_used و gift_withdraw در پرداخت ترکیبی به‌صورت مستقل در این مسیر بازپرداخت نمی‌شوند.
9. AS_AWARD در مرحله توزیع جایزه به‌روزرسانی/حذف نمی‌شود؛ مسیر آزادسازی cancellation freeze نیز به وجود جایزه وابسته است.
10. برداشت جدید و مسیر قدیمی checkout از دو نوع FrozenAssets متفاوت استفاده می‌کنند؛ مسیر قدیمی type=as_wallet دارد که در enum تعریف نشده است.
11. انتقال هدیه فقط debit مبدأ را در WalletTransaction ثبت می‌کند؛ اعتبار giftWallet مقصد در Meta ذخیره می‌شود و ردیف credit متناظر ندارد.
12. کمیسیون رقابت بر اساس ظرفیت × نرخ ثابت تنظیم‌شده محاسبه می‌شود؛ کمیسیون لغو بر اساس ظرفیت × مبلغ ورودی × درصد لغو محاسبه می‌شود.
13. IncomeController درآمد SiteEarn را نشان می‌دهد؛ FinancialController عمدتاً گردش Order/WalletTransaction/FrozenAssets را گزارش می‌کند. این دو عدد معنای یکسان ندارند.
14. migrationهای مالی دقت یکسان ندارند: موجودی کاربر و سفارش integer، تراکنش wallet decimal، دارایی مسدود string و SiteEarn float است.
15. جدول Financial توسط OrderObserver، WalletTransactionObserver و FrozenAssetsObserver پر می‌شود؛ اما مصرف مستقیم آن در queryهای گزارش بررسی‌شده مشاهده نشد و منبع انتساب user_id بین Observerها یکسان نیست.

## ۵. پوشش و محدودیت‌ها

| حوزه | سطح بررسی | وضعیت |
|---|---|---|
| ایجاد سفارش و handlerها | service/validator/factory/model | تحلیل ایستا انجام شد |
| درگاه و callback | strategy/controller/order | مسیر اصلی بررسی شد؛ verify واقعی provider اجرا نشد |
| پرداخت Wallet و Combined | strategy/user/order/transaction | منطق و اختلاف schema بررسی شد |
| کیف پول هدیه و انتقال | User/PaymentsController/Meta | مسیر اصلی بررسی شد؛ تراکنش واقعی انجام نشد |
| دارایی مسدود | model/enum/competition traits | انواع و چرخه‌های اصلی بررسی شدند |
| جایزه و کمیسیون رقابت | AwardsManager/Competition/IncomeService | منطق freeze، credit و SiteEarn بررسی شد |
| لغو و بازپرداخت | CancelCompetitionCommand/CancellationAssets | مسیر کد بررسی شد؛ هیچ refund اجرا نشد |
| برداشت | PaymentsController/CheckoutController | مسیر جدید و legacy بررسی شد؛ پرداخت بانکی واقعی مشاهده نشد |
| VIP و Plan | Plan/VIPService/Callback | چرخه خرید و تمدید بررسی شد |
| تخفیف عمومی و کد رقابت | DiscountService/DiscountCodeVIPService/controllers | منطق و schema تطبیق داده شد |
| گزارش مالی مدیریت | FinancialController/IncomeController | queryها و منبع داده بررسی شد |
| مانده و ledger production | — | بررسی نشده |
| callback واقعی و درگاه | — | اجرا نشده |
| تطبیق بانکی و تسویه خارجی | — | بررسی نشده |
| آزمون مالی و بازپرداخت | — | اجرا نشده |

## ۶. مواردی که به مراحل بعد منتقل شدند

- اعتبارسنجی provider، webhook، retry، timeout شبکه، امضای callback و پیکربندی درگاه: مرحله 09.
- بررسی مجوز و امنیت داده بانکی، ذخیره پاسخ درگاه، audit، دسترسی به فایل و اسرار: مرحله 11.
- مقایسه schema و migration با پایگاه داده واقعی، مانده افتتاحیه، تطبیق ledger و انتقال تاریخچه مالی: مرحله 11.
- تصمیم درباره مدل حسابداری مطلوب، منبع حقیقت مانده، اصلاح ناسازگاری‌ها و اولویت MVP: مرحله 12.

## ۷. کنترل پایان مرحله

- [x] موجودیت‌های مالی و تفاوت موجودی/تراکنش/دارایی مسدود مستند شدند.
- [x] سفارش و سه روش پرداخت بررسی شدند.
- [x] callback و وضعیت سفارش بررسی شدند.
- [x] کیف پول اصلی، هدیه و سقف‌های مصرف استخراج شدند.
- [x] کمیسیون رقابت، ورودی، جایزه، لغو و بازپرداخت بررسی شدند.
- [x] برداشت جدید، مسیر قدیمی checkout و انتقال هدیه بررسی شدند.
- [x] VIP، Plan و تخفیف عمومی/اختصاصی بررسی شدند.
- [x] درآمد سایت و گزارش مالی مدیریت بررسی شدند.
- [x] اختلاف‌های کد/schema و پرسش‌های باز ثبت شدند.
- [ ] تطبیق با مانده‌ها و تراکنش‌های production؛ نیازمند دسترسی مجاز و read-only.
- [ ] آزمون callback و بازپرداخت در sandbox درگاه؛ به مراحل 09/11 منتقل شد.

هیچ کد اجرایی، migration، config، داده یا تنظیمات production تغییر نکرده است. فقط مستندات در شاخه docs/rewrite-analysis ایجاد/به‌روزرسانی شده‌اند. هیچ آزمون یا عملیات مالی واقعی اجرا نشده است.


## ۸. تکمیل بازبینی سفارش و روش پرداخت

بازبینی نهایی مدل Order و انتخاب روش پرداخت موارد زیر را نیز مشخص کرد:

- Order::getPayedForAttribute برای payed_for تهی مقدار wallet می‌دهد و hasProduct آن را محصول‌دار تلقی می‌کند.
- PaymentStatuses::CONFIRMED->value با مقدار 2 در Order::getStatusAttribute به‌عنوان timeout دو ساعته سفارش pending مصرف می‌شود.
- WalletPayment و CombinedPayment برای محاسبه سهم gift به orderable->orders()/capacity دسترسی دارند؛ شارژ کیف پول orderable ندارد و در صورت wallet=true می‌تواند به خطا برسد.
- اگر wallet انتخاب شده ولی موجودی صفر باشد، PaymentService مسیر WalletPayment را انتخاب می‌کند؛ fallback خودکار به درگاه در این شاخه مشاهده نشد.
- Dashboard/WalletController::depositRequest بدنه عملیاتی ندارد؛ مسیر شارژ قابل ردیابی از API WalletController::pay عبور می‌کند.

جزئیات و پرسش‌های مرتبط در [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md) و Q-129 تا Q-148 ثبت شدند.


## ۹. اصلاح برداشت درباره جدول financials

در بررسی تکمیلی Observerها مشخص شد جدول financials نویسنده فعال دارد:
- OrderObserver هنگام ایجاد Order، رکورد Financial را از financials کاربر جاری ایجاد می‌کند.
- WalletTransactionObserver رکورد Financial را با user_id تراکنش ایجاد می‌کند.
- FrozenAssetsObserver برای status=4 از user_id دارایی و در شاخه‌های دیگر از auth()->user() استفاده می‌کند.

بنابراین جدول financials بلااستفاده نیست؛ اما منبع انتساب user_id در Observerها یکسان نیست و مصرف مستقیم این جدول در queryهای گزارش FinancialController و IncomeController بررسی‌شده مشاهده نشد. این یافته به مستند [FINANCIAL-FLOWS.md](../FINANCIAL-FLOWS.md) افزوده شد و پرسش Q-141 برای بررسی مالکیت و مصرف جدول باقی است.
