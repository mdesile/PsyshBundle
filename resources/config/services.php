<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

return static function (ContainerConfigurator $container) {
    $services = $container->services();
    $parameters = $container->parameters();

    $services->set(\Psy\Configuration::class)
        ->call('setHistoryFile', ['%kernel.cache_dir%/psysh_history']);

    $services->set('psysh.shell', \Psy\Shell::class)
        ->args([service(\Psy\Configuration::class)]);

    $services->set('psysh.command.shell_command', \Fidry\PsyshBundle\Command\PsyshCommand::class)
        ->public()
        ->args([service('psysh.shell')])
        ->tag('console.command', ['command' => 'psysh']);

    $services->set('psysh.facade', \Fidry\PsyshBundle\PsyshFacade::class)
        ->public()
        ->call('setShellInitializer', [service_closure('psysh.shell')]);

    $services->set('test.service_container', \Symfony\Bundle\FrameworkBundle\Test\TestContainer::class)
        ->public()
        ->args([
            service('kernel'),
            'test.private_services_locator',
        ]);

    $services->set('test.private_services_locator', \Symfony\Component\DependencyInjection\ServiceLocator::class)
        ->public()
        ->args([[]]);
};
