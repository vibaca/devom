<?php

namespace Appto\Bible\Domain\Bible\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidBookTextException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid book text <$value>");
    }
}
