<?php

namespace Appto\Devotional\Domain\Plan;

interface YearlyPlanRepository
{
    public function save(YearlyPlan $yearlyPlan): void;
    public function get(string $planId): YearlyPlan;
}