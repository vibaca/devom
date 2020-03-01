<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Shared\View\PageLimit;

interface DevotionalViewRepository
{
    public function get(string $devotionalId): DevotionalView;
    /**
     * @return DevotionalView[]
     */
    public function all(): array;
    //public function page(PageLimit $pageLimit): PaginatedDevotionalView;

}
