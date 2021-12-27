<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\IntegerValueObject;

class PlanStatus extends IntegerValueObject
{
    private const CREATED = 201;
    private const PUBLISHED = 202;
    private const UNPUBLISHED = 204;
    private const REMOVED = 404;

    public function isPublished(): bool
    {
        return self::PUBLISHED == $this->value;
    }

    public function isUnpublished(): bool
    {
        return self::UNPUBLISHED == $this->value;
    }

    public function isCreated(): bool
    {
        return self::CREATED == $this->value;
    }

    public function isRemoved(): bool
    {
        return self::REMOVED == $this->value;
    }

    public static function published(): self
    {
        return new PlanStatus(self::PUBLISHED);
    }

    public static function unpublished(): self
    {
        return new PlanStatus(self::UNPUBLISHED);
    }

    public static function created(): self
    {
        return new PlanStatus(self::CREATED);
    }

    public static function removed(): self
    {
        return new PlanStatus(self::REMOVED);
    }

    protected function guard(int $value): void
    {
        // WIP: Implement guard() method.
    }
}
