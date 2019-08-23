<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\DevotionalRepository;

class PublishDevotionalCommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    public function handle(PublishDevotionalCommand $command) : void
    {
        $devotional = $this->devotionalRepository->get($command->devotionalId());
        $devotional->publish();
        $this->devotionalRepository->save($devotional);
    }
}
