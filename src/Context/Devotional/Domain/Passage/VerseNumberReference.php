<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Devotional\Domain\BibleReference\VerseNumber;

class VerseNumberReference implements VerseReference
{
    private $verseNumber;

    public function __construct(VerseNumber $verseNumber)
    {
        $this->verseNumber = $verseNumber;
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
