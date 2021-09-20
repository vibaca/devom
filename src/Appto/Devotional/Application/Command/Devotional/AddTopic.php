<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Devotional\TopicId;

class AddTopic implements CommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    public function __invoke(AddTopicRequest $command): void
    {
        $devotional = $this->devotionalRepository->get($command->devotionalId());

        $devotional->addTopic(new TopicId($command->topicId()));

        $this->devotionalRepository->save($devotional);
    }
}
