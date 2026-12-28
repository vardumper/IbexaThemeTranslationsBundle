<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class IbexaThemeTranslationsBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->prependExtensionConfig('twig', [
            'paths' => [
                $this->getPath() . '/src/Resources/views' => 'IbexaThemeTranslations',
            ],
        ]);
    }
}
