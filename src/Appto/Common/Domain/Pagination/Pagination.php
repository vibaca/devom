<?php

declare(strict_types=1);

namespace Appto\Common\Domain\Pagination;

class Pagination
{
    private int $limit;
    private int $offset;

    public function __construct(int $limit, int $offset)
    {
        $this->ensureLimit($limit);
        $this->ensureOffset($offset);

        $this->limit   = $limit;
        $this->offset = $offset;
    }

    private function ensureLimit(int $limit): void
    {
        if ($limit < 1) {
            throw new InvalidPaginationLimitException($limit);
        }
    }

    private function ensureOffset(int $offset): void
    {
        if ($offset < 0) {
            throw new InvalidPaginationOffsetException($offset);
        }
    }

    public function limit(): int
    {
        return $this->limit;
    }

    public function offset(): int
    {
        return $this->offset;
    }
}
