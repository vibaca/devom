<?php

namespace Appto\Devotional\Domain\Plan\Exception;

class InvalidDailyDevotionalIdException extends \DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Does not valid DevotionalId <$value>");
    }
}
