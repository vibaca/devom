<?php

namespace Appto\Devotional\Application\Command\YearlyPlan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Common\Domain\DateTime\Year;
use Appto\Shared\Application\Command\CommandHandler;

class CreateYearlyPlanCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(CreateYearlyPlanCommand $command) : void
    {
        $this->yearlyPlanRepository->save(
            new YearlyPlan(
                new PlanId($command->id()),
                new Year($command->year())
            )
        );
    }


}