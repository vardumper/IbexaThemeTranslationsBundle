<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\Client;

final class InvalidLanguageCodeException extends \InvalidArgumentException
{
    public function __construct(string $languageCode, string $serviceAlias = 'deepl')
    {
        parent::__construct(sprintf('Invalid language code "%s" for service "%s".', $languageCode, $serviceAlias));
    }
}
