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
        $view = new YearlyPlanView(
            (string)$yearlyPlan->id(),
            (string)$yearlyPlan->title(),
            $yearlyPlan->description(),
            (string)$yearlyPlan->authorId(),
            (string)$yearlyPlan->publisherId(),
            (string)$yearlyPlan->topicId(),
            $yearlyPlan->coverPhotoUrl() ? (string)$yearlyPlan->coverPhotoUrl() : null
        );

        return $view;
    }
}
