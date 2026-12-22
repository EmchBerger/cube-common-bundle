<?php

namespace CubeTools\CubeCommonBundle;

use CubeTools\CubeCommonBundle\Security\VersatileFormLoginLdapFactory;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class CubeToolsCubeCommonBundle extends Bundle
{
    public function build(ContainerBuilder $container)
    {
        parent::build($container);

        $extension = $container->getExtension('security');
        $extension->addSecurityListenerFactory(new VersatileFormLoginLdapFactory());
    }

}
