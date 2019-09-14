<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Bible\Domain\Bible\VerseNumber;

class RangeOfVerseNumbers implements VerseReference
{
    private $from;
    private $to;

    public function __construct(VerseNumberReference $from, VerseNumberReference $to)
    {
        $this->from = $from;
        $this->to = $to;
    }

    public function from() : VerseNumberReference
    {
        return $this->from;
    }

    public function to() : VerseNumberReference
    {
        return $this->to;
    }

    public function __toString() : string
    {
        return $this->from .' - ' . $this->to;
    }
}
