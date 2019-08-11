<?php


namespace Appto\Shared\Domain\Number;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidNaturalNumberException extends DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid Natural Number <$value>");
    }
}
