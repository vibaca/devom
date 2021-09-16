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
 *     required={"id", "year", "title", "authorId", "publisherId"},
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
     *     format="int",
     *     description="year > 0",
     *     title="year",
     * )
     * @var integer
     */
    public $year;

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

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $authorId,
        string $publisherId,
        int $year,
        ?string $coverPhotoUrl
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->year = $year;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->coverPhotoUrl = $coverPhotoUrl;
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

    public function year(): int
    {
        return $this->year;
    }

    public function authorId(): string
    {
        return $this->authorId;
    }

    public function publisherId(): string
    {
        return $this->publisherId;
    }
}
