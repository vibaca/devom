<?php

namespace Appto\Shared\Application\Command;

interface CommandHandler
{
    public function __invoke(Command $command): void;
}
