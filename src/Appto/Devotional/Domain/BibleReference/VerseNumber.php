<?php

namespace Appto\Devotional\Domain\BibleReference;

use Appto\Devotional\Domain\BibleReference\Exception\InvalidVerseNumberException;
use Appto\Shared\Domain\IntegerValueObject;

class VerseNumber extends IntegerValueObject
{
    protected function guard(int $value) : void
    {
        if($value <= 0){
            throw new InvalidVerseNumberException($value);
        }
    }

    //Check if "null" was hydrated by Doctrine
    public function __isset($property){
        return null != $this->$property;
    }
}
