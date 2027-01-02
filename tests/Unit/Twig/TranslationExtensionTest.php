<?php

declare(strict_types=1);

use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\RuntimeLoader\RuntimeLoaderInterface;
use Twig\TwigFilter;
use vardumper\IbexaThemeTranslationsBundle\Service\LanguageResolverInterface;
use vardumper\IbexaThemeTranslationsBundle\Service\TranslationServiceInterface;
use vardumper\IbexaThemeTranslationsBundle\Twig\TranslationExtension;
use vardumper\IbexaThemeTranslationsBundle\Twig\TranslationRuntime;

uses(PHPUnit\Framework\TestCase::class);

it('registers exactly one filter named l10n', function () {
    $extension = new TranslationExtension();
    $filters = $extension->getFilters();

    expect($filters)->toHaveCount(1);
    expect($filters[0])->toBeInstanceOf(TwigFilter::class);
    expect($filters[0]->getName())->toBe('l10n');
});

it('requests the Twig context so placeholders can be interpolated', function () {
    $extension = new TranslationExtension();

    expect($extension->getFilters()[0]->needsContext())->toBeTrue();
});

it('renders {{ variable }} placeholders from the template context end to end', function () {
    $service = $this->createMock(TranslationServiceInterface::class);
    $service->method('translate')->willReturn('Hello {{ name }}!');
    $resolver = $this->createMock(LanguageResolverInterface::class);
    $resolver->method('getCurrentLanguage')->willReturn('eng-GB');

    $runtime = new TranslationRuntime($service, $resolver, 'eng-GB');

    $twig = new Environment(new ArrayLoader([
        'greeting' => "{{ 'greeting'|l10n }}",
    ]));
    $twig->addExtension(new TranslationExtension());
    $twig->addRuntimeLoader(new class ($runtime) implements RuntimeLoaderInterface {
        public function __construct(private readonly TranslationRuntime $runtime)
        {
        }

        public function load(string $class): ?object
        {
            return $class === TranslationRuntime::class ? $this->runtime : null;
        }
    });

    expect($twig->render('greeting', ['name' => 'World']))->toBe('Hello World!');
});
