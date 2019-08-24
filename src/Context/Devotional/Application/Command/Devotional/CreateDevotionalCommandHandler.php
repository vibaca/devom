<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Shared\Application\Command\AbstractCommandHandler;
use Appto\Shared\Application\Command\Command;

class CreateDevotionalCommandHandler extends AbstractCommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    /**
     * @param CreateDevotionalCommand $command
     */
    public function handle(Command $command) : void
    {
        $this->devotionalRepository->save(
            new Devotional(
                $command->devotionalId(),
                $command->title(),
                $command->content(),
                $command->authorId(),
                $command->publisherId(),
                $command->topicIds(),
                $command->passage()
            )
        );
    }
}
