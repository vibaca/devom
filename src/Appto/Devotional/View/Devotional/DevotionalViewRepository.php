<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Common\Domain\Criteria\SearchCriteria;

interface DevotionalViewRepository
{
    public function find(string $id): ?DevotionalView;
    public function get(string $id): DevotionalView;
    /**
     * @return DevotionalView[]
     */
    public function all(SearchCriteria $criteria): array;
}
