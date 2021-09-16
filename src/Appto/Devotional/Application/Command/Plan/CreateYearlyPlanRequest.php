<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Common\Application\Command\Command;

class CreateYearlyPlanRequest implements Command
{
    private $id;
    private $title;
    private $description;
    private $coverPhotoUrl;
    private $year;
    private $authorId;
    private $publisherId;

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
        $this->coverPhotoUrl = $coverPhotoUrl;
        $this->year = $year;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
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
