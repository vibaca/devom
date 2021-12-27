<?php

namespace Test\Unit\Appto\Devotional\Domain\Plan;

use Appto\Common\Infrastructure\PHPUnit\Mother\UuidMother;
use Appto\Common\Infrastructure\PHPUnit\UnitTest;
use Appto\Devotional\Domain\Plan\CannotPublishPlanException;
use Appto\Devotional\Domain\Plan\CannotUnpublishPlanException;
use Appto\Devotional\Domain\Plan\DailyDevotionalNotFoundException;
use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Appto\Devotional\Domain\Plan\PlanStatus;

class YearlyPlanTest extends UnitTest
{
    public function testCreateYearlyPlanSuccess(): void
    {
        $plan = YearlyPlanMother::random();

        self::assertEmpty($plan->dailyDevotionals());
        self::assertEquals(PlanStatus::created(), $plan->status());
    }

    public function testPublish(): void
    {
        $plan = YearlyPlanMother::random();
        $plan->publish();
        self::assertEquals(PlanStatus::published(), $plan->status());
    }

    public function testFailsPublishPublishedPlan(): void
    {
        $this->expectException(CannotPublishPlanException::class);

        $plan = YearlyPlanMother::random();
        $plan->publish();
        $plan->publish();
    }

    public function testUnpublish(): void
    {
        $plan = YearlyPlanMother::random();
        $plan->publish();
        $plan->unpublish();
        self::assertEquals(PlanStatus::unpublished(), $plan->status());
    }

    public function testFailsUnpublishANonPublishedPlan(): void
    {
        $this->expectException(CannotUnpublishPlanException::class);

        $plan = YearlyPlanMother::random();
        $plan->unpublish();
    }

    public function testAddDailyDevotionalSuccess(): void
    {
        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 2);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class));

        self::assertEquals(3, \count($plan->dailyDevotionals()));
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

    public function testSuccessfullyRemoveTheLastDailyDevotional(): void
    {
        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 2);
        $devotionalId = UuidMother::random(DevotionalId::class);
        $plan->addDailyDevotional($devotionalId, 3);
        $plan->removeDailyDevotional($devotionalId);

        self::assertEquals(2, \count($plan->dailyDevotionals()));
    }

    public function testSuccessfullyRemoveTheFirstDevotional(): void
    {
        $plan = YearlyPlanMother::random();
        $devotionalId = UuidMother::random(DevotionalId::class);
        $plan->addDailyDevotional($devotionalId, 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 2);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 3);

        $plan->removeDailyDevotional($devotionalId);

        self::assertNull($plan->dailyDevotional($devotionalId));
        self::assertEquals(2, \count($plan->dailyDevotionals()));
        $dailyDevotionals = $plan->dailyDevotionals();
        self::assertEquals(1, array_shift($dailyDevotionals)->day()->value());
    }

    public function testFailsRemoveANonExistingDailyDevotional(): void
    {
        $this->expectException(DailyDevotionalNotFoundException::class);

        $plan = YearlyPlanMother::random();
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 1);
        $plan->addDailyDevotional(UuidMother::random(DevotionalId::class), 2);
        $nonExistingDevotionalId = UuidMother::random(DevotionalId::class);


        $plan->removeDailyDevotional($nonExistingDevotionalId);
    }
}
