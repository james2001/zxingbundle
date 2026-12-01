<?php

declare(strict_types=1);

namespace James2001\Bundle\ZxingBundle\Tests\Functional;

use James2001\Zxing;

/**
 * A service of the application that asks for the reader through autowiring.
 */
class ZxingConsumer
{
    public function __construct(public readonly Zxing $zxing)
    {
    }
}
