<?php

namespace James2001\Bundle\ZxingBundle\Tests\Functional;

use James2001\Zxing;

/**
 * A service of the application that asks for the reader through autowiring.
 */
class ZxingConsumer
{
    public $zxing;

    public function __construct(Zxing $zxing)
    {
        $this->zxing = $zxing;
    }
}
