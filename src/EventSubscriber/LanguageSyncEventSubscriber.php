<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\EventSubscriber;

use Doctrine\ORM\EntityManagerInterface;
use Ibexa\Contracts\Core\Repository\Events\Language\CreateLanguageEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use vardumper\IbexaThemeTranslationsBundle\Entity\Translation;
use vardumper\IbexaThemeTranslationsBundle\Repository\TranslationRepository;

final class LanguageSyncEventSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly TranslationRepository $translationRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            CreateLanguageEvent::class => 'onLanguageCreate',
        ];
    }

    public function onLanguageCreate(CreateLanguageEvent $event): void
    {
        $languageCode = $event->getLanguage()->languageCode;
        $keys = $this->translationRepository->findAllUniqueKeys();

        foreach ($keys as $key) {
            $this->entityManager->persist(Translation::create($languageCode, $key));
        }

        // Single flush; cache invalidation is batched per language in postFlush.
        $this->entityManager->flush();
    }
}
