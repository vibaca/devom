<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

class CannotUnpublishPlanException extends \DomainException
{
    public function __construct(YearlyPlan $plan)
    {
        parent::__construct(sprintf(
            'Can not unpublish plan <%s> with status <%d>',
            $plan->id()->toString(),
            $plan->status()->value()
        ));
    }
}
