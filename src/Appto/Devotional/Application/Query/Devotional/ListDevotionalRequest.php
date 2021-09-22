<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\Query;

class ListDevotionalRequest implements Query
{
    private array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function filters(): array
    {
        return $this->filters;
    }
}
