<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Shared\Domain\StringValueObject;

class DevotionalStatus extends StringValueObject
{
    private const CREATED = 100;
    private const PENDING_REVIEW = 110;
    private const APPROVED = 200;
    private const PUBLISHED = 300;
    private const REMOVED = 400;

    protected function guard(string $value) : void
    {
        // WIP: Implement guard() method.
    }

    public function isPublished() : bool
    {
        return self::PUBLISHED == $this->value;
    }

    public function isApproved() : bool
    {
        return self::APPROVED == $this->value;
    }

    public static function published(): self
    {
        return new DevotionalStatus(self::PUBLISHED);
    }

    public static function created(): self
    {
        return new DevotionalStatus(self::CREATED);
    }

    public static function approved(): self
    {
        return new DevotionalStatus(self::APPROVED);
    }
}
