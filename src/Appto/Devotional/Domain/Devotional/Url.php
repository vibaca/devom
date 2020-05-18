<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\Nullable;
use Appto\Common\Domain\StringValueObject;
use Appto\Devotional\Domain\Devotional\Exception\InvalidUrlException;

class Url extends StringValueObject implements Nullable
{
    protected function guard(string $value) : void
    {
        if (preg_match('#^https?://#i', $value) != 1) {
            throw new InvalidUrlException($value);
        }
    }

    public function isNull(): bool
    {
        return null == $this->value;
    }
}
