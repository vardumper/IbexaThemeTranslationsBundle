<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\Service;

interface LanguageResolverInterface
{
    /**
     * @return string[] All language codes in use (e.g., ['eng-GB', 'deu-DE', 'fra-FR'])
     */
    public function getUsedLanguages(): array;

    /**
     * All language codes registered in Ibexa, whether or not any siteaccess
     * uses them yet. Translations can be created for a language before it
     * is assigned to a siteaccess.
     *
     * @return string[] e.g. ['eng-GB', 'deu-DE', 'fra-FR']
     */
    public function getAllLanguages(): array;

    /**
     * @return string The current language code for the active request/session
     */
    public function getCurrentLanguage(): string;
}
