<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Common\Domain\Pagination\Pagination;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;
use Appto\Devotional\View\Devotional\PaginatedItemsView;

class ListDevotional implements QueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    public function __invoke(ListDevotionalRequest $query): PaginatedItemsView
    {
        return $this->repository->search(
            $this->buildSearchCriteria($query->filters()),
            new Pagination($query->limit(), $query->offset())
        );
    }

    private function buildSearchCriteria(array $filters): SearchCriteria
    {
        $criteria = new SearchCriteria();
        foreach ($filters as $key => $value) {
            $criteria->add(new Filter($key, '=', $value));
        }
        return $criteria;
    }
}
