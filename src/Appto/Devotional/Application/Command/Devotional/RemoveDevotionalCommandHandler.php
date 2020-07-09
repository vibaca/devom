<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;

class RemoveDevotionalCommandHandler implements CommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    public function __invoke(RemoveDevotionalCommand $command) : void
    {
        $devotional = $this->devotionalRepository->find($command->devotionalId());

        if($devotional) {
            $this->devotionalRepository->remove($devotional);
        }
    }
}
