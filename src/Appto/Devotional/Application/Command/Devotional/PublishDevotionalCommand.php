<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\Command;
use Appto\Devotional\Domain\Devotional\DevotionalId;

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
