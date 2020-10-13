<?php

namespace Appto\Devotional\Application\Command\Plan;

use Appto\Common\Application\Command\Command;

class CreateYearlyPlanCommand implements Command
{
    private $id;
    private $year;
    private $title;
    private $imageUrl;

    public function __construct(
        string $id,
        int $year,
        string $title,
        ?string $imageUrl
    )
    {
        $this->id = $id;
        $this->year = $year;
        $this->title = $title;
        $this->imageUrl = $imageUrl;
    }

    public function id() : string
    {
        return $this->id;
    }

    public function year() : int
    {
        return $this->year;
    }

    public function title() : string
    {
        return $this->title;
    }

    public function imageUrl() : ?string
    {
        return $this->imageUrl;
    }
}