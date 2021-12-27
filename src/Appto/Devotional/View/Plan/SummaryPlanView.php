<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Plan;

/**
 *
 * @OA\Schema(
 *     title="SummaryPlan model",
 *     description="YearlyPlan model",
 *     required={"id", "title", "description", "topicId", "authorId", "publisherId", "numDevotionals"},
 *     @OA\Xml(
 *         name="summaryPlanView"
 *     )
 * )
 **/
class SummaryPlanView extends YearlyPlanView
{
    /**
     * @OA\Property()
     * @var int
     */
    public $numDevotionals;

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $authorId,
        string $publisherId,
        string $topicId,
        ?string $coverPhotoUrl,
        int $status,
        int $numDevotionals
    ) {
        parent::__construct(
            $id,
            $title,
            $description,
            $authorId,
            $publisherId,
            $topicId,
            $coverPhotoUrl,
            $status
        );
        $this->numDevotionals = $numDevotionals;
    }

    public function numDevotionals(): int
    {
        return $this->numDevotionals;
    }
}
