<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

class CannotPublishPlanException extends \DomainException
{
    public function __construct(YearlyPlan $plan)
    {
        parent::__construct(sprintf(
            'Can not publish plan <%s> with status <%d>',
            $plan->id()->toString(),
            $plan->status()->value()
        ));
    }
}
