<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use \Symfony\Bundle\FrameworkBundle\Test\TestContainer;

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

    $services->set('test.service_container', TestContainer::class)
        ->public()
        ->args([
            service('kernel'),
            'test.private_services_locator',
            [],
            [],
            abstract_arg('the services to keep a copy of before each reset'),
            abstract_arg('the methods to call at the end of each test'),
        ]);

    $services->set('test.private_services_locator', \Symfony\Component\DependencyInjection\ServiceLocator::class)
        ->public()
        ->args([abstract_arg('callable collection')]);
};
