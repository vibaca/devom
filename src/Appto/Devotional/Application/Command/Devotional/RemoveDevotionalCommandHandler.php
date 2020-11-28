<?php
declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Devotional\DevotionalNotFoundException;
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

        if(!$devotional) {
            throw new DevotionalNotFoundException($command->devotionalId());
        }

        $this->devotionalRepository->remove($devotional);
    }
}
