<?php

namespace Appto\Devotional\Domain\BibleReference\Exception;

use Appto\Shared\Domain\Exception\DomainException;

class InvalidChapterNumberException extends DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid Chapter Number <$value>");
    }
}
