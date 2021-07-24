<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Plan;

use Appto\Common\View\View;

/**
 * @OA\Schema(
 *     title="Plan model",
 *     description="Plan model",
 *     required={"id", "title"},
 *     @OA\Xml(
 *         name="PlanView"
 *     )
 * )
 **/
class PlanView implements View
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
     * @OA\Property(format="url")
     * @var null|string
     */
    public $coverPhotoUrl;

    public function __construct(
        string $id,
        string $title,
        ?string $coverPhotoUrl
    ) {
        $this->id = $id;
        $this->title = $title;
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

    public function coverPhotoUrl(): ?string
    {
        return $this->coverPhotoUrl;
    }
}
