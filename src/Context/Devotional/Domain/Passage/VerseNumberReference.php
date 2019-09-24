<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Devotional\Domain\Passage\Exception\InvalidVerseNumberReferenceAsStringException;

class VerseNumberReference implements VerseReference
{
    private $verseNumber;

    public function __construct(VerseNumber $verseNumber)
    {
        $this->verseNumber = $verseNumber;
    }

    public static function fromString(string $verseReference) : VerseReference
    {
        if (is_numeric($verseReference)) {
            return new self(new VerseNumber((int)$verseReference));
        }
        
        throw new InvalidVerseNumberReferenceAsStringException($verseReference);
    }

    public function __toString() : string
    {
        return (string)$this->verseNumber->value();
    }

    public function verseNumber() : VerseNumber
    {
        return $this->verseNumber;
    }
}
