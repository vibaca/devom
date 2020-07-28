<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Plan\DevotionalId;
use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use GuzzleHttp\Exception\BadResponseException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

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
        if(!$yearlyPlan)
        {
            throw new BadRequestHttpException();
        }
        $yearlyPlan->addDailyDevotional(new DevotionalId($command->devotionalId()), $command->day());
        $this->yearlyPlanRepository->save($yearlyPlan);
    }
}