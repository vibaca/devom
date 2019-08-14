<?php

namespace Appto\Shared\Domain;

use DateTimeInterface;

interface DomainEvent
{
    public function eventVersion(): int;
    public function occurredOn(): DateTimeInterface;
}
