<?php

namespace Appto\Devotional\Domain\Bible;

use Appto\Devotional\Domain\Bible\Exception\InvalidVerseNumberException;
use Appto\Devotional\Domain\Passage\VerseReference;
use Appto\Shared\Domain\Number\NaturalNumber;

class VerseNumber extends NaturalNumber implements VerseReference
{
    protected function guard(int $value) : void
    {
        if($value <= 0){
            throw new InvalidVerseNumberException($value);
        }
    }

    public function __toString() : string
    {
        return (string)$this->value();
    }
}
