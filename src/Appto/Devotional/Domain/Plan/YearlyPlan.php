<?php

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Domain\DateTime\YearlyDay;
use Appto\Devotional\Domain\Plan\Exception\DayAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class YearlyPlan
{
    private $id;
    private $year;
    private $dailyDevotionals;
    private $status;

    public function __construct(PlanId $id, Year $year)
    {
        $this->id = $id;
        $this->year = $year;
        $this->status = PlanStatus::created();
        $this->dailyDevotionals = new ArrayCollection();
    }

    public function addDailyDevotional(DevotionalId $devotionalId, int $day) : void
    {
        $devotional = new DailyDevotional($devotionalId, new YearlyDay($this->year, $day));
        $this->guardDailyDevotional($devotional);
        $this->dailyDevotionals->add($devotional);
    }

    private function guardDailyDevotional(DailyDevotional $dailyDevotional) : void
    {
        if ($this->dailyDevotionals->isEmpty() && $dailyDevotional->day()->value() != 1) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }

        /** @var DailyDevotional $devotional */
        foreach ($this->dailyDevotionals as $devotional) {
            if ($devotional->devotionalId()->equals($dailyDevotional->devotionalId())) {
                throw new DevotionalIdAlreadyExistsException($dailyDevotional->devotionalId());
            }
            if ($devotional->day()->equals($dailyDevotional->day())) {
                throw new DayAlreadyExistsException($dailyDevotional->day());
            }
        }

        if ($this->dailyDevotionals()->last()
            && $this->dailyDevotionals()->last()->day()->value() != $dailyDevotional->day()->value() - 1) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }
    }

    public function removeDailyDevotional(DevotionalId $devotionalId) : void
    {
        $dailyDevotional = $this->findDailyDevotionalByDevotional($devotionalId);
        if ($dailyDevotional) {
            $this->dailyDevotionals()->removeElement($dailyDevotional);
        }
    }

    private function findDailyDevotionalByDevotional(DevotionalId $devotionalId) : ?DailyDevotional
    {
        foreach ($this->dailyDevotionals() as $dailyDevotional) {
            if ($dailyDevotional->devotionalId()->equals($devotionalId)) {
                return $dailyDevotional;
            }
        }

        return null;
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
     * @return DailyDevotional[]|Collection
     */
    public function dailyDevotionals() : Collection
    {
        return $this->dailyDevotionals;
    }

    public function status() : PlanStatus
    {
        return $this->status;
    }
}
