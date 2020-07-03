<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;

class PublishDevotionalCommandHandler implements CommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    public function __invoke(PublishDevotionalCommand $command) : void
    {

    }
}
