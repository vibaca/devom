<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan\Exception;

use Appto\Devotional\Domain\Plan\Day;

class InvalidDevotionalDayException extends \DomainException
{
    public function __construct(Day $day)
    {
        parent::__construct(sprintf('Does not valid day <%s>', $day->value()));
    }
}
