<?php

namespace Appto\Devotional\Domain\Passage;

class Passage
{
    private $reference;
    private $text;

    private $verseNumberReference;
    private $rangeOfVerseNumbersReference;

    public function __construct(PassageReference $reference, PassageText $text)
    {
        $this->reference = $reference;
        $this->text = $text;
    }

    public function reference() : PassageReference
    {
        return $this->reference;
    }

    public function text() : PassageText
    {
        return $this->text;
    }
}
