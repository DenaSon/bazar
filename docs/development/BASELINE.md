# Bazar technical baseline checklist

The project imported a Laravel foundation from a different repository. Its existence is not evidence that Bazar CI, production deployment or product functionality has passed.

| Item | Evidence / next verification |
| --- | --- |
| Locked Laravel and frontend dependencies | composer.lock, package-lock.json; verify install in Bazar |
| Stack and package integration | StackTest and package foundation tests; rerun in Bazar |
| App identity and defaults | MVP-01: align names, Afghanistan locale/timezone and tests together |
| MySQL development | compose.dev.yaml; disposable MySQL CI service |
| TDD and agent instructions | WORKFLOW.md, AGENTS.md, CLAUDE.md, tests/Pest.php |
| CI and dependency audits | .github/workflows/ci.yml; exact Bazar commit run required |
| Branch protection | Administrator must configure/verify separately |
| Native Codex/Boost attachment | scripts/check-boost.sh checks server, not active client's attachment |
| Browser and optional services | Existing smoke tests; rerun in Bazar, not proof of product readiness |
| Visibility | Public at inspection; no private client or commercial data in active docs |
| Product scope | docs/product/MVP.md; all product FRs pending |

Technical identity strings and test fixtures are still inherited; see the MVP-01 roadmap. Do not rename only one side of coupled configuration, scripts and tests. No production service, payment or product readiness is claimed.
