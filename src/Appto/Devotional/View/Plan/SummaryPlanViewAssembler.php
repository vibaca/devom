<?php

namespace Appto\Devotional\View\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;

interface SummaryPlanViewAssembler
{
    public function assemble(YearlyPlan $yearlyPlan, int $numDailyDevotionals): SummaryPlanView;
}
