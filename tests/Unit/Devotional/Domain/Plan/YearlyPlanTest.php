<?php

namespace Appto\Tests\Unit\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Infrastructure\PHPUnit\Mother\UuidMother;
use Appto\Common\Infrastructure\PHPUnit\UnitTest;
use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Devotional\Domain\Plan\Exception\DayAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Devotional\Domain\Plan\PlanStatus;
use Appto\Devotional\Domain\Plan\YearlyPlan;

class YearlyPlanTest extends UnitTest
{
    public function testCreateYearlyPlanSuccess(): void
    {
        $plan = new YearlyPlan(
            new PlanId($this->faker->uuid),
            new Year($this->faker->year)
        );

        self::assertTrue($plan->dailyDevotionals()->isEmpty());
        self::assertEquals(PlanStatus::created(), $plan->status());
    }

    public function testAddDailyDevotionalSuccess(): void
    {
        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 2);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 3);

        self::assertEquals(3, \count($plan->dailyDevotionals()));
    }

    public function testAddDailyDevotionalFailWithRepeatedDay(): void
    {
        $this->expectException(DayAlreadyExistsException::class);

        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
    }

    public function testAddDailyDevotionalFailWithRepeatedDevotionalId(): void
    {
        $this->expectException(DevotionalIdAlreadyExistsException::class);

        $plan = YearlyPlanMother::random();
        $devotionalId = UuidMother::random(DevotionalId::class);
        $plan->addDailyDevotional($devotionalId, 1);
        $plan->addDailyDevotional($devotionalId, 2);
    }

    public function testAddDailyDevotionalFailWhenDayIsNotTheNextDay(): void
    {
        $this->expectException(InvalidDevotionalDayException::class);

        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 3);
    }

    public function testAddDailyDevotionalFailWhenDayIsNotTheFirstDay(): void
    {
        $this->expectException(InvalidDevotionalDayException::class);

        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 5);
    }
}
