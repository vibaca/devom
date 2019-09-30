<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Shared\Application\Command\AbstractCommandHandler;
use Appto\Shared\Application\Command\Command;

class PublishDevotionalCommandHandler extends AbstractCommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    /**
     * @param PublishDevotionalCommand $command
     */
    public function handle(Command $command) : void
    {
//        $devotional = $this->devotionalRepository->get($command->devotionalId());
//        $devotional->publish();
//        $this->devotionalRepository->save($devotional);
    }
}
