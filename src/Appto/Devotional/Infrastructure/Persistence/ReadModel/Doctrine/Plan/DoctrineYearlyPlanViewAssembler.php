<?php


namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;

class DoctrineYearlyPlanViewAssembler implements YearlyPlanViewAssembler
{

    public function assemble($yearlyPlan): YearlyPlanView
    {
        return new YearlyPlanView(
            $yearlyPlan->id,
            $yearlyPlan->year,
            $yearlyPlan->title,
            $yearlyPlan->coverphotourl ? $yearlyPlan->coverphotourl: null
        );
    }
}