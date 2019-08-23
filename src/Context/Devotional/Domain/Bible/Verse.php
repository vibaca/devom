<?php

namespace Appto\Devotional\Domain\Bible;

class Verse
{
    private $number;
    private $text;

    public function __construct(VerseNumber $number, VerseText $text)
    {
        $this->number = $number;
        $this->text = $text;
    }

    public function number() : VerseNumber
    {
        return $this->number;
    }

    public function text() : VerseText
    {
        return $this->text;
    }
}
