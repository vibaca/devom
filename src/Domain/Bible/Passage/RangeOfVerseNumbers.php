<?php

namespace Appto\Domain\Bible\Passage;

class RangeOfVerseNumbers implements VerseReference
{
    private $from;
    private $to;

    public function __construct(VerseNumber $from, VerseNumber $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function from() : VerseNumber
    {
        return $this->from;
    }

    public function to() : VerseNumber
    {
        return $this->to;
    }

    public function __toString() : string
    {
        return $this->from .' - ' . $this->to;
    }
}
