<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Common\Domain\Pagination\PaginationMeta;
use Appto\Common\View\View;
use Appto\Devotional\View\Devotional\PaginatedItemsView;
use Appto\Devotional\View\Devotional\PaginatedItemsViewAssembler;
use Appto\Devotional\View\Devotional\PaginatedMetaView;

class DoctrinePaginatedItemsViewAssembler implements PaginatedItemsViewAssembler
{
    /**
     * @param View[] $items
     */
    public function assemble(PaginationMeta $meta, array $items): PaginatedItemsView
    {
        return new PaginatedItemsView(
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
