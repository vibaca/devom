<?php

namespace Appto\Devotional\View\Devotional;

use Appto\Shared\View\PageLimit;

interface DevotionalViewRepository
{
    public function get(string $devotionalId): DevotionalView;
    public function all(PageLimit $pageLimit): PaginatedDevotionalView;
}
