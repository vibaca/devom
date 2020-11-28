<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\PlanNotFoundException;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;

class AddDailyDevotionalCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(AddDailyDevotionalCommand $command) : void
    {
        $yearlyPlan = $this->yearlyPlanRepository->find($command->planId());
        if(!$yearlyPlan) {
            throw new PlanNotFoundException($command->planId());
        }

        $yearlyPlan->addDailyDevotional(new DevotionalId($command->devotionalId()), $command->day());
        $this->yearlyPlanRepository->save($yearlyPlan);
    }
}