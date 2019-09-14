<?php

namespace Appto\Devotional\Domain\BibleReference;

use Appto\Devotional\Domain\BibleReference\Exception\InvalidVerseNumberException;
use Appto\Shared\Domain\Number\NaturalNumber;

class VerseNumber extends NaturalNumber
{
    protected function guard(int $value) : void
    {
        if($value <= 0){
            throw new InvalidVerseNumberException($value);
        }
    }
}
