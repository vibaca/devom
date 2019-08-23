<?php

namespace Appto\Tests\Unit;

use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;

abstract class Mock
{
//    protected $mockBuilder;
//
//    public function __construct(MockBuilder $mockBuilder)
//    {
//        $this->mockBuilder = $mockBuilder;
//    }

    public abstract function mock(): MockObject;
}
