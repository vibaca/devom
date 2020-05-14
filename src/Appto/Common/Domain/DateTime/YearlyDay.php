<?php

namespace Appto\Common\Domain\DateTime;


class YearlyDay
{
    private $year;
    private $day;

    public function __construct(Year $year, int $day)
    {
        $this->guard($year, $day);
        $this->year = $year;
        $this->day = $day;
    }

    protected function guard(Year $year, int $day) : void
    {
        if ($day < 1 || $day > 366 || (!$year->isLeapYear() && $day > 365)) {
            throw new InvalidYearlyDayException($day);
        }
    }
}
