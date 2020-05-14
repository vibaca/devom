<?php


namespace Appto\Devotional\Domain\Devotional;

use Appto\Devotional\Domain\Devotional\Exception\InvalidUrlException;
use Appto\Shared\Domain\StringValueObject;

class Url extends StringValueObject
{
    protected function guard(string $value) : void
    {
        if (empty($value)){
                throw new InvalidUrlException($value);
        }
        else{
            if (preg_match('#^https?://#i', $value) != 1) {
                throw new InvalidUrlException($value);
            }
        }
    }
}
