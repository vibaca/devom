<?php

namespace Appto\Domain\Devotional;

interface DevotionalRepository
{
    public function find(DevotionalId $devotionalId): ?DevotionalId;
    public function save(Devotional $devotional): void;
}
