<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

interface UniquePlanValidator
{
    public function validate(YearlyPlan $yearlyPlan): void;
}
