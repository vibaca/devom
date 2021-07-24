<?php

namespace Appto\Devotional\View\Plan;

interface DevotionalViewFinder
{
    /**
     * @return SearchDevotionalView[]
     */
    public function find(string $query): array;
}
