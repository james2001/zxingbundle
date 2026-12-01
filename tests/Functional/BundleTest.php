<?php

declare(strict_types=1);

namespace James2001\Bundle\ZxingBundle\Tests\Functional;

use James2001\Zxing;
use PHPUnit\Framework\TestCase;

class BundleTest extends TestCase
{
    public function testBundleBootsInASymfonyApplication(): void
    {
        $kernel = new TestKernel('test', true);
        $kernel->boot();

        $container = $kernel->getContainer();

        $this->assertInstanceOf(Zxing::class, $container->get('james2001.zxing'));
        $this->assertSame($container->get('james2001.zxing'), $container->get(ZxingConsumer::class)->zxing);

        $kernel->shutdown();
    }
}
