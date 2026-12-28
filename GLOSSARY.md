# IbexaThemeTranslationsBundle

Manages theme translations with tiered caching (static PHP arrays + Redis + database).

## Language

**Translation**: A single localized string for a key in one language.
_Avoid_: entry, string

**Recording / cache tier**: Static array (Tier 1), Redis (Tier 2), public static
files (Tier 3) — internal cache layers, not user-facing concepts.
_Avoid_: mode, driver

**Per-major tree**: A long-lived branch dedicated to one Ibexa major (5.0 or 6.0),
with its own dependency ranges and CI. `main` is the newest major whose tree is green.
