<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Plan\Entity\DoctrineYearlyPlanViewRepository;
use Appto\Devotional\View\Plan\DailyDevotionalView;
use Appto\Devotional\View\Plan\Filter;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewAssembler;
use Appto\Devotional\View\Plan\DailyDevotionalViewAssembler;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DoctrineYearlyPlanRepository implements YearlyPlanViewRepository
{
    private $repository;
    private $yearlyPlanViewAssembler;
    private $dailyDevotionalViewAssembler;

    public function __construct(
        DoctrineYearlyPlanViewRepository $doctrineRepository,
        YearlyPlanViewAssembler $yearlyPlanViewAssembler,
        DailyDevotionalViewAssembler $dailyDevotionalViewAssembler
    ) {
        $this->repository = $doctrineRepository;
        $this->yearlyPlanViewAssembler = $yearlyPlanViewAssembler;
        $this->dailyDevotionalViewAssembler = $dailyDevotionalViewAssembler;
    }

    /**
     * @return DailyDevotionalView[]
     */
    public function dailyDevotionals(string $planId): array
    {
        $dailyDevotionals = $this->repository->getDailyDevotionals($planId);

        return array_map(function ($dailyDevotional) {
            return $this->dailyDevotionalViewAssembler->assemble($dailyDevotional);
        }, $dailyDevotionals);
    }

    public function dailyDevotional(string $planId, string $devotionalId): ?DailyDevotionalView
    {
        $dailyDevotional = $this->repository->findDailyDevotional($planId, $devotionalId);

        return $dailyDevotional ? $this->dailyDevotionalViewAssembler->assemble($dailyDevotional) : $dailyDevotional;
    }

    /**
     * @param Filter $filter
     * @return array
     */
    public function findByFilter(Filter $filter): array
    {
        $plans = $this->repository->findByDevotionalId($filter->value());
        return array_map(function ($yearlyPlan) {
            return $this->yearlyPlanViewAssembler->assemble($yearlyPlan);
        }, $plans);
    }

    public function find(string $id): ?YearlyPlanView
    {
        $yearlyPlan = $this->repository->findById($id);

        return $yearlyPlan ? $this->yearlyPlanViewAssembler->assemble($yearlyPlan) : $yearlyPlan;
    }

    public function all() : array
    {
        //WIP custom query with all required view fields
        $yearlyPlans = $this->repository->findByAll();

        return array_map(function ($yearlyPlan) {
            return $this->yearlyPlanViewAssembler->assemble($yearlyPlan);
        }, $yearlyPlans);
    }
}