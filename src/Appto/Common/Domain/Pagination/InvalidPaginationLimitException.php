<?php

namespace Appto\Common\Domain\Pagination;

use Appto\Common\Domain\Exception\InvalidArgumentException;

class InvalidPaginationLimitException extends \DomainException implements InvalidArgumentException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid pagination limit <$value>");
    }
}
