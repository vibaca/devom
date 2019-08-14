<?php

namespace Appto\Domain\Devotional;

use Appto\Domain\Publisher\PublisherId;
use Appto\Shared\Domain\DomainEvent;
use DateTimeInterface;

abstract class DevotionalEvent implements DomainEvent
{
    private $devotionalId;
    private $publisherId;
    private $ocurredOn;
    private $eventVersion;

    public function __construct(DevotionalId $devotionalId, PublisherId $publisherId)
    {
        $this->devotionalId = $devotionalId;
        $this->publisherId = $publisherId;
        $this->ocurredOn = new \DateTime('now');
        $this->eventVersion = '1';
    }

    public function eventVersion() : int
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
