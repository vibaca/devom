<?php

namespace Appto\Devotional\Domain\Plan\Exception;

use Appto\Common\Domain\DateTime\YearlyDay;

class DayAlreadyExistsException extends \DomainException
{
    public function __construct(YearlyDay $day)
    {
        parent::__construct("Day already exists <{$day->value()}>");
    }
}
