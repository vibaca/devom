<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Domain\Devotional\Content;
use Appto\Devotional\Domain\Devotional\Title;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Devotional\Domain\Topic\TopicId;
use Appto\Shared\Application\Command\Command;

class CreateDevotionalCommand implements Command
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
