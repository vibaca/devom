<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Common\Application\Command\CommandHandler;

class PublishPlan implements CommandHandler
{
    private YearlyPlanRepository $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(PublishPlanRequest $command): void
    {
        $yearlyPlan = $this->yearlyPlanRepository->get($command->planId());
        $yearlyPlan->publish();

        $this->yearlyPlanRepository->save($yearlyPlan);
    }
}
