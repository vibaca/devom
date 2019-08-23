<?php

namespace Appto\Shared\Domain\Number;

class NaturalNumber
{
    protected $value;

    public function __construct(int $value)
    {
        $this->guard($value);
        $this->value = $value;
    }

    public function value() : int
    {
        return $this->value;
    }

    protected function guard(int $value) : void
    {
        if($value < 0){
            throw new InvalidNaturalNumberException($value);
        }
    }

}
