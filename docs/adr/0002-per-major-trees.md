# One long-lived branch per Ibexa major, newest green major as `main`

See `IbexaAutomaticMigrationsBundle/docs/adr/0002-per-major-trees.md` for the
shared decision. This bundle applies it as:

| Tree | Ibexa | Symfony | PHP | Test stack |
|---|---|---|---|---|
| `ibexa-5` | `^5.0` | `^7.4` | `>=8.3` | Pest `>=4.4` / PHPUnit 12 |
| `ibexa-6` | `^6.0` | `^8.1` | `>=8.5` | Pest `>=4.4` / PHPUnit 12 |

Ibexa 4.x and Symfony 5.4.x are dropped. `main` is fast-forwarded to
`ibexa-6` only when its CI and a real Ibexa 6.0 smoke test pass. Versioning:
`ibexa-5` = 1.x, `ibexa-6` = 2.0.0. Behavior is frozen (production use);
internal refactoring is allowed.

**Status**: accepted (2026-12-28)
