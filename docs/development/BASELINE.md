# Technical baseline checklist

Scope: infrastructure only. No product implementation is authorized.

| Item | Evidence / verification |
| --- | --- |
| Official Laravel installation and locked dependencies | composer.lock, package-lock.json |
| Stack and package integration | StackTest, CI |
| Project identity and safe development defaults | composer.json, .env.example, config/app.php |
| Persian defaults and generic validation | FoundationTest, lang/fa/validation.php |
| MySQL development service | compose.dev.yaml; CI validates Compose configuration, MySQL test service is separate |
| Testing and TDD conventions | WORKFLOW.md, tests/Pest.php |
| Codex/Claude instructions and MCP server | AGENTS.md, CLAUDE.md, scripts/check-boost.sh |
| CI and dependency audits | .github/workflows/ci.yml; inspect the run for this exact commit |
| Branch protection | Administrator must configure and verify independently |
| User-side Codex connection | Pending user environment setup |
| Interactive browser smoke test | Pending browser-capable environment |

The checklist defines evidence, not a claim that every external environment or setting has been verified. Deployment, full translation, product design and business architecture implementation are outside this baseline.
