<?php

namespace Appto\Tests\Unit\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Tests\Unit\Mother;

class YearlyPlanMother extends Mother
{
    public static function create(string $id, int $year) : YearlyPlan
    {
        return new YearlyPlan(new PlanId($id), new Year($year));
    }

    public static function random() : YearlyPlan
    {
        return self::create(self::faker()->uuid, self::faker()->numberBetween(1,365));
    }
}
