<?php

namespace Appto\Shared\Domain\Entry;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidTitleException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid Title <$value>");
    }
}
