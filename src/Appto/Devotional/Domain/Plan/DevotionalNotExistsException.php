<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

class DevotionalNotExistsException extends \DomainException
{
    public function __construct(string $devotionalId)
    {
        parent::__construct(sprintf('Devotional <%s> not exists', $devotionalId));
    }
}
