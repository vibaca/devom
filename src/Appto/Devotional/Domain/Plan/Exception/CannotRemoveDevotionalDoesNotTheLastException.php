<?php

namespace Appto\Devotional\Domain\Plan\Exception;

class CannotRemoveDevotionalDoesNotTheLastException extends \DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Cannot remove DevotionalId <$value> does not the last.");
    }
}
