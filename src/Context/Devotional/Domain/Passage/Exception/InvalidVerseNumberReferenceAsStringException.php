<?php

namespace Appto\Devotional\Domain\Passage\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidVerseNumberReferenceAsStringException extends DomainException
{
    public function __construct(string $verseReference)
    {
        parent::__construct('Invalid verse number reference as string <{$verseReference}>');
    }
}
