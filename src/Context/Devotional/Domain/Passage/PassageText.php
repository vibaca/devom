<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Devotional\Domain\Passage\Exception\InvalidPassageTextException;
use Appto\Shared\Domain\StringValueObject;

class PassageText extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidPassageTextException($value);
        }
    }
}
