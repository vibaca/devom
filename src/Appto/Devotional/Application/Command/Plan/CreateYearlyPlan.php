<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\Domain\Plan\UniquePlanValidator;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Devotional\Domain\Plan\Title;
use Appto\Common\Domain\Url\Url;
use Appto\Devotional\Domain\Devotional\AuthorId;
use Appto\Devotional\Domain\Devotional\PublisherId;
use Appto\Common\Application\Command\CommandHandler;

class CreateYearlyPlan implements CommandHandler
{
    private $yearlyPlanRepository;
    private $uniquePlanValidator;

    public function __construct(
        YearlyPlanRepository $yearlyPlanRepository,
        UniquePlanValidator $planValidator
    ) {
        $this->yearlyPlanRepository = $yearlyPlanRepository;
        $this->uniquePlanValidator = $planValidator;
    }

    public function __invoke(CreateYearlyPlanRequest $command): void
    {
        $yearlyPlan = new YearlyPlan(
            new PlanId($command->id()),
            new Title($command->title()),
            $command->description(),
            new AuthorId($command->authorId()),
            new PublisherId($command->publisherId()),
            new TopicId($command->topicId()),
            $command->coverPhotoUrl() ? new Url($command->coverPhotoUrl()) : null,
        );

        $this->uniquePlanValidator->validate($yearlyPlan);

        $this->yearlyPlanRepository->save($yearlyPlan);
    }
}
