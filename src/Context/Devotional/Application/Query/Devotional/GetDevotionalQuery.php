<?php

namespace Appto\Devotional\Query\Devotional;

class GetDevotionalQuery
{
    private $devotionalId;

    public function __construct(string $devotionalId)
    {
        $this->devotionalId = $devotionalId;
    }

    public function devotionalId() : string
    {
        return $this->devotionalId;
    }
}
