<?php

namespace Appto\Devotional\Domain\Passage\Exception;

use Appto\Shared\Domain\Exception\DomainException;
use Throwable;

class InvalidRangeOfVerseNumbersReferenceAsStringException extends DomainException
{
    public function __construct(string $verseReference)
    {
        parent::__construct("Invalid range of verse number reference as string <{$verseReference}>");
    }
}
