<?php

declare(strict_types=1);

namespace Appto\Common\View;

use Appto\Common\Domain\Pagination\PaginationMeta;

class PaginatedViewAssembler implements PaginatedAssembler
{
    /**
     * @param View[] $items
     */
    public function assemble(PaginationMeta $meta, array $items): PaginatedView
    {
        return new PaginatedView(
            $this->assembleMeta($meta),
            $items
        );
    }

    private function assembleMeta(PaginationMeta $meta): PaginatedMetaView
    {
        return new PaginatedMetaView(
            $meta->total(),
            $meta->pagination()->limit(),
            $meta->pagination()->offset()
        );
    }
}
