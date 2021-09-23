<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan\Exception;

use Appto\Devotional\Domain\Plan\Day;

class InvalidDevotionalDayException extends \DomainException
{
    public function __construct(Day $day, Day $want)
    {
        parent::__construct(
            sprintf('Invalid day <%d>, expecting <%d>', $day->value(), $want->value())
        );
    }
}
