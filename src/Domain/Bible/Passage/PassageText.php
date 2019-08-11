<?php

namespace Appto\Domain\Bible\Passage;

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
