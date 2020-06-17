<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\PassageView;

class DoctrineDevotionalViewAssembler implements DevotionalViewAssembler
{
    public function assemble($devotional) : DevotionalView
    {
        return new DevotionalView(
            $devotional->id(),
            $devotional->title(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl() ? $devotional->audioUrl(): null,
            $this->assembleTopicIds($devotional->topics()),
            $devotional->status()->value(),
            $devotional->authorId(),
            $devotional->publisherId()
        );
    }

    /**
     * @param TopicId[] $topics
     * @return string[]
     */
    private function assembleTopicIds(array $topics): array
    {
        return array_map(
            function (string $topicId) {
                return $topicId;
            },
            $topics
        );
    }
}
