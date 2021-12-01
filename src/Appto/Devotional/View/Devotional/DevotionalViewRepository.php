<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Common\Domain\Criteria\SearchCriteria;
use Appto\Common\Domain\Pagination\Pagination;
use Appto\Common\View\PaginatedView;

interface DevotionalViewRepository
{
    public function find(string $id): ?DevotionalView;
    public function get(string $id): DevotionalView;
    /**
     * @return DevotionalView[]
     */
    public function all(SearchCriteria $criteria): array;
    public function search(SearchCriteria $criteria, Pagination $pagination): PaginatedView;
}
