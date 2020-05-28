<?php

namespace Appto\Devotional\View\Plan;

interface YearlyPlanViewRepository
{
    public function get(string $planId): YearlyPlanView;
}
