<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;

class CreateDevotionalCommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    public function handle(CreateDevotionalCommand $command) : void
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
