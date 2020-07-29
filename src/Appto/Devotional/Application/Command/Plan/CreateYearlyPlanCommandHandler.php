<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Application\Command\CommandHandler;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class CreateYearlyPlanCommandHandler implements CommandHandler
{
    private $yearlyPlanRepository;

    public function __construct(YearlyPlanRepository $yearlyPlanRepository)
    {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
    }

    public function __invoke(CreateYearlyPlanCommand $command) : void
    {
        if($this->yearlyPlanRepository->find($command->id())) {
            throw new ConflictHttpException("Duplicated resource with id <{$command->id()}>");
        }

        try {
            $this->yearlyPlanRepository->save(new YearlyPlan(
                                                new PlanId($command->id()),
                                                new Year($command->year())
                                                ));
        }
        catch (\DomainException $e){
            throw new BadRequestHttpException($e->getMessage());
        }
    }


}