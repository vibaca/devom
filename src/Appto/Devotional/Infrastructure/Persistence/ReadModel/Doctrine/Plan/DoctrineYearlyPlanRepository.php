<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\PlanNotFoundException;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\SummaryPlanView;
use Appto\Devotional\View\Plan\SummaryPlanViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\DailyDevotionalViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity\DoctrineYearlyPlanViewRepository;

class DoctrineYearlyPlanRepository implements YearlyPlanViewRepository
{
    private $repository;
    private $yearlyPlanViewAssembler;
    private $dailyDevotionalViewAssembler;
    private $summaryPlanViewAssembler;

    public function __construct(
        DoctrineYearlyPlanViewRepository $doctrineRepository,
        YearlyPlanViewAssembler $yearlyPlanViewAssembler,
        DailyDevotionalViewAssembler $dailyDevotionalViewAssembler,
        SummaryPlanViewAssembler $summaryPlanViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->yearlyPlanViewAssembler = $yearlyPlanViewAssembler;
        $this->dailyDevotionalViewAssembler = $dailyDevotionalViewAssembler;
        $this->summaryPlanViewAssembler = $summaryPlanViewAssembler;
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId): array
    {
        $dailyDevotionals = $this->repository->getDailyDevotionals($planId);

        return array_map(
            fn(\stdClass $dailyDevotional) => $this->dailyDevotionalViewAssembler->assemble($dailyDevotional),
            $dailyDevotionals
        );
    }

    public function dailyDevotional(string $planId, string $devotionalId): ?DailyDevotionalView
    {
        $dailyDevotional = $this->repository->findDailyDevotional($planId, $devotionalId);

        return $dailyDevotional ? $this->dailyDevotionalViewAssembler->assemble($dailyDevotional) : $dailyDevotional;
    }

    public function find(string $id): ?YearlyPlanView
    {
        $yearlyPlan = $this->repository->find($id);
        return $yearlyPlan ? $this->yearlyPlanViewAssembler->assemble($yearlyPlan) : $yearlyPlan;
    }

    public function get(string $id): YearlyPlanView
    {
        $yearlyPlan = $this->find($id);
        if (!$yearlyPlan) {
            throw new PlanNotFoundException($id);
        }
        return $yearlyPlan;
    }

    /**
     * @return YearlyPlanView[]
     */
    public function all(SearchCriteria $criteria): array
    {
        $plans = $this->repository->findAllByCriteria($criteria);
        return array_map(
            fn($yearlyPlan) => $this->yearlyPlanViewAssembler->assemble($yearlyPlan[0]),
            $plans
        );
    }

    /**
     * @return SummaryPlanView[]
     */
    public function allSummary(SearchCriteria $criteria): array
    {
        $plans = $this->repository->findAllByCriteria($criteria);

        return array_map(
            fn($yearlyPlan) => $this->summaryPlanViewAssembler->assemble(
                $yearlyPlan[0],
                intval($yearlyPlan['numDailyDevotionals'])
            ),
            $plans
        );
    }
}
