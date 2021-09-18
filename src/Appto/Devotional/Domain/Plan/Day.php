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
}
