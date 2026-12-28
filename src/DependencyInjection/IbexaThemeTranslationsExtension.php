<?php

declare(strict_types=1);

namespace vardumper\IbexaThemeTranslationsBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

final class IbexaThemeTranslationsExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('ibexa_theme_translations.cache_dir', $config['cache_dir']);
        $container->setParameter('ibexa_theme_translations.default_language', $config['default_language']);
        $container->setParameter('ibexa_theme_translations.redis.enabled', $config['redis']['enabled']);
        $container->setParameter('ibexa_theme_translations.redis.prefix', $config['redis']['prefix']);

        $loader = new YamlFileLoader($container, new FileLocator(\dirname(__DIR__) . '/Resources/config'));
        $loader->load('services.yaml');

        // The DeepL client implements an interface from ibexa/automated-translation,
        // which has no Ibexa 6.0 release yet; drop its service when absent.
        if (!\interface_exists('Ibexa\\Contracts\\AutomatedTranslation\\Client\\ClientInterface')) {
            $container->removeDefinition('vardumper\\IbexaThemeTranslationsBundle\\Client\\Deepl');
        }

        // The Redis tier needs a Redis adapter in the host app; only register it when enabled.
        if ($config['redis']['enabled']) {
            $loader->load('services.redis.yaml');
        }
    }
}
