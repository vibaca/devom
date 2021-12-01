<?php

declare(strict_types=1);

namespace Appto\Common\Domain\Pagination;

class PaginationMeta
{
    private int $total;
    private Pagination $pagination;

    public function __construct(int $total, Pagination $pagination)
    {
        $this->ensureTotal($total, $pagination);

        $this->total   = $total;
        $this->pagination = $pagination;
    }

    private function ensureTotal(int $total, Pagination $pagination): void
    {
        if ($total < 0) {
            throw new InvalidPaginationTotalException($total);
        }
    }

    public function total(): int
    {
        return $this->total;
    }

    public function pagination(): Pagination
    {
        return $this->pagination;
    }
}
