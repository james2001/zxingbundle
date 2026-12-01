<?php

declare(strict_types=1);

namespace James2001\Bundle\ZxingBundle\Tests\Functional;

use James2001\Bundle\ZxingBundle\James2001ZxingBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Kernel;

class TestKernel extends Kernel
{
    public function registerBundles(): iterable
    {
        return [new FrameworkBundle(), new James2001ZxingBundle()];
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(function (ContainerBuilder $container): void {
            $container->loadFromExtension('framework', ['secret' => 'test', 'test' => true]);
            $container->loadFromExtension('james2001_zxing', []);
            $container->register(ZxingConsumer::class)->setAutowired(true)->setPublic(true);
        });
    }

    public function getProjectDir(): string
    {
        return __DIR__;
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir().'/james2001_zxingbundle/'.$this->environment.'/cache';
    }

    public function getLogDir(): string
    {
        return sys_get_temp_dir().'/james2001_zxingbundle/'.$this->environment.'/log';
    }
}
