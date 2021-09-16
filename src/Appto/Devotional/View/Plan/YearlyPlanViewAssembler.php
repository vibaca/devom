<?php

namespace Appto\Devotional\View\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;

interface YearlyPlanViewAssembler
{
    public function assemble(YearlyPlan $yearlyPlan): YearlyPlanView;
}
