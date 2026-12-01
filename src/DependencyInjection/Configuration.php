<?php

namespace James2001\Bundle\ZxingBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('james2001_zxing');
        $treeBuilder->getRootNode()
            ->children()
                ->scalarNode('key')
                    ->info('Only keep the codes starting with this prefix (the prefix is removed from the result).')
                    ->defaultValue('')
                ->end()
                ->scalarNode('options')
                    ->info('Extra ZXing command line options, e.g. "--try_harder". Never put user input here.')
                    ->defaultValue('')
                ->end()
                ->scalarNode('lib_bin_path')
                    ->info('Directory holding the ZXing jars. Defaults to the jars shipped with james2001/zxing.')
                    ->defaultValue('')
                ->end()
            ->end();

        return $treeBuilder;
    }
}
