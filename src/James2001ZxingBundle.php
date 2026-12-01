<?php

declare(strict_types=1);

namespace James2001\Bundle\ZxingBundle;

use James2001\Zxing;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class James2001ZxingBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()
            ->children()
                ->scalarNode('key')
                    ->info('Only keep the codes starting with this prefix (the prefix is removed from the result).')
                    ->defaultValue('')
                ->end()
                ->arrayNode('options')
                    ->info('Extra ZXing command line options, e.g. ["--try_harder"] or "--try_harder". Never put user input here.')
                    ->beforeNormalization()
                        ->ifString()
                        ->then(static fn (string $options): array => preg_split('/\s+/', trim($options), -1, \PREG_SPLIT_NO_EMPTY) ?: [])
                    ->end()
                    ->scalarPrototype()->end()
                ->end()
                ->scalarNode('lib_bin_path')
                    ->info('Directory holding the ZXing jars. Defaults to the jars shipped with james2001/zxing.')
                    ->defaultValue('')
                ->end()
            ->end();
    }

    /**
     * @param array{key: string, options: list<string>, lib_bin_path: string} $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->register('james2001.zxing', Zxing::class)
            ->setArguments([(string) $config['key'], array_map('strval', $config['options']), (string) $config['lib_bin_path']])
            ->setPublic(true);
        $builder->setAlias(Zxing::class, 'james2001.zxing')
            ->setPublic(false);
    }
}
