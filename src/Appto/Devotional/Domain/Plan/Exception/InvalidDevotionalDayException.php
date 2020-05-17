<?php

namespace Appto\Devotional\Domain\Plan\Exception;

use Appto\Common\Domain\DateTime\YearlyDay;

class InvalidDevotionalDayException extends \DomainException
{
    public function __construct(YearlyDay $day)
    {
        parent::__construct("Does not valid day <{$day->value()}>");
    }
}
