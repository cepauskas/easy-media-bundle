<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure();

    $services->set('easy_media.controller', \Adeliom\EasyMediaBundle\Controller\MediaController::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'))
        ->tag('controller.service_arguments');
    $services->alias(\Adeliom\EasyMediaBundle\Controller\MediaController::class, 'easy_media.controller')->public();

    $services->set('easy_media.manager', \Adeliom\EasyMediaBundle\Service\EasyMediaManager::class)
        ->public()
        ->arg('$filesystem', service('easy_media.storage'))
        ->arg('$helper', service('easy_media.helper'))
        ->arg('$em', service('doctrine.orm.entity_manager'))
        ->arg('$parameters', service('parameter_bag'))
        ->arg('$translator', service('translator'));
    $services->alias(\Adeliom\EasyMediaBundle\Service\EasyMediaManager::class, 'easy_media.manager')->public();

    $services->set('easy_media.helper', \Adeliom\EasyMediaBundle\Service\EasyMediaHelper::class)
        ->public()
        ->arg('$parameters', service('parameter_bag'))
        ->arg('$em', service('doctrine.orm.entity_manager'));
    $services->alias(\Adeliom\EasyMediaBundle\Service\EasyMediaHelper::class, 'easy_media.manager')->public();

    $services->set('easy_media.form.media', \Adeliom\EasyMediaBundle\Form\EasyMediaType::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'));

    $services->set('easy_media.event_listener.doctrine_mapping_listener', \Adeliom\EasyMediaBundle\EventListener\DoctrineMappingListener::class)
        ->public()
        ->tag('doctrine.event_listener', ['event' => 'loadClassMetadata'])
        ->args(['%easy_media.media_entity%', '%easy_media.folder_entity%']);

    $services->set('easy_media.twig.easy_media_extension', \Adeliom\EasyMediaBundle\Twig\EasyMediaExtension::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'))
        ->tag('twig.extension');

    $services->set('easy_media.twig.easy_media_runtime', \Adeliom\EasyMediaBundle\Twig\EasyMediaRuntime::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'))
        ->arg('$twig', service('twig'))
        ->arg('$filterManager', service('liip_imagine.filter.manager'))
        ->tag('twig.runtime');

    $services->set('easy_media.imagine.data.loader', \Adeliom\EasyMediaBundle\Imagine\Data\EasyMediaDataLoader::class)
        ->public()
        ->tag('liip_imagine.binary.loader', ['loader' => 'easy_media_data_loader'])
        ->args([service('easy_media.storage'), service('liip_imagine.extension_guesser')]);

    $services->set('easy_media.event_listener.folder', \Adeliom\EasyMediaBundle\EventListener\FolderSubscriber::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'))
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);

    $services->set('easy_media.event_listener.media', \Adeliom\EasyMediaBundle\EventListener\MediaSubscriber::class)
        ->public()
        ->arg('$manager', service('easy_media.manager'))
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);
};
