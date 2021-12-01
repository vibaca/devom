<?php

declare(strict_types=1);

namespace Appto\Common\View;

use Appto\Common\Domain\Pagination\PaginationMeta;

interface PaginatedAssembler
{
    /**
     * @param View[] $items
     */
    public function assemble(PaginationMeta $meta, array $items): PaginatedView;
}
