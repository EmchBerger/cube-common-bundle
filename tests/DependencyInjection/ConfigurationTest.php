<?php

namespace Tests\CubeTools\CubeCommonBundle\DependencyInjection;

use CubeTools\CubeCommonBundle\DependencyInjection\Configuration;
use PHPUnit\Framework\TestCase;

class ConfigurationTest extends TestCase
{
    public function testConfigTreeBuilderHasNamedRootWithoutDeprecation()
    {
        $deprecations = array();
        set_error_handler(function ($severity, $message) use (&$deprecations) {
            if (E_USER_DEPRECATED === $severity) {
                $deprecations[] = $message;

                return true;
            }

            return false;
        }, E_USER_DEPRECATED);

        try {
            $treeBuilder = (new Configuration())->getConfigTreeBuilder();
            $rootName = $treeBuilder->buildTree()->getName();
        } finally {
            restore_error_handler();
        }

        $this->assertSame('cubetools_cube_common', $rootName);
        $this->assertSame(array(), $deprecations);
    }
}