<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Elastic\Plan;

use Appto\Devotional\View\Plan\PlanViewAssembler;
use Appto\Devotional\View\Plan\PlanView;

class ElasticPlanViewAssembler implements PlanViewAssembler
{
    public function assemble($hit): PlanView
    {
        return new PlanView(
            $hit['id'],
            $hit['title'],
            $hit['coverPhotoUrl'] ?? null
        );
    }
}
