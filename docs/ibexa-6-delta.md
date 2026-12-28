# Per-tree delta: `ibexa-5` → `ibexa-6`

Ported from the homogenized `ibexa-5` tree. Behavior frozen; only version-specific
fallout below.

| Dimension | ibexa-5 | ibexa-6 |
|---|---|---|
| PHP | `>=8.3` (platform 8.3.0) | `>=8.5` (platform 8.5.0) |
| Ibexa | `^5.0` | `^6.0` |
| Symfony | `^7.4` | `^8.1` |
| Doctrine ORM / DBAL | `^2.11` / 3 | `^3.0` / 4 |
| phpmd | `^2.15` | `^3.0` |
| `ibexa/automated-translation` | `^5.0.5` (require-dev) | dropped — no 6.0 release (`~5.0.0` only) |

## Code fallout (6.0 only)

- `TranslationsController::exportAction()`: ORM 3 removed `Query::iterate()` —
  uses `toIterable()`; test stub updated accordingly.
- `TranslationType` / `TranslationsImportType`: Symfony 8 `Length`/`File`
  constraints no longer accept array options — named arguments.
- `phpstan.neon`: `src/Client/Deepl.php` + `src/Service/DeeplTranslationService.php`
  excluded (they reference the missing `ibexa/automated-translation` classes).
- Tests: `AbstractQuery` mock → `Query`; `Expr::exists()` returns `Func`;
  `EntityRepository::$em` reflection (ORM 3 renamed `_em` → `em`).
  DeepL tests skip when the upstream classes are absent.

## Known 6.0 gap

DeepL translation is inert on 6.0 until `ibexa/automated-translation` ships a
6.0 release: `DeeplTranslationService` is unconfigured, the DeepL client
registration is a no-op, and the DeepL tests are skipped. No other behavior changes.

- `IbexaThemeTranslationsExtension`: drop the `Deepl` service definition when
  `ClientInterface` is absent (container compilation otherwise fails).
