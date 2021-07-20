<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Devotional;

use Appto\Common\Application\Query\Query;

class FindDevotionalRequest implements Query
{
    private $query;

    public function __construct(string $query)
    {
        $this->query = $query;
    }

    public function query(): string
    {
        return $this->query;
    }
}
