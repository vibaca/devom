<?php

namespace Appto\Shared\Application\Command;

abstract class AbstractCommandHandler implements CommandHandler
{
    public function __invoke(Command $command) : void
    {
        $this->handle($command);
    }

    public abstract function handle(Command $command) : void;
}
