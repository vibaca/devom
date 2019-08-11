<?php

namespace Appto\Domain\Devotional;

use Appto\Domain\Bible\Passage\Passage;
use Appto\Domain\Publisher\AuthorId;
use Appto\Domain\Publisher\PublisherId;
use Appto\Domain\Topic\TopicId;
use Appto\Shared\Domain\Entry\Title;

class Devotional
{
    private $id;
    private $title;
    private $passage;
    private $content;
    private $authorId;
    private $publisherId;
    private $topicId;

    public function __construct(
        DevotionalId $id,
        Title $title,
        Content $content,
        AuthorId $authorId,
        PublisherId $publisherId,
        TopicId $topicId,
        ?Passage $passage
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->content = $content;
        $this->topicId = $topicId;
        $this->passage = $passage;
    }

    public function id() : DevotionalId
    {
        return $this->id;
    }

    public function title() : Title
    {
        return $this->title;
    }

    public function passage() : Passage
    {
        return $this->passage;
    }

    public function authorId() : AuthorId
    {
        return $this->authorId;
    }

    public function publisherId() : PublisherId
    {
        return $this->publisherId;
    }

    public function content() : Content
    {
        return $this->content;
    }

    public function topicId() : TopicId
    {
        return $this->topicId;
    }
}
