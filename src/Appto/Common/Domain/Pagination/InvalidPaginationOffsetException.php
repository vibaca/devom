<?php

namespace Appto\Common\Domain\Pagination;

use Appto\Common\Domain\Exception\InvalidArgumentException;

class InvalidPaginationOffsetException extends \DomainException implements InvalidArgumentException
{
    public function __construct(int $value, ?int $total=null)
    {
        return $total
            ? parent::__construct("Invalid pagination offset <$value> with total <$total>")
            : parent::__construct("Invalid pagination offset <$value>");
    }
}
