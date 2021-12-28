<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\View\Plan\SummaryPlanView;
use Appto\Devotional\View\Plan\SummaryPlanViewAssembler;

class DoctrineSummaryPlanViewAssembler implements SummaryPlanViewAssembler
{
    public function assemble(YearlyPlan $yearlyPlan, int $numDailyDevotionals): SummaryPlanView
    {
        return new SummaryPlanView(
            $yearlyPlan->id()->toString(),
            $yearlyPlan->title()->toString(),
            $yearlyPlan->description(),
            $yearlyPlan->authorId()->toString(),
            $yearlyPlan->publisherId()->toString(),
            $yearlyPlan->topicId()->toString(),
            $yearlyPlan->coverPhotoUrl() ? $yearlyPlan->coverPhotoUrl()->toString() : null,
            $yearlyPlan->status()->value(),
            $numDailyDevotionals
        );
    }
}
