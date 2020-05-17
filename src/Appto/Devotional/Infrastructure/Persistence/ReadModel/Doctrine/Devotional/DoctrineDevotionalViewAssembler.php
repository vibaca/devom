<?php

namespace Appto\Devotional\Infrastructure\Persistence\ReadModel\Doctrine\Devotional;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\View\Devotional\DevotionalView;
use Appto\Devotional\View\Devotional\DevotionalViewAssembler;
use Appto\Devotional\View\Devotional\PassageView;
use Appto\Devotional\View\Devotional\TopicView;
use Appto\Devotional\View\Devotional\TopicViewAssembler;

class DoctrineDevotionalViewAssembler implements DevotionalViewAssembler
{
    private $topicViewAssembler;

    public function __construct(TopicViewAssembler $topicViewAssembler)
    {
        $this->topicViewAssembler = $topicViewAssembler;
    }

    public function assemble($devotional) : DevotionalView
    {
        return new DevotionalView(
            $devotional->id(),
            $devotional->title(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl() ? $devotional->audioUrl(): null,
            $this->assembleTopics($devotional->topics()),
            $devotional->status()->value(),
            $devotional->authorId(),
            $devotional->publisherId()
        );
    }

    /**
     * @param TopicId[] $topics
     * @return TopicView[]
     */
    private function assembleTopics(array $topics): array
    {
        return array_map(
            function (string $topicId) {
                return $this->topicViewAssembler->assemble($topicId);
            },
            $topics
        );
    }
}
