<?php
declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

interface DevotionalRepository
{
    public function find(string $devotionalId): ?Devotional;
    public function get(string $devotionalId): Devotional;
    public function save(Devotional $devotional): void;
    public function remove(Devotional $devotional): void;
}
