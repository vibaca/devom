<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Query\Plan;

use Appto\Common\Application\Query\Query;

class ListYearlyPlanRequest implements Query
{
    private ?string $status;
    private ?string $devotionalId;
    private ?string $authorId;
    private ?int $year;

    public function __construct(
        ?string $status = null,
        ?string $devotionalId = null,
        ?string $authorId = null,
        ?int $year = null
    ){
        $this->status = $status;
        $this->devotionalId = $devotionalId;
        $this->authorId = $authorId;
        $this->year = $year;
    }

    public function status(): ?string
    {
        return $this->status;
    }

    public function devotionalId(): ?string
    {
        return $this->devotionalId;
    }

    public function authorId(): ?string
    {
        return $this->authorId;
    }

    public function year(): ?int
    {
        return $this->year;
    }
}
