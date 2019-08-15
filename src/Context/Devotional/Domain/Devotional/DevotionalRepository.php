<?php

namespace Appto\Devotional\Domain\Devotional;

interface DevotionalRepository
{
    public function find(DevotionalId $devotionalId): ?Devotional;
    public function get(DevotionalId $devotionalId): Devotional;
    public function save(Devotional $devotional): void;
}
