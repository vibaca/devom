<?php

namespace Appto\Common\Domain\Pagination;

class InvalidPaginationTotalException extends \DomainException
{
    public function __construct(int $value)
    {
        parent::__construct("Invalid pagination total <$value>");
    }
}
