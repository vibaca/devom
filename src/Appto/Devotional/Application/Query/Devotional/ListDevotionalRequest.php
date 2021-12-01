<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\Query;

class ListDevotionalRequest implements Query
{
    private array $filters;
    private int $limit;
    private int $offset;

    public function __construct(int $limit, int $offset, array $filters = [])
    {
        $this->limit = $limit;
        $this->offset = $offset;
        $this->filters = $filters;
    }

    public function filters(): array
    {
        return $this->filters;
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
