<?php


namespace Appto\Shared\Domain\Identity;


use Ramsey\Uuid\Exception\InvalidUuidStringException;

class Uuid
{
    protected  $value;

    public function __construct(string $value)
    {
        $this->guard($value);
        $this->value = $value;
    }

    private function guard(string $value): void
    {
        if (! \Ramsey\Uuid\Uuid::isValid($value)){
            throw new InvalidUuidException($value);
        }
    }
}
