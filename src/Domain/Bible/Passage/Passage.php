<?php

namespace Appto\Domain\Bible\Passage;

class Passage
{
    private $reference;
    private $text;

    public function __construct(BibleReference $reference, PassageText $text)
    {
        $this->reference = $reference;
        $this->text = $text;
    }

    public function reference() : BibleReference
    {
        return $this->reference;
    }

    public function text() : PassageText
    {
        return $this->text;
    }
}
