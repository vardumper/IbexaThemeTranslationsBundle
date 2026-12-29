# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.2.4] - 2026-12-29

### Changed

- README header now shows a translation icon next to the Cohesivo logo,
  and the header `<table>` was replaced by a centered `<p>`: GitHub
  strips inline styles from table cells, so the previous `border:none`
  never applied and cells rendered with a 1px outline.

## [2.2.3] - 2026-12-29

### Changed

- The pre-commit hook now regenerates `coverage.svg` from the fresh
  `clover.xml` (via `bin/generate-coverage-badge.php`) and stages both
  artifacts, instead of leaving the badge to the CI `code-coverage`
  workflow. Without a coverage driver (xdebug/pcov) the coverage run
  is skipped with a warning and the previous badge is kept.

## [2.2.2] - 2026-12-29

### Changed

- SBOM uploads now go to per-tree Dependency-Track child projects
  (`ibexa-theme-translations-bundle-ibexa-5` / `-ibexa-6`) under the
  shared parent project, auto-created by name on upload; the README
  badge points at this tree's child project.
- SBOMs are generated with Trivy 0.77.0, emitting CycloneDX 1.7
  instead of 1.6.
- `actions/cache` bumped to v5 (Node.js 24).

## [2.2.1] - 2026-12-29

### Fixed

- Stable version badge in the README now points at the latest release
  (shields.io latest-release badge) instead of the dynamic poser
  `v/stable` badge that lagged on the old 1.x tree; the install note
  now names 2.2.0 as the current release.
- ECS trailing-newline fix and dropped `--ansi` from the code-style
  GitHub Action step.

## [2.2.0] - 2026-12-29

### Changed

- Deleting a language in Ibexa no longer deletes the bundle's
  translations and drafts for it. `LanguageSyncEventSubscriber` now
  only listens to `CreateLanguageEvent` (empty rows for every existing
  key); `DeleteLanguageEvent` is ignored, so translations survive
  language deletion.

- User-visible DeepL wording now names DeepL (direct Guzzle API calls)
  instead of "Automated Translations": flash messages, admin templates,
  and the not-configured error now read "No DeepL API key provided,
  please configure DEEPL_AUTH_KEY." Behavior is otherwise unchanged.


### Fixed

- Language drop-downs now list all languages registered in Ibexa,
  including languages no siteaccess uses yet. Previously the bundle
  only offered languages assigned to a siteaccess, so translations
  could not be created before a new language was attached to one.
  The create/edit form, list filter, key propagation, and DeepL
  auto-translate targets all use the full language list now. (New
  `LanguageResolverInterface::getAllLanguages()`; `getUsedLanguages()`
  remains for siteaccess languages.)
- Reset button in the admin translations list now uses the current Ibexa
  `ids-btn` classes (`ids-btn ids-btn--secondary ids-btn--medium`) instead
  of the removed `ibexa-btn` classes.

## [2.1.0] - 2026-12-28

### Added

- `{{ variable }}` placeholders in stored translation values are interpolated
  from the Twig context when rendering via the `l10n` filter (#3). The filter
  now requests the template context (`needs_context`), and a new
  `Twig\PlaceholderInterpolator` substitutes plain variable paths
  (`{{ name }}`, `{{ user.name }}`, `{{ items[0] }}`) in the resolved value —
  current language, language override, and default-language fallback alike —
  e.g. a stored value `Hello {{ name }}!` renders as `Hello World!` with
  `name` set in the template. Only variable paths are substituted; other Twig
  expressions (filters, function calls, operators) and placeholders without a
  matching context variable are left untouched, so DB content can never
  execute Twig code. See the new README "Usage" section.

## [2.0.4] - 2026-12-28

### Fixed

- CI: `code-style` and `static-analysis` jobs used PHP 8.3 on the ibexa-6
  tree, whose lock requires PHP >= 8.5 — they now run PHP 8.5 on ibexa-6.
- Dependency Track / Trivy workflow: SBOM commit now follows the
  AutomaticMigrationsBundle pattern (push-only, `main`/`ibexa-5`/`ibexa-6`
  guard, diff-quiet check, `pull --rebase`, no force-push) so a post-release
  SBOM commit never rewrites history and Packagist version immutability
  holds; `setup-trivy` bumped to `v0.3.1` and the job runs PHP 8.5.



## [2.0.3] - 2026-12-28

### Fixed

- README: DeepL setup section order (was "4. Configure DeepL" before
  "3. Run Migrations") and missing `.env` example for `DEEPL_AUTH_KEY`.



## [2.0.2] - 2026-12-28

### Fixed

- ORM entities (`Translation`, `TranslationDraft`): declare explicit column
  names (`language_code`, `trans_key`, `translation`, `created_at`) instead of
  relying on the host project's Doctrine naming strategy. Ibexa's default
  entity manager uses `DefaultNamingStrategy`, so `languageCode`/`transKey`
  were mapped to non-existent columns.
- `TranslationsController` now injects the default entity manager
  (`doctrine.orm.entity_manager`) instead of `doctrine.orm.default_entity_manager`.
  The `#[AsEntityListener]` registrations only exist on the default EM, so
  flushing via the other EM resolved `TranslationCacheInvalidationListener`
  with `new $className()` and threw an `ArgumentCountError` on save.

## [2.0.1] - 2026-12-28

### Added

- CI: `.github/workflows/flex-update.yml` syncs the `flex/` recipe from the
  codebase to the `flex/main` branch on every push touching `flex/**`, stamping
  the recipe's `ref` with the triggering commit.

### Fixed

- Flex recipe: the endpoint now resolves from the `flex/main` branch
  (`flex/main/flex/index.json`) and the recipe `ref` points at the current
  release commit instead of a pre-homogenization commit whose routes file used
  the old `config/routes.yaml` path.
- README: endpoint, version pins (`^1.1.0` / `^2.0.0`) and DeepL `auth_key`
  configuration.



## [2.0.0] - 2026-12-28

### Added

- Per-major release trees: `ibexa-5` (1.x) and `ibexa-6` (2.0.0); `main` tracks the newest green tree.
- CI workflow (`.github/workflows/ci.yml`): Pest with `--min=50` coverage, PHPStan and ECS on PHP 8.3/8.4/8.5.
- `docs/adr/`, `PLAN.md`, `GLOSSARY.md`, `docs/ibexa-6-delta.md` documenting the per-tree port.
- `ibexa_theme_translations.deepl.auth_key` configuration (see below).
- Self-hosted Symfony Flex recipe (`flex/index.json` + `flex/recipes/`): installing the bundle now automatically registers it in `config/bundles.php`, copies the Doctrine entity mapping and routes into `config/`, and copies the migrations into the project's `migrations/` directory.

### Changed

- **Breaking**: DeepL no longer requires `ibexa/automated-translation`. The bundle now calls the DeepL API directly with Guzzle (`Client\Deepl`, free/pro endpoint from the `:fx` key suffix). Set the key via `ibexa_theme_translations.deepl.auth_key`; previously it was configured through the `ibexa_automated_translation` client registry. The `Client\Deepl` service is always registered and `DeeplTranslationService::isConfigured()` reflects whether a key is set.
- **Breaking**: PHP floor raised to `>=8.3` (ibexa-5) / `>=8.5` (ibexa-6); Symfony `^7.4` / `^8.1`; Ibexa `^5.0` / `^6.0`. Ibexa 4.x and Symfony 5.4.x are dropped.
- Homogenized layout: `config/` moved to `src/Resources/config/`, `templates/` to `src/Resources/views/` (Twig namespace `@IbexaThemeTranslations`).
- Composer Git Hooks (cghooks) replaced by a `core.hooksPath` hook installation.
- ibexa-6: Doctrine ORM 3 / DBAL 4, `Query::toIterable()` (ORM 3 removed `iterate()`), Symfony 8 named-argument validator constraints.
- **Breaking (installation)**: Projects installing via Symfony Flex must point Flex at this repository's recipe endpoint **before** `composer require`, because the bundle is proprietary and not listed in the public recipe index: `composer config extra.symfony.endpoint https://raw.githubusercontent.com/vardumper/IbexaThemeTranslationsBundle/main/flex/index.json`. Earlier README versions documented `composer require` alone as sufficient; in practice Flex only auto-registered the bundle class, so the Doctrine mapping, routes and migrations still had to be copied manually. Projects that installed manually (or already have the endpoint configured) are unaffected.
- Removed the redundant `flex/recipe/manifest.json`; the recipe manifest now lives in `flex/recipes/vardumper.ibexa-theme-translations-bundle.1.0.json`.

### Fixed

- Admin menu: the "Theme Translations" main-menu item had no icon; it now registers the `translation-language` icon (verified against both Ibexa 5 and 6 icon sprites).
- PHPStan: removed `method_exists($query, 'onEachResult')` branch in the export action.
- Admin UI: Accept, Revert, and Deepl Translate icons did not render (hardcoded `ibexaicons` sprite references replaced with `ibexa_icon_path()`).

### Removed

- `ibexa/automated-translation` dependency (both trees; no Ibexa 6.0 release exists).

