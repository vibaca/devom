<?php

declare(strict_types=1);

namespace Appto\Devotional\View\Devotional;

use Appto\Common\Domain\Pagination\PaginationMeta;
use Appto\Common\View\View;

interface PaginatedItemsViewAssembler
{
    /**
     * @param View[] $items
     */
    public function assemble(PaginationMeta $meta, array $items): PaginatedItemsView;
}
