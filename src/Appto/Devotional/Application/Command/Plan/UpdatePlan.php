<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\Domain\Plan\UniquePlanValidator;
use Appto\Devotional\Domain\Plan\YearlyPlanRepository;
use Appto\Devotional\Domain\Plan\Title;
use Appto\Common\Domain\Url\Url;
use Appto\Common\Application\Command\CommandHandler;

class UpdatePlan implements CommandHandler
{
    private $planRepository;
    private $uniquePlanValidator;

    public function __construct(
        YearlyPlanRepository $planRepository,
        UniquePlanValidator $planValidator
    ) {
        $this->planRepository = $planRepository;
        $this->uniquePlanValidator = $planValidator;
    }

    public function __invoke(CreateYearlyPlanRequest $command): void
    {
        $plan = $this->planRepository->get($command->id());

        $newTitle = new Title($command->title());
        if (!$plan->title()->equals($newTitle)) {
            $plan->changeTitle($newTitle);
            $this->uniquePlanValidator->validate($plan);
        }
        $plan->changeDescription($command->description());
        $plan->changeTopic(new TopicId($command->topicId()));
        if ($command->coverPhotoUrl()) {
            $plan->changeCoverPhotoUrl(new Url($command->coverPhotoUrl()));
        }

        $this->planRepository->save($plan);
    }
}
