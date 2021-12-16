<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\IntegerValueObject;

class Day extends IntegerValueObject
{
    protected function guard(int $value): void
    {
        if ($value < 1) {
            throw new InvalidDayException($value);
        }
    }

    public function add(int $days): Day
    {
        return new Day($this->value + $days);
    }

    public function decrement(): Day
    {
        return new Day($this->value - 1);
    }
}
