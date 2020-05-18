<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\StringValueObject;
use Appto\Devotional\Domain\Devotional\Exception\InvalidContentException;

class Content extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
            throw new InvalidContentException($value);
        }
    }
}
