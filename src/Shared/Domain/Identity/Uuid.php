<?php


namespace Appto\Shared\Domain\Identity;


use Appto\Shared\Domain\StringValueObject;
use Ramsey\Uuid\Exception\InvalidUuidStringException;

class Uuid extends StringValueObject
{
    protected $value;

    protected function guard(string $value) : void
    {
        if (!\Ramsey\Uuid\Uuid::isValid($value)) {
            throw new InvalidUuidException($value);
        }
    }
}
