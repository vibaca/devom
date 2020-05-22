<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;

class addDailyDevotionalCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(addDailyDevotionalCommand $command) : void
    {
        $yearlyPlan = $this->yearlyPlanRepository->get($command->planId());
        $yearlyPlan->addDailyDevotional(new DevotionalId($command->devotionalId()), $command->day());
        $this->yearlyPlanRepository->save($yearlyPlan);
    }
}