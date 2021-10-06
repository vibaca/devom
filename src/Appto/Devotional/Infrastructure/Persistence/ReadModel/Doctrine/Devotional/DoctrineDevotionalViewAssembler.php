<?php

declare(strict_types=1);

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\PassageView;

class DoctrineDevotionalViewAssembler implements DevotionalViewAssembler
{
    public function assemble(Devotional $devotional): DevotionalView
    {
        return new DevotionalView(
            $devotional->id()->toString(),
            $devotional->title()->toString(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->content()->toString(),
            $devotional->bibleReading() ? $devotional->bibleReading()->toString() : null,
            $devotional->audioUrl() ? $devotional->audioUrl()->toString() : null,
            $this->assembleTopicIds($devotional->topics()),
            $devotional->status()->value(),
            $devotional->authorId()->toString(),
            $devotional->publisherId()->toString(),
            $devotional->createdAt()->toString(),
            $devotional->updatedAt()->toString()
        );
    }

    /**
     * @param TopicId[] $topics
     * @return string[]
     */
    private function assembleTopicIds(array $topics): array
    {
        return array_map(
            fn(TopicId $topicId) => $topicId->toString(),
            array_values($topics)
        );
    }
}
