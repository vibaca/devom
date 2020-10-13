<?php


namespace Appto\Devotional\Application\Command\Plan;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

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
        if(!$yearlyPlan)
        {
            throw new ConflictHttpException();
        }

        $this->yearlyPlanRepository->remove($yearlyPlan);
    }

}