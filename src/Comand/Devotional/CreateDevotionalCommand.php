<?php

namespace Appto\Comand\Devotional;

use Appto\Domain\Bible\Passage\Passage;
use Appto\Domain\Devotional\DevotionalId;
use Appto\Domain\Publisher\AuthorId;
use Appto\Domain\Publisher\PublisherId;
use Appto\Domain\Topic\TopicId;
use Appto\Shared\Domain\Entry\Title;

class CreateDevotionalCommand
{
    private $devotionalId;
    private $title;
    private $passage;
    private $content;
    private $authorId;
    private $publisherId;
    private $topicIds;

    /**
     * @var TopicId[] $topicIds
     */
    public function __construct(
        DevotionalId $devotionalId,
        Title $title,
        Content $content,
        AuthorId $authorId,
        PublisherId $publisherId,
        array $topicIds,
        ?Passage $passage
    ) {
        $this->devotionalId = $devotionalId;
        $this->title = $title;
        $this->passage = $passage;
        $this->content = $content;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->topicIds = $topicIds;
    }

    public function devotionalId() : DevotionalId
    {
        return $this->devotionalId;
    }

    public function title() : Title
    {
        return $this->title;
    }

    public function passage() : ?Passage
    {
        return $this->passage;
    }

    public function content() : Content
    {
        return $this->content;
    }

    public function authorId() : AuthorId
    {
        return $this->authorId;
    }

    public function publisherId() : PublisherId
    {
        return $this->publisherId;
    }

    /**
     * @return TopicId[]
     */
    public function topicIds() : array
    {
        return $this->topicIds;
    }
}
