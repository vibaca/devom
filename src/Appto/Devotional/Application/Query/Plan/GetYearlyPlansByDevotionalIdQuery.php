<?php

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\Query;

class GetYearlyPlansByDevotionalIdQuery implements Query
{
    private $devotionalId;

    public function __construct(string $devotionalId)
    {
        $this->devotionalId = $devotionalId;
    }

    public function devotionalId() : string
    {
        return $this->devotionalId;
    }
}
