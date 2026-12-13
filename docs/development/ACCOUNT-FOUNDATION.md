# Account foundation (MVP-02A)

Scope: AC-01.1, AC-01.2 (personal profile and account shell), AC-11.1 (locale preference). The seller application (AC-01.3) remains MVP-06; listings, orders and favorites will populate the dashboard in their owning phases. Public homepage design remains MVP-02B.

## Account contract

- Provisional email/password path: registration, login, POST logout, signed email verification, password broker recovery, profile editing and password changes. Email addresses are normalized before validation and storage. Phone is optional unverified contact in international format, not a login identifier. No SMS provider or production mail service is selected. Confirm D-03 before release; email-based functionality is not evidence of live mail delivery.
- All interactive account pages use Livewire 4 class-based page components with the shared auth/panel layout and Mary UI controls. The signed verification callback and CSRF-protected logout use ordinary Laravel HTTP routes. No second UI framework, new package or external service.
- Explicit routes only; Fortify package auto-routes, Passkeys and Sanctum HTTP endpoints remain disabled. Fortify's registration/password reset action contracts are bound to application actions. Session login uses Laravel's stateful guard, throttling and session regeneration; existing confirmed two-factor accounts fail closed rather than bypassing a challenge not yet implemented.
- Roles are user, seller, admin. Public registration grants only user; roles are seeded idempotently with no default users or admin password. The seller and admin gates are distinct. Seller approval is deferred to MVP-06. Do not assign seller/admin from public forms or trust Livewire state for role or owner authorization.
- Profile always resolves the active authenticated account on the server. Email changes require current password and re-verification. Dashboard requires verified email. Reset tokens and signed verification links use Laravel's native services. No API/token auth, social login, wallet, SMS or two-factor enablement UI in this slice.
- Locale: supported fa_AF, ps, en. Guest choice stored in session; signed-in choice persisted on users.locale. Full page reload applies document direction after switching. UI labels are translated; native-speaker review and production notification copy/provider validation remain prerequisites for release.

## Local verification and deployment

Run migrations and `php artisan db:seed` only in the intended environment. The seeder only creates the three role definitions; it does not create credentials or grant elevated access. Provision administrator access through a separate approved operational workflow, not public registration.

Use the local log/array mailer for development/tests and do not send real verification or reset messages without an approved service. Production requires HTTPS, correct APP_URL, secure session settings, a configured mail transport, deliverability and end-to-end verification/recovery checks.

Use `php artisan test`, Pint, Larastan, asset build, browser smoke and the existing full CI. Do not mark the phase accepted until the exact revision passes CI and the owner approves the implementation boundaries.
