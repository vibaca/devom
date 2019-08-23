<?php

namespace Appto\Devotional\Domain\Bible;

use Appto\Devotional\Domain\Bible\Exception\InvalidVerseTextException;
use Appto\Shared\Domain\StringValueObject;

class VerseText extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidVerseTextException($value);
        }
    }
}
