<?php


namespace Appto\Devotional\Application\Command\Plan;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;

class RemoveYearlyPlanCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(RemoveYearlyPlanCommand $command) : void
    {
        $yearlyPlan = $this->yearlyPlanRepository->find($command->planId());
        if($yearlyPlan)
        {
            $this->yearlyPlanRepository->remove($yearlyPlan);
        }
    }

}