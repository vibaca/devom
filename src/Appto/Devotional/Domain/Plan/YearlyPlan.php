<?php

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Domain\DateTime\YearlyDay;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\CannotRemoveDevotionalDoesNotTheLastException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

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
        $dailyDevotional = new DailyDevotional($devotionalId, new YearlyDay($this->year, $day));
        $this->assertDailyDevotional($dailyDevotional);
        $this->dailyDevotionals->add($dailyDevotional);
    }

    private function assertDailyDevotional(DailyDevotional $dailyDevotional) : void
    {
        $this->assertDay($dailyDevotional);

        /** @var DailyDevotional $devotional */
        foreach ($this->dailyDevotionals as $devotional) {
            if ($devotional->devotionalId()->equals($dailyDevotional->devotionalId())) {
                throw new DevotionalIdAlreadyExistsException($dailyDevotional->devotionalId());
            }
        }
    }

    private function assertDay(DailyDevotional $dailyDevotional): void
    {
        if ($this->dailyDevotionals->isEmpty() && $dailyDevotional->day()->value() != 1) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }
        if ($this->dailyDevotionals()->last()
            && $this->dailyDevotionals()->last()->day()->value() != $dailyDevotional->day()->value() - 1) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }
    }

    public function removeLastDailyDevotional(DevotionalId $devotionalId) : void
    {
        $dailyDevotional = $this->dailyDevotionals()->last();

        if (!$dailyDevotional) {
            return;
        }

        if ($dailyDevotional->devotionalId()->equals($devotionalId)) {
            $this->dailyDevotionals()->removeElement($dailyDevotional);
            return;
        }

        throw new CannotRemoveDevotionalDoesNotTheLastException($dailyDevotional->devotionalId());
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
