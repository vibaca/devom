<?php

namespace Appto\Devotional\Domain\Topic;

use Appto\Shared\Domain\Entry\Title;

class Topic
{
    private $id;
    private $title;

    public function __construct(TopicId $id, Title $title)
    {
        $this->id = $id;
        $this->title = $title;
    }

    public function id() : TopicId
    {
        return $this->id;
    }

    public function title() : Title
    {
        return $this->title;
    }
}
