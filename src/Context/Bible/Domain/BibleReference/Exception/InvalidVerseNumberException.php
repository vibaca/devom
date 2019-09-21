<?php

namespace Appto\Bible\Domain\BibleReference\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidVerseNumberException extends DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid Verse Number <$value>");
    }
}
