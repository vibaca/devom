<?php

namespace Appto\Devotional\View\Devotional;

interface DevotionalViewFinder
{
    /**
     * @return DevotionalView[]
     */
    public function find(string $query): array;
}
