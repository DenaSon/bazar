# Bazar | بازار

Afghanistan-focused classifieds and multi-vendor marketplace. Bazar combines local classified listings with direct purchases from approved independent shops.

**Current phase: MVP-04A — listing and authorization foundation (in review); MVP-03-UI merged and initial appearance approved.** The imported Laravel technical foundation is not a completed product. Product implementation proceeds in approved MVP phases; Post-MVP is excluded.

## Product documentation

- [Product overview and scope](docs/product/OVERVIEW.md)
- [MVP functional requirements and acceptance criteria](docs/product/MVP.md)
- [MVP development roadmap and release gate](docs/product/ROADMAP.md)
- [Post-MVP backlog (not authorized)](docs/product/POST-MVP.md)
- [Architecture and quality requirements](docs/product/ARCHITECTURE.md)
- [Open decisions](docs/product/DECISIONS.md)

## Development

Laravel 13, PHP 8.4, Livewire 4, Blade, Mary UI, Tailwind CSS 4 and MySQL 8.4. The inherited daisyUI 5, Pest, Larastan, Pint and Laravel Boost support this stack. SQLite is the local quick-start/testing option.

```bash
bash scripts/setup-dev.sh
php artisan test
php artisan serve --host=127.0.0.1 --port=8000
```

- [Stack](docs/development/STACK.md) · [Environment](docs/development/ENVIRONMENT.md) · [Workflow](docs/development/WORKFLOW.md)
- [Baseline checklist](docs/development/BASELINE.md) · [Packages](docs/development/PACKAGES.md) · [Package configuration](docs/development/PACKAGE-CONFIGURATION.md) · [Operations](docs/development/OPERATIONS.md)
- [UI guidelines](docs/development/UI-GUIDELINES.md) · [Component inventory](docs/development/UI-COMPONENTS.md)
- [Agent instructions](AGENTS.md) · [CI](https://github.com/DenaSon/bazar/actions/workflows/ci.yml)

The development default is Dari (fa_AF), with Pashto and English UI foundations and Asia/Kabul display timezone. MVP-02A adds user language switching and provisional email-based authentication; the production verification/recovery provider is not yet approved. The public homepage is split into MVP-02B-1 (structure and real interactions) MVP-02B-2 (visual polish) and MVP-02B-3 (shared account and mobile UI integration). Public listing, search and shopping data remain later feature work. Review CI for the exact revision before claiming verification. Commercial terms and private client documents are intentionally not committed to this public repository.

- [Localization and managed translations](docs/development/LOCALIZATION.md)

- [Homepage structure and acceptance](docs/development/HOMEPAGE.md)

- [Taxonomy administration](docs/development/TAXONOMY.md)

Runtime simplification: database-backed queue, cache and sessions; no Horizon or Reverb. See [operations](docs/development/OPERATIONS.md).
