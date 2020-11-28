<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Devotional\View\Plan\DevotionalIdFilter;
use Appto\Devotional\View\Plan\YearlyPlanView;
use Appto\Devotional\View\Plan\YearlyPlanViewRepository;

class ListYearlyPlanQueryHandler implements QueryHandler
{
    private $repository;

    public function __construct(YearlyPlanViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return YearlyPlanView[]
     */
    public function __invoke(ListYearlyPlanQuery $query): array
    {
        return $this->repository->findByFilter(new DevotionalIdFilter($query->devotionalId()));
    }
}
