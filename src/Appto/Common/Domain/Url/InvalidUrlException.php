<?php

namespace Appto\Common\Domain\Url;

class InvalidUrlException extends \InvalidArgumentException
{
    public function __construct(string $value)
    {
        parent::__construct("Invalid Url <$value>");
    }
}
