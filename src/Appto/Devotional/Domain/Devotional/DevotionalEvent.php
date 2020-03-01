<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Shared\Domain\DomainEvent;
use DateTime;
use DateTimeInterface;

abstract class DevotionalEvent implements DomainEvent
{
    private $devotionalId;
    private $publisherId;
    /** @var DateTimeInterface */
    private $occurredOn;
    private $eventVersion;

    public function __construct(DevotionalId $devotionalId, PublisherId $publisherId)
    {
        $this->devotionalId = $devotionalId;
        $this->publisherId = $publisherId;
        $this->occurredOn = new DateTime('now');
        $this->eventVersion = '1';
    }

    public function eventVersion() : string
    {
        return $this->eventVersion;
    }

    public function occurredOn() : DateTimeInterface
    {
        return $this->occurredOn;
    }

    public function devotionalId() : DevotionalId
    {
        return $this->devotionalId;
    }

    public function publisherId() : PublisherId
    {
        return $this->publisherId;
    }
}
