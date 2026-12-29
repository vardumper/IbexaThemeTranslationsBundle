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
| `ibexa/automated-translation` | dropped (both trees) — direct Guzzle DeepL client, see below |

## Code fallout (6.0 only)

- `TranslationsController::exportAction()`: ORM 3 removed `Query::iterate()` —
  uses `toIterable()`; test stub updated accordingly.
- `TranslationType` / `TranslationsImportType`: Symfony 8 `Length`/`File`
  constraints no longer accept array options — named arguments.
- Tests: `AbstractQuery` mock → `Query`; `Expr::exists()` returns `Func`;
  `EntityRepository::$em` reflection (ORM 3 renamed `_em` → `em`).

## Placeholders in translatable strings (#3, both trees, identical)

`Twig\PlaceholderInterpolator`, the `needs_context` flag on the `l10n` filter,
and the context-first `TranslationRuntime::l10n()` signature port verbatim —
Twig 3.23+ / 3.32 handle `needs_context` the same on both lines, so no
6.0-only fallout. Only the CHANGELOG heading differs (Unreleased entry above
`[2.0.4]` instead of `[1.1.3]`).

## Language deletion keeps translations (both trees, identical)

`LanguageSyncEventSubscriber` now only handles `CreateLanguageEvent`;
`DeleteLanguageEvent` is ignored, so translations and drafts survive
language deletion. No 6.0-only fallout.

## All registered languages in drop-downs (both trees, identical)

New `LanguageResolverInterface::getAllLanguages()` (via
`LanguageService::loadLanguages()`) feeds the create/edit form, list
filter, key propagation, and DeepL targets. No 6.0-only fallout:
`loadLanguages()` exists in both lines.

## "Automated Translations" wording → DeepL (both trees, identical)

User-visible flash messages, admin templates, and not-configured errors
now say DeepL / "No DeepL API key provided, please configure
DEEPL_AUTH_KEY." instead of "Automated Translations". Pure wording; no
6.0-only fallout. Historical CHANGELOG entries keep the old name.

## DeepL (both trees, identical)

`Client\Deepl` calls the DeepL API directly with Guzzle (free/pro endpoint
from the `:fx` key suffix); configured via
`ibexa_theme_translations.deepl.auth_key`. No upstream package is needed, so
DeepL works in OSS and Cohesivo installs alike. The superseding
`ibexa/translations-management` is Cohesivo-only and translates content fields,
not theme strings, so it is not used.

