<?php

declare(strict_types=1);

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Application\Command\CommandHandler;
use Appto\Devotional\Domain\Devotional\BibleReference;
use Appto\Devotional\Domain\Devotional\Content;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Devotional\Passage;
use Appto\Devotional\Domain\Devotional\Title;
use Appto\Devotional\Domain\Devotional\UniqueDevotionalValidator;

class UpdateDevotional implements CommandHandler
{
    private $devotionalRepository;
    private $uniqueDevotionalValidator;

    public function __construct(
        DevotionalRepository $devotionalRepository,
        UniqueDevotionalValidator $uniqueValidator
    ) {
        $this->devotionalRepository = $devotionalRepository;
        $this->uniqueDevotionalValidator = $uniqueValidator;
    }

    public function __invoke(CreateDevotionalRequest $command): void
    {
        $devotional = $this->devotionalRepository->get($command->devotionalId());

        $newTitle = new Title($command->title());
        if (!$devotional->title()->equals($newTitle)) {
            $devotional->changeTitle($newTitle);
            $this->uniqueDevotionalValidator->validate($devotional);
        }
        $devotional->changePassage(new Passage($command->passage()->text(), $command->passage()->reference()));
        $devotional->changeContent(new Content($command->content()));
        if ($command->bibleReading()) {
            $devotional->changeBibleReading(new BibleReference($command->bibleReading()));
        }

        $this->devotionalRepository->save($devotional);
    }
}
