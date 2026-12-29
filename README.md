<!-- Header logos: no <table> — GitHub strips inline styles from table/tr/td,
     so border:none never reaches the browser and cells render with a 1px outline.
     A centered <p> with inline-block images keeps both logos borderless. -->
<p align="center">
  <a href="https://cohesivo.com" target="_blank">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="https://cohesivo.com/frontend/images/svg/logotypes/cohesivo-by-ibexa-logo-icon-gradient-name-white.svg" />
      <img src="https://cohesivo.com/frontend/images/svg/logotypes/cohesivo-by-ibexa-logo-icon-gradient-name-dark.svg" style="display:inline-block; vertical-align:middle; height:75px; width:auto; max-width:300px;" alt="Cohesivo Logo" />
    </picture>
  </a>
  <!-- Translation icon: Flaticon https://www.flaticon.com/free-icon/translate_8361117 -->
  <img src="src/Resources/badges/translation.png" style="display:inline-block; vertical-align:middle; margin-left:1rem; height:95px; width:auto; max-width:220px;" alt="Translation Icon" />
</p>
<h1 align="center">IbexaThemeTranslationsBundle</h1>

<p align="center" dir="auto">
    <img src="https://dtrack.erikpoehler.us/api/v1/badge/vulns/project/3a0b0c92-9d15-43ef-ab84-e18e101b5677?apiKey=odt_nG83W_EAcQZkk6b5KqknIVoK8nfNjSz38Ompnn">
    <a href="https://packagist.org/packages/vardumper/ibexa-theme-translations-bundle" rel="nofollow">
        <img src="https://poser.pugx.org/vardumper/ibexa-theme-translations-bundle/downloads" />
    </a>
    <a href="https://github.com/vardumper/IbexaThemeTranslationsBundle/releases/latest" rel="nofollow">
        <img src="https://img.shields.io/github/v/release/vardumper/IbexaThemeTranslationsBundle" alt="Latest release" />
    </a>
    <img src="https://raw.githubusercontent.com/vardumper/IbexaThemeTranslationsBundle/refs/heads/main/coverage.svg" alt="Code Coverage" />
    <img src="src/Resources/badges/cohesivo-6-grey.svg" alt="Cohesivo 6.x" />
</p>

This is a bundle for Ibexa DXP. It allows managing string translations for use in themes outside Ibexa's regular content object and translation logic.
While there are a couple of i18n concepts pre-included with Ibexa, they lack a user interface. So here's a simple Doctrine ORM based approach with a UI, string search, Deepl integration, and very basic approval flow for translation editors.

## Requirements

* **Ibexa 5 line (`^1.1.0`)**: Ibexa DXP `^5.0`, PHP `>=8.3`, Symfony `^7.4`
* **Ibexa 6 line (`^2.0.0`)**: Ibexa DXP `^6.0`, PHP `>=8.5`, Symfony `^8.1`
* DeepL is optional and needs no extra package — set `ibexa_theme_translations.deepl.auth_key` (see below)

## Features
* Supports DeepL (free `:fx` and pro keys) via a direct Guzzle client — no `ibexa/automated-translation` dependency
* 3-layered caching: OPCache via static PHP Array and Redis if available
* Event Listeners warm caches when there are changes
* Brings a console command for cache warming
* Supports headless frontends by providing JSON and Typescript language files
* Allows importing/exporting translations to and from CSV
* Supports Doctrine Fixtures to pre-popultae translations.
* Supports Ibexa DXP 5.0 (`^1.1.0`) and 6.0 (`^2.0.0`)

## Installation

### 1. Point Symfony Flex at this bundle's recipe (once per project)

This bundle is proprietary and requires Ibexa DXP, so its [Flex recipe](https://symfony.com/doc/current/setup/flex_private_recipes.html) is not part of the public recipe index — it is hosted in this repository:

```bash
composer config extra.symfony.endpoint https://raw.githubusercontent.com/vardumper/IbexaThemeTranslationsBundle/flex/main/flex/index.json
```

### 2. Install the bundle

```bash
# Ibexa 5 projects:
composer require "vardumper/ibexa-theme-translations-bundle:^1.1.0"

# Ibexa 6 projects:
composer require "vardumper/ibexa-theme-translations-bundle:^2.0.0"
```

The bundle, its configuration, routes, and migrations are registered automatically.

> Pin the major: `^1.1.0` stays on the Ibexa 5 line, `^2.0.0` on the Ibexa 6 line. An unversioned `composer require` picks the newest release (currently 2.2.0), which requires Ibexa 6.

### 3. Run Migrations

```bash
bin/console doctrine:migrations:migrate
```

### 4. Configure DeepL (optional)

DeepL auto-translate works out of the box once a key is set — free keys (ending
in `:fx`) and pro keys are detected automatically. No third-party bundle or
client registry is involved; the key is read from this bundle's own
configuration:

```yaml
# config/packages/ibexa_theme_translations.yaml
ibexa_theme_translations:
    deepl:
        auth_key: '%env(DEEPL_AUTH_KEY)%'
```

```bash
# .env
DEEPL_AUTH_KEY=your-key-here:fx
```

Leave the key empty (the default) to keep DeepL buttons disabled.

---

<details>
<summary>Manual installation (without Symfony Flex)</summary>

### Register the bundle in your `config/bundles.php`:

```php
return [
    // ...
    vardumper\IbexaThemeTranslationsBundle\IbexaThemeTranslationsBundle::class => ['all' => true],
];
```

### Register Entities
```yaml
# config/packages/ibexa_theme_translations.yaml
doctrine:
    orm:
        mappings:
            IbexaThemeTranslationsBundle:
                type: attribute
                is_bundle: false
                dir: '%kernel.project_dir%/vendor/vardumper/ibexa-theme-translations-bundle/src/Entity'
                prefix: 'vardumper\IbexaThemeTranslationsBundle\Entity'
                alias: IbexaThemeTranslations
```

### Register Routes
```yaml
# config/routes/ibexa_theme_translations.yaml
ibexa_theme_translations:
    resource: '@IbexaThemeTranslationsBundle/src/Resources/config/routes.yaml'
```

### Copy Migrations
Copy the migration files from the bundle into your app's `migrations/` directory:

```bash
cp vendor/vardumper/ibexa-theme-translations-bundle/flex/recipe/migrations/*.php migrations/
```

### Run Migrations
```bash
bin/console doctrine:migrations:migrate
```

</details>

## Usage

Render a translation with the `l10n` Twig filter:

```twig
{{ 'greeting'|l10n }}
{{ 'greeting'|l10n('deu-DE') }}
```

Stored translation values may contain `{{ variable }}` placeholders, which are
interpolated from the template context:

```twig
{# Stored value for "greeting": Hello {{ name }}! #}
{{ 'greeting'|l10n }}  {# → Hello World! when name is "World" #}
```

Only plain variable paths are substituted (`{{ user.name }}`, `{{ items[0] }}`).
Other Twig expressions (filters, function calls, …) and placeholders without a
matching context variable are left untouched.

## Run Tests
This library is fully unit tested with PEST. You can run the tests by executing the following commands in the root directory of the project.

### Unit Tests
```
vendor/bin/pest
```

### Coverage Report
You can also generate a coverage report by running the following command.
```
XDEBUG_MODE=coverage vendor/bin/pest --coverage-html=coverage-report
```
