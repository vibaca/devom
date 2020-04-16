<?php


namespace Appto\Taxonomy\Domain\Category;

use Appto\Taxonomy\Domain\Category\Exception\InvalidTitleException;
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