<?php

namespace Appto\Tests\Unit;

use Appto\Shared\Application\Command\Command;

abstract class HandlerUnitTest extends UnitTest
{
    protected $handler;

    protected function handle(Command $command): void
    {
        $this->handler->handle($command);
    }
}
