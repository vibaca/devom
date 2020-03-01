<?php


namespace Appto\Devotional\Domain\Devotional;

use Appto\Devotional\Domain\Devotional\Exception\InvalidTitleException;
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
