<?php

namespace Appto\Devotional\Domain\Topic;

class Topic
{
    private $id;
    private $title;

    public function __construct(TopicId $id, string $title)
    {
        $this->id    = $id;
        $this->title = $title;
    }

    public function id() : TopicId
    {
        return $this->id;
    }

    public function title() : string
    {
        return $this->title;
    }
}
