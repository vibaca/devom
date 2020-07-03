<?php

namespace Appto\Devotional\View\Plan;

interface YearlyPlanViewRepository
{
    public function get(string $planId): YearlyPlanView;

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId): array;

    public function dailyDevotionalsByDevotionalId(string $devotionalId): bool;
}
