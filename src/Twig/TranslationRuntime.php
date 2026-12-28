<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\Twig;

use Twig\Extension\RuntimeExtensionInterface;
use vardumper\IbexaThemeTranslationsBundle\Service\LanguageResolverInterface;
use vardumper\IbexaThemeTranslationsBundle\Service\TranslationServiceInterface;

final class TranslationRuntime implements RuntimeExtensionInterface
{
    private readonly PlaceholderInterpolator $placeholderInterpolator;

    public function __construct(
        private readonly TranslationServiceInterface $translationService,
        private readonly LanguageResolverInterface $languageResolver,
        private readonly string $defaultLanguage,
        ?PlaceholderInterpolator $placeholderInterpolator = null,
    ) {
        $this->placeholderInterpolator = $placeholderInterpolator ?? new PlaceholderInterpolator();
    }

    /**
     * @tutorial {{ 'key'|l10n }} translates a key into the current language
     * @tutorial {{ 'key'|l10n('deu-DE') }} translates a key into the given language
     * @tutorial A stored value of "Hello {{ name }}!" is rendered with the
     *           Twig context, e.g. "Hello World!" when name is "World".
     *
     * Missing-key semantics (intentional):
     * - No row exists for the key            → the raw key is rendered (visible "missing" marker).
     * - Row exists but translation is empty  → falls back to the default language when possible.
     *
     * Placeholders in the resolved value are interpolated from $context
     * (see PlaceholderInterpolator); unresolvable placeholders are left as-is.
     */
    public function l10n(array $context, string $key, string $overrideLanguageCode = ''): string
    {
        if (!empty($overrideLanguageCode)) {
            return $this->interpolate($this->translationService->translate($key, $overrideLanguageCode), $context);
        }

        $language = $this->languageResolver->getCurrentLanguage();
        $translation = $this->translationService->translate($key, $language);

        if (empty($translation) && $language !== $this->defaultLanguage) {
            $translation = $this->translationService->translate($key, $this->defaultLanguage);
        }

        return $this->interpolate($translation, $context);
    }

    private function interpolate(string $translation, array $context): string
    {
        return $this->placeholderInterpolator->interpolate($translation, $context);
    }
}
