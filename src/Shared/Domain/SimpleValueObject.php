<?php

namespace Appto\Shared\Domain;

abstract class SimpleValueObject
{
    protected $value;

    public function __construct($value)
    {
        $this->guard($value);
        $this->value = $value;
    }

    public abstract function guard($value);
}
