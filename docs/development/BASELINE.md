# Bazar technical baseline checklist

The project imported a Laravel foundation from a different repository. Its existence is not evidence that Bazar CI, production deployment or product functionality has passed.

| Item | Evidence / next verification |
| --- | --- |
| Locked Laravel and frontend dependencies | composer.lock, package-lock.json; verify install in Bazar |
| Stack and package integration | StackTest and package foundation tests; rerun in Bazar |
| App identity and defaults | MVP-01: Bazar identity, fa_AF/ps/en locale foundation, Kabul display timezone and associated tests; MVP-01 merged, master CI [49091891786](https://github.com/DenaSon/bazar/actions/runs/49091891786) successful |
| Shared UI foundation | MVP-01B: theme, app/auth/panel layouts, component inventory, agent rules, UI/browser tests; PR #3 merged after CI [49093045671](https://github.com/DenaSon/bazar/actions/runs/49093045671) succeeded |
| MySQL development | compose.dev.yaml; disposable MySQL CI service |
| TDD and agent instructions | WORKFLOW.md, AGENTS.md, CLAUDE.md, tests/Pest.php |
| CI and dependency audits | MVP-01C: Composer download cache, faster service readiness, headless browser launch with dependency fallback, early audits; PR #4 merged after CI [49093541334](https://github.com/DenaSon/bazar/actions/runs/49093541334) succeeded |
| Branch protection | Administrator must configure/verify separately |
| Native Codex/Boost attachment | scripts/check-boost.sh checks server, not active client's attachment |
| Browser and optional services | Existing smoke tests; rerun in Bazar, not proof of product readiness |
| Visibility | Public at inspection; no private client or commercial data in active docs |
| Account foundation | MVP-02A implementation in review; provisional email-based verification/recovery, profile and role gates, locale preference. Production mail delivery and final identifier policy pending. |
| Product scope | docs/product/MVP.md; all product FRs pending |

The MVP-01 changes align the runtime configuration and technical fixtures. Review exact-revision CI and verify the actual Codespace independently. No production service, payment or product readiness is claimed.
