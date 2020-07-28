<?php

namespace Appto\Devotional\View\Plan;

interface YearlyPlanViewRepository
{
    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId): array;

    public function dailyDevotional(string $planId, string $devotionalId): DailyDevotionalView;

    /**
     * @return YearlyPlanView[]
     */
    public function findByFilter(Filter $filter): array;

    public function yearlyPlan(string $id): YearlyPlanView;
}
