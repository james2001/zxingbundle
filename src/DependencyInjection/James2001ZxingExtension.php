<?php

namespace James2001\Bundle\ZxingBundle\DependencyInjection;

use James2001\Zxing;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

class James2001ZxingExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration(), $configs);

        $container->register('james2001.zxing', Zxing::class)
            ->setArguments([(string) $config['key'], (string) $config['options'], (string) $config['lib_bin_path']])
            ->setPublic(true);
        $container->setAlias(Zxing::class, 'james2001.zxing')
            ->setPublic(false);
    }
}
