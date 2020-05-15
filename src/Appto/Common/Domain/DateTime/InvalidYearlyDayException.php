<?php

namespace Appto\Common\Domain\DateTime;

class InvalidYearlyDayException extends \DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid yearly day <$value>");
    }
}
