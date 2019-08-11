<?php


namespace Appto\Shared\Domain\Entry;

use Appto\Shared\Domain\StringValueObject;

class Title extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidTitleException($value);
        }
    }
}
