<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Shared\Application\Command\Command;

class PublishDevotionalCommand implements Command
{
    private $devotionalId;

    public function __construct(DevotionalId $devotionalId)
    {
        $this->devotionalId = $devotionalId;
    }

    public function devotionalId() : DevotionalId
    {
        return $this->devotionalId;
    }
}
