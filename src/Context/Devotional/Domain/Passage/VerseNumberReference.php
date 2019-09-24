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
        try {
            return new self(new VerseNumber($verseReference));
        } catch (\Exception $exception) {
            throw new InvalidVerseNumberReferenceAsStringException($verseReference);
        }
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
