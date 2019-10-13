<?php

namespace Appto\Bible\Domain\Bible;

use Appto\Bible\Domain\Bible\Exception\InvalidBookTextException;
use Appto\Shared\Domain\StringValueObject;

class BookText extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidBookTextException($value);
        }
    }
}
