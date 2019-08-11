<?php

namespace Appto\Shared\Domain\Identity;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidUuidException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid Uuid <$value>");
    }
}
