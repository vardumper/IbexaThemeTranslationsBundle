<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\Service;

use Ibexa\Contracts\Core\Repository\LanguageService;
use Ibexa\Contracts\Core\SiteAccess\ConfigResolverInterface;
use Ibexa\Core\MVC\Symfony\SiteAccess\SiteAccessServiceInterface;

final class IbexaLanguageResolver implements LanguageResolverInterface
{
    /**
     * Per-request memo. The service is instantiated per request, so this never leaks across requests.
     * getUsedLanguages() iterates every siteaccess with a config lookup each — it must not run on
     * every form build in the same request.
     *
     * @var string[]|null
     */
    private ?array $usedLanguages = null;

    /**
     * @var string[]|null
     */
    private ?array $allLanguages = null;

    public function __construct(
        private readonly SiteAccessServiceInterface $siteAccessService,
        private readonly ConfigResolverInterface $configResolver,
        private readonly ?LanguageService $languageService = null,
    ) {
    }

    /**
     * @return string[] All language codes used by any siteaccess (memoized per request)
     */
    public function getUsedLanguages(): array
    {
        if ($this->usedLanguages !== null) {
            return $this->usedLanguages;
        }

        $languages = [];

        foreach ($this->siteAccessService->getAll() as $siteAccess) {
            try {
                $siteLanguages = $this->configResolver->getParameter('languages', null, $siteAccess->name);
                $languages = array_merge($languages, $siteLanguages);
            } catch (\Exception) { /* siteaccess has no languages configured */
            }
        }

        return $this->usedLanguages = array_values(array_unique($languages));
    }

    /**
     * All language codes registered in Ibexa (memoized per request).
     *
     * Unlike getUsedLanguages(), this includes languages no siteaccess uses
     * yet, so translations can be created before a language is assigned to
     * a siteaccess. Falls back to the siteaccess languages when no
     * LanguageService is available.
     *
     * @return string[]
     */
    public function getAllLanguages(): array
    {
        if ($this->allLanguages !== null) {
            return $this->allLanguages;
        }

        if ($this->languageService === null) {
            return $this->allLanguages = $this->getUsedLanguages();
        }

        $languages = [];
        foreach ($this->languageService->loadLanguages() as $language) {
            $languages[] = $language->getLanguageCode();
        }

        return $this->allLanguages = array_values(array_unique($languages));
    }

    /**
     * Returns the primary language of the current siteaccess.
     * Note: Ibexa typically runs one siteaccess per language, so this is the language the user is
     * browsing in; if a single siteaccess lists several languages, the first one always wins here.
     */
    public function getCurrentLanguage(): string
    {
        $languages = $this->configResolver->getParameter('languages');

        return $languages[0] ?? 'eng-GB';
    }
}
