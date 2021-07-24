<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Elastic\Plan;

use Appto\Devotional\View\Plan\SearchDevotionalViewAssembler;
use Appto\Devotional\View\Plan\SearchDevotionalView;
use Appto\Devotional\View\Devotional\PassageView;

class ElasticSearchDevotionalViewAssembler implements SearchDevotionalViewAssembler
{
    private $devotionalViewAssembler;
    private $planViewAssembler;

    public function __construct(
        ElasticDevotionalViewAssembler $devotionalViewAssembler,
        ElasticPlanViewAssembler $planViewAssembler
    ) {
        $this->devotionalViewAssembler = $devotionalViewAssembler;
        $this->planViewAssembler = $planViewAssembler;
    }

    public function assemble($hit): SearchDevotionalView
    {
        $devotional = $hit['_source'];
        return new SearchDevotionalView(
            $this->devotionalViewAssembler->assemble($hit),
            array_map(
                fn(array $plan) => $this->planViewAssembler->assemble($plan),
                $devotional['plans']
            )
        );
    }
}
