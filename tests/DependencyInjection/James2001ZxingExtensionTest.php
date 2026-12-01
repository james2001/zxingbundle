<?php

namespace James2001\Bundle\ZxingBundle\Tests\DependencyInjection;

use James2001\Bundle\ZxingBundle\DependencyInjection\James2001ZxingExtension;
use James2001\Zxing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class James2001ZxingExtensionTest extends TestCase
{
    public function testServiceIsRegisteredWithDefaults(): void
    {
        $container = $this->createContainer([]);
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertInstanceOf(Zxing::class, $zxing);
        $this->assertSame('', $zxing->getKey());
        $this->assertSame('', $zxing->getOptions());
    }

    public function testServiceUsesTheConfiguration(): void
    {
        $container = $this->createContainer([
            'key' => 'test;',
            'options' => '--try_harder',
            'lib_bin_path' => '/opt/zxing',
        ]);
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertSame('test;', $zxing->getKey());
        $this->assertSame('--try_harder', $zxing->getOptions());
        $this->assertSame('/opt/zxing', $zxing->getLibBinPath());
    }

    public function testServiceCanBeAutowired(): void
    {
        $container = $this->createContainer([]);

        $this->assertTrue($container->hasAlias(Zxing::class));
        $this->assertSame('james2001.zxing', (string) $container->getAlias(Zxing::class));
    }

    private function createContainer(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder();
        (new James2001ZxingExtension())->load([$config], $container);

        return $container;
    }
}
