<?php

namespace Appto\Devotional\Domain\Bible\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidVerseTextException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid verse text <$value>");
    }
}
