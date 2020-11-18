<?php
declare(strict_types=1);

namespace Appto\Common\Domain\Identity;

class InvalidUuidException extends \InvalidArgumentException
{
    public function __construct(string $value)
    {
        parent::__construct(sprintf('Invalid Uuid <%s>', $value));
    }
}
