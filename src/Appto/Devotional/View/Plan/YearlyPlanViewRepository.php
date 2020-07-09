<?php

namespace Appto\Devotional\View\Plan;

interface YearlyPlanViewRepository
{
    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId): array;

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotional(string $planId, string $devotionalId): array;

    /**
     * @return YearlyPlanView[]
     */
    public function findByFilter(Filter $filter): array;
}
