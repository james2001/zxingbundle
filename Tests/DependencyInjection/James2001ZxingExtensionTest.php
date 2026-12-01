<?php

namespace James2001\Bundle\ZxingBundle\Tests\DependencyInjection;

use James2001\Bundle\ZxingBundle\DependencyInjection\James2001ZxingExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class James2001ZxingExtensionTest extends TestCase
{
    public function testServiceIsRegistered()
    {
        $container = $this->createContainer();
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertInstanceOf('James2001\Zxing', $zxing);
        $this->assertSame($zxing, $container->get('James2001\Zxing'));
        $this->assertSame('', $zxing->getKey());
    }

    public function testParametersCanBeOverridden()
    {
        $container = $this->createContainer();
        $container->setParameter('james2001_zxing.key', 'test;');
        $container->setParameter('james2001_zxing.options', '--try_harder');
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertSame('test;', $zxing->getKey());
        $this->assertSame('--try_harder', $zxing->getOptions());
    }

    private function createContainer()
    {
        $container = new ContainerBuilder();
        $extension = new James2001ZxingExtension();
        $extension->load(array(array()), $container);

        return $container;
    }
}
