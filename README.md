<table align="center" style="border-collapse:collapse !important; border:none !important;">
  <tr style="border:0px none; border-top: 0px none !important;">
    <td align="center" valign="middle" style="padding:0 1rem; border:none !important;">
      <a href="https://ibexa.co" target="_blank">
        <img src="https://vardumper.github.io/extended-htmldocument/logo-ibexa.svg" style="display:block; height:75px; width:auto; max-width:300px;" alt="Ibexa Logo" />
      </a>
    </td>
  </tr>
</table>
<h1 align="center">IbexaThemeTranslationsBundle</h1>

<p align="center" dir="auto">
    <img src="https://dtrack.erikpoehler.us/api/v1/badge/vulns/project/f5ab51a9-61f9-49e9-8e87-c53225e547ee?apiKey=odt_nG83W_EAcQZkk6b5KqknIVoK8nfNjSz38Ompnn">
    <a href="https://packagist.org/packages/vardumper/ibexa-theme-translations-bundle" rel="nofollow">
        <img src="https://poser.pugx.org/vardumper/ibexa-theme-translations-bundle/downloads" />
    </a>
    <img src="https://poser.pugx.org/vardumper/ibexa-theme-translations-bundle/v/stable" />
    <img src="https://raw.githubusercontent.com/vardumper/IbexaThemeTranslationsBundle/refs/heads/main/coverage.svg" alt="Code Coverage" />
</p>

This is a bundle for Ibexa DXP. It allows managing string translations for use in themes outside Ibexa's regular content object and translation logic.
While there are a couple of i18n concepts pre-included with Ibexa, they lack a user interface. So here's a simple Doctrine ORM based approach with a UI, string search, Deepl integration, and very basic approval flow for translation editors.

## Requirements
* Ibexa DXP 5.0 (see `ibexa-6` branch for Ibexa 6.0)
* Ibexa DXP >= v4.4
* Ibexa Automated Translations installed, activated and configured [ibexa/automated-translation](https://packagist.org/packages/ibexa/automated-translation) if you want to use Deepl Translations

## Features
* Supports Deepl Free API Key - by replacing the Ibexas' default Deepl Client
* 3-layered caching: OPCache via static PHP Array and Redis if available
* Event Listeners warm caches when there are changes
* Brings a console command for cache warming
* Supports headless frontends by providing JSON and Typescript language files
* Allows importing/exporting translations to and from CSV
* Supports Doctrine Fixtures to pre-popultae translations.
* Supports Ibexa DXP v5.0+ and v4.4+

## Installation

### 1. Point Symfony Flex at this bundle's recipe (once per project)

This bundle is proprietary and requires Ibexa DXP, so its [Flex recipe](https://symfony.com/doc/current/setup/flex_private_recipes.html) is not part of the public recipe index — it is hosted in this repository:

```bash
composer config extra.symfony.endpoint https://raw.githubusercontent.com/vardumper/IbexaThemeTranslationsBundle/main/flex/index.json
```

### 2. Install the bundle

```bash
composer require vardumper/ibexa-theme-translations-bundle
```

The bundle, its configuration, routes, and migrations are registered automatically.

### 3. Run Migrations

```bash
bin/console doctrine:migrations:migrate
```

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
