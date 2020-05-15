<?php

namespace Appto\Common\Domain\DateTime;

class InvalidYearException extends \DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid year <$value>");
    }
}
