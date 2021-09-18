<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

class DailyDevotional
{
    private $devotionalId;
    private $day;

    /** @var string $entityId ONLY FOR DOCTRINE MAPPING*/
    private $entityId;

    public function __construct(DevotionalId $devotionalId, Day $day)
    {
        $this->devotionalId = $devotionalId;
        $this->day = $day;
    }

    public function devotionalId(): DevotionalId
    {
        return $this->devotionalId;
    }

    public function day(): Day
    {
        return $this->day;
    }
}
