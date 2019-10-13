<?php

namespace Appto\Bible\Domain\BibleReference;

use Appto\Shared\Domain\Number\NaturalNumber;

class VerseReference
{
    private $verseNumber;
    private $textIndex;

    public function __construct(NaturalNumber $verseNumber, NaturalNumber $textIndex)
    {
        $this->verseNumber = $verseNumber;
        $this->textIndex   = $textIndex;
    }

}
