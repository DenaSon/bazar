# Bazar technical baseline checklist

The project imported a Laravel foundation from a different repository. Its existence is not evidence that Bazar CI, production deployment or product functionality has passed.

| Item | Evidence / next verification |
| --- | --- |
| Locked Laravel and frontend dependencies | composer.lock, package-lock.json; verify install in Bazar |
| Stack and package integration | StackTest and package foundation tests; rerun in Bazar |
| App identity and defaults | MVP-01: Bazar identity, fa_AF/ps/en locale foundation, Kabul display timezone and associated tests; CI pending |
| MySQL development | compose.dev.yaml; disposable MySQL CI service |
| TDD and agent instructions | WORKFLOW.md, AGENTS.md, CLAUDE.md, tests/Pest.php |
| CI and dependency audits | .github/workflows/ci.yml; exact Bazar commit run required |
| Branch protection | Administrator must configure/verify separately |
| Native Codex/Boost attachment | scripts/check-boost.sh checks server, not active client's attachment |
| Browser and optional services | Existing smoke tests; rerun in Bazar, not proof of product readiness |
| Visibility | Public at inspection; no private client or commercial data in active docs |
| Product scope | docs/product/MVP.md; all product FRs pending |

The MVP-01 changes align the runtime configuration and technical fixtures. Review exact-revision CI and verify the actual Codespace independently. No production service, payment or product readiness is claimed.
