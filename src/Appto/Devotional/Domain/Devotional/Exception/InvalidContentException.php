<?php

namespace Appto\Devotional\Domain\Devotional\Exception;

use Appto\Common\Domain\Exception\DomainException;

class InvalidContentException extends DomainException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid Content <$value>");
    }
}
