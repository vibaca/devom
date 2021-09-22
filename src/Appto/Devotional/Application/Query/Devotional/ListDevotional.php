<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\QueryHandler;
use Appto\Common\Domain\Criteria\Filter;
use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewRepository;

class ListDevotional implements QueryHandler
{
    private $repository;

    public function __construct(DevotionalViewRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @return DevotionalView[]
     */
    public function __invoke(ListDevotionalRequest $query): array
    {
        return $this->repository->all($this->buildSearchCriteria($query->filters()));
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
