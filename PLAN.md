# Plan — Theme Translations homogenization + Ibexa 6

Decisions are settled (see [GLOSSARY.md](GLOSSARY.md) and [docs/adr/](docs/adr/)).

## Ground rules

- Ibexa 4.x and Symfony 5.4.x dropped. `ibexa-5` (PHP `>=8.3`, Symfony 7.4) and
  `ibexa-6` (PHP `>=8.5`, Symfony 8.1, DBAL 4). `main` = newest green tree.
- Behavior frozen (production). No coverage regression; `--min=50`; regression
  test per fix.

## Phase 1 — ibexa-5 homogenization

- [x] `src/Resources/config/` + `src/Resources/views/` layout, extension/bundle/Flex updates
- [x] Composer floors (PHP `>=8.3`, Ibexa `^5.0`, Symfony `^7.4`, ORM `^2.11`, platform 8.3.0), hooksPath hooks, `test` scripts
- [x] CI (`ci.yml`: Pest `--min=50`, ECS, PHPStan; PHP 8.3/8.4/8.5), LICENSE, AGENTS.md, docs/adr, PLAN, GLOSSARY
- [x] Icon fix: main-menu item registers `extras.icon` (`translation-language`); regression test
- [x] PHPStan fix: drop `onEachResult` branch (ORM 2 `Query` has no such method)

## Phase 2 — ibexa-6 port

- [ ] Composer: PHP `>=8.5` (platform 8.5.0), Ibexa `^6.0`, Symfony `^8.1`, ORM `^3.0`, phpmd `^3.0`
- [ ] Re-run Pest/PHPStan/ECS on the 6.0 lock; fix 6.0-only fallout
- [ ] Real Ibexa 6.0 smoke test in `ibexa6-oss`, then fast-forward `main` to `ibexa-6`
