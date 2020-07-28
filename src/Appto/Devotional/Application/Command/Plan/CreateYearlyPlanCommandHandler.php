<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Application\Command\CommandHandler;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CreateYearlyPlanCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(CreateYearlyPlanCommand $command) : void
    {

        $yearlyPlan = $this->yearlyPlanRepository->find($command->id());

        if($yearlyPlan)
        {
            throw new BadRequestHttpException();
        }

        $this->yearlyPlanRepository->save(
            new YearlyPlan(
                new PlanId($command->id()),
                new Year($command->year())
            )
        );
    }


}