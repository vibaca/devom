<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Devotional\Domain\Devotional\Exception\InvalidContentException;
use Appto\Shared\Domain\StringValueObject;

class Content extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidContentException($value);
        }
    }
}
