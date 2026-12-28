# Homogenize the four Ibexa bundles against a per-dimension canonical standard

See `IbexaAutomaticMigrationsBundle/docs/adr/0001-homogenize-four-bundles.md`
for the shared decision. For this bundle the Phase 1 consequences are:

- Symfony standard layout: `src/Resources/config/` and `src/Resources/views/`
  (moved from top-level `config/` and `templates/`; extension, bundle Twig
  registration, services paths and the Flex route recipe updated).
- Generated artifacts stay tracked (`sbom.json`, `coverage.svg`, `clover.xml`,
  `cghooks.lock`); proprietary LICENSE notice (not MIT).

**Status**: accepted (2026-12-28)
