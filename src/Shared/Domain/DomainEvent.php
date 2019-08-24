<?php

namespace Appto\Shared\Domain;

use DateTimeInterface;

interface DomainEvent
{
    public function eventVersion(): string;
    public function occurredOn(): DateTimeInterface;
}
