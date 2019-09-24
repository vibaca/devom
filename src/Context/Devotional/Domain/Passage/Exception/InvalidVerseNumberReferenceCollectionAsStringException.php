<?php

namespace Appto\Devotional\Domain\Passage\Exception;

use Appto\Shared\Domain\Exception\DomainException;
use Throwable;

class InvalidVerseNumberReferenceCollectionAsStringException extends DomainException
{
    public function __construct(string $verseReference)
    {
        parent::__construct("Invalid verse number reference collection as string <{$verseReference}>");
    }
}
