<?php

namespace Appto\Devotional\Application\Command\YearlyPlan;

use Appto\Shared\Application\Command\Command;

class CreateYearlyPlanCommand implements Command
{
    private $id;
    private $year;

    public function __construct(
        string $id,
        int $year
    )
    {
        $this->id = $id;
        $this->year = $year;
    }

    public function id() : string
    {
        return $this->id;
    }

    public function year() : int
    {
        return $this->year;
    }



}