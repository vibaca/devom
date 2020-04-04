<?php

namespace Appto\Devotional\View\Devotional;

interface DevotionalViewRepository
{
    public function get(string $devotionalId): DevotionalView;
    /**
     * @return DevotionalView[]
     */
    public function all(): array;
}
