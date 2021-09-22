<?php

declare(strict_types=1);

namespace Appto\Common\Domain\Criteria;

class SearchCriteria
{
    private $filters;

    /**
     * @var Filter[]
     */
    public function __construct(array $filters = [])
    {
        $this->filters = [];
        array_map(function (Filter $filter) {
            $this->add($filter);
        }, $filters);
    }

    public function add(Filter $filter): void
    {
        $this->filters[$filter->name()] = $filter;
    }

    /**
     * @return Filter[]
     */
    public function filters(): array
    {
        return $this->filters;
    }
}
