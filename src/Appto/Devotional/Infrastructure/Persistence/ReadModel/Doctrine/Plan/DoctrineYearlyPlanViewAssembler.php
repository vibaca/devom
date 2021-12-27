<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;

class DoctrineYearlyPlanViewAssembler implements YearlyPlanViewAssembler
{
    public function assemble(YearlyPlan $yearlyPlan): YearlyPlanView
    {
        return new YearlyPlanView(
            $yearlyPlan->id()->toString(),
            $yearlyPlan->title()->toString(),
            $yearlyPlan->description(),
            $yearlyPlan->authorId()->toString(),
            $yearlyPlan->publisherId()->toString(),
            $yearlyPlan->topicId()->toString(),
            $yearlyPlan->coverPhotoUrl() ? $yearlyPlan->coverPhotoUrl()->toString() : null,
            $yearlyPlan->status()->value()
        );
    }
}
