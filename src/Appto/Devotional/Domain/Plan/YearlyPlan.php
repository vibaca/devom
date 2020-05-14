<?php

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Domain\DateTime\YearlyDay;
use Appto\Devotional\Domain\Devotional\DevotionalId;

class YearlyPlan
{
    private $id;
    private $year;
    private $devotionals;
    private $status;

    public function __construct(PlanId $id, Year $year)
    {
        $this->id = $id;
        $this->year = $year;
        $this->status = PlanStatus::created();
        $this->devotionals = [];
    }

    public function addDevotional(DevotionalId $devotionalId, int $day) : void
    {
        $devotional = new DailyDevotional($devotionalId, new YearlyDay( $this->year, $day));
        if (in_array($devotional, $this->devotionals)) {
            return;
        }
        array_push($this->devotionals, $devotional);
    }

    public function id() : PlanId
    {
        return $this->id;
    }

    public function year() : Year
    {
        return $this->year;
    }

    /**
     * @return DailyDevotional[]
     */
    public function devotionals() : array
    {
        return $this->devotionals;
    }

    public function status() : PlanStatus
    {
        return $this->status;
    }
}
