<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;

/**
 * @author  Isaí Baca <isaionline@gmail.com>
 *
 * @OA\Schema(
 *     title="YearlyPlan model",
 *     description="YearlyPlan model",
 *     required={"id", "title", "description", "topicId", "authorId", "publisherId"},
 *     @OA\Xml(
 *         name="yearlyPlanView"
 *     )
 * )
 **/
class YearlyPlanView implements View
{
    /**
     * @OA\Property(format="uuid")
     * @var string
     */
    public $id;

    /**
     * @OA\Property()
     * @var string
     */
    public $title;

    /**
     * @OA\Property()
     * @var string
     */
    public $description;

    /**
     * @OA\Property(format="url")
     * @var null|string
     */
    public $coverPhotoUrl;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $topicId;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $authorId;

    /**
     * @OA\Property(
     *     format="uuid",
     * )
     * @var string
     */
    public $publisherId;

    /**
     * @OA\Property()
     * @var integer
     */
    public $status;

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $authorId,
        string $publisherId,
        string $topicId,
        ?string $coverPhotoUrl,
        int $status
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->topicId = $topicId;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->coverPhotoUrl = $coverPhotoUrl;
        $this->status = $status;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function coverPhotoUrl(): ?string
    {
        return $this->coverPhotoUrl;
    }

    public function topicId(): string
    {
        return $this->topicId;
    }

    public function authorId(): string
    {
        return $this->authorId;
    }

    public function publisherId(): string
    {
        return $this->publisherId;
    }

    public function status(): int
    {
        return $this->status;
    }
}
