<?php

namespace Appto\Devotional\Domain\Passage\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidBibleReferenceException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid Bible Reference <$value>");
    }
}
