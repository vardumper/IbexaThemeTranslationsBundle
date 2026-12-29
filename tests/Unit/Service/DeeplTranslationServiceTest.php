<?php

declare(strict_types=1);

use Ibexa\Core\MVC\Symfony\Locale\LocaleConverterInterface;
use vardumper\IbexaThemeTranslationsBundle\Client\Deepl;
use vardumper\IbexaThemeTranslationsBundle\Service\DeeplTranslationService;

uses(PHPUnit\Framework\TestCase::class);

it('isConfigured returns false when no client provider is injected', function () {
    $localeConverter = $this->createMock(LocaleConverterInterface::class);
    $service = new DeeplTranslationService($localeConverter, null);

    expect($service->isConfigured())->toBeFalse();
});

it('isConfigured returns false when the client has no auth key', function () {
    $service = new DeeplTranslationService($this->createMock(LocaleConverterInterface::class), new Deepl());

    expect($service->isConfigured())->toBeFalse();
});

it('isConfigured returns true when the client has an auth key', function () {
    $service = new DeeplTranslationService($this->createMock(LocaleConverterInterface::class), new Deepl('key:fx'));

    expect($service->isConfigured())->toBeTrue();
});

it('translate throws RuntimeException when not configured', function () {
    $service = new DeeplTranslationService($this->createMock(LocaleConverterInterface::class), null);

    expect(fn () => $service->translate('Hello', null, 'deu-DE'))
        ->toThrow(\RuntimeException::class, 'No DeepL API key provided, please configure DEEPL_AUTH_KEY.');
});

it('translate wraps text, calls client, and unwraps XML response', function () {
    $client = $this->createMock(Deepl::class);
    $client->method('isConfigured')->willReturn(true);
    $client->expects($this->once())
        ->method('translate')
        ->willReturnCallback(function (string $wrapped, ?string $from, string $to): string {
            // Echo the wrapped text back with translated content
            return '<deepl>Hallo</deepl>';
        });

    $localeConverter = $this->createMock(LocaleConverterInterface::class);
    $localeConverter->method('convertToPOSIX')->willReturn('de_DE');

    $service = new DeeplTranslationService($localeConverter, $client);
    $result = $service->translate('Hello', 'eng-GB', 'ger-DE');

    expect($result)->toBe('Hallo');
});

it('translate handles null source language', function () {
    $client = $this->createMock(Deepl::class);
    $client->method('isConfigured')->willReturn(true);
    $client->method('translate')->willReturn('<deepl>Bonjour</deepl>');

    $localeConverter = $this->createMock(LocaleConverterInterface::class);
    $localeConverter->method('convertToPOSIX')->willReturn('fr_FR');

    $service = new DeeplTranslationService($localeConverter, $client);
    $result = $service->translate('Hello', null, 'fra-FR');

    expect($result)->toBe('Bonjour');
});

it('translate falls back to raw result when XML wrapper is missing', function () {
    $client = $this->createMock(Deepl::class);
    $client->method('isConfigured')->willReturn(true);
    $client->method('translate')->willReturn('Hallo');

    $localeConverter = $this->createMock(LocaleConverterInterface::class);
    $localeConverter->method('convertToPOSIX')->willReturn('de_DE');

    $service = new DeeplTranslationService($localeConverter, $client);
    $result = $service->translate('Hello', null, 'ger-DE');

    expect($result)->toBe('Hallo');
});
