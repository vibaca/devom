<?php
declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

class InvalidContentException extends \InvalidArgumentException
{
    public function __construct(string $value)
    {
        parent::__construct(sprintf('Invalid Content <%s>', $value));
    }
}
