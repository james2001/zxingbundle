<?php

declare(strict_types=1);

namespace James2001\Bundle\ZxingBundle\Tests;

use James2001\Bundle\ZxingBundle\James2001ZxingBundle;
use James2001\Zxing;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class BundleExtensionTest extends TestCase
{
    public function testExtensionAlias(): void
    {
        $this->assertSame('james2001_zxing', (new James2001ZxingBundle())->getContainerExtension()?->getAlias());
    }

    public function testServiceIsRegisteredWithDefaults(): void
    {
        $container = $this->createContainer([]);
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertInstanceOf(Zxing::class, $zxing);
        $this->assertSame('', $zxing->getKey());
        $this->assertSame([], $zxing->getOptions());
    }

    public function testServiceUsesTheConfiguration(): void
    {
        $container = $this->createContainer([
            'key' => 'test;',
            'options' => ['--try_harder', '--possible_formats', 'QR_CODE'],
            'lib_bin_path' => '/opt/zxing',
        ]);
        $container->compile();

        $zxing = $container->get('james2001.zxing');
        $this->assertSame('test;', $zxing->getKey());
        $this->assertSame(['--try_harder', '--possible_formats', 'QR_CODE'], $zxing->getOptions());
        $this->assertSame('/opt/zxing', $zxing->getLibBinPath());
    }

    public function testOptionsCanBeAString(): void
    {
        $container = $this->createContainer(['options' => ' --try_harder  --pure_barcode ']);
        $container->compile();

        $this->assertSame(['--try_harder', '--pure_barcode'], $container->get('james2001.zxing')->getOptions());
    }

    public function testServiceCanBeAutowired(): void
    {
        $container = $this->createContainer([]);

        $this->assertTrue($container->hasAlias(Zxing::class));
        $this->assertSame('james2001.zxing', (string) $container->getAlias(Zxing::class));
    }

    /**
     * @param array<string, mixed> $config
     */
    private function createContainer(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.environment', 'test');
        $container->setParameter('kernel.build_dir', sys_get_temp_dir());
        $extension = (new James2001ZxingBundle())->getContainerExtension();
        $this->assertNotNull($extension);
        $extension->load([$config], $container);

        return $container;
    }
}
