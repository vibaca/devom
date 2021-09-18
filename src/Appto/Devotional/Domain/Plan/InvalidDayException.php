<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\Exception\InvalidArgumentException;

class InvalidDayException extends \DomainException implements InvalidArgumentException
{
    public function __construct(int $value)
    {
        parent::__construct(sprintf('Invalid Day <%d>', $value));
    }
}
