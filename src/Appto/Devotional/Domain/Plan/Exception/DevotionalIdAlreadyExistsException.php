<?php

namespace Appto\Devotional\Domain\Plan\Exception;

class DevotionalIdAlreadyExistsException extends \DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Devotional ID already exists <$value>");
    }
}
