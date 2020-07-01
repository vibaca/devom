<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;

class RemoveDailyDevotionalCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(RemoveDailyDevotionalCommand $command) : void
    {
        $yearlyPlan = $this->yearlyPlanRepository->get($command->planId());
        $yearlyPlan->removeLastDailyDevotional(new DevotionalId($command->devotionalId()));
    }
}