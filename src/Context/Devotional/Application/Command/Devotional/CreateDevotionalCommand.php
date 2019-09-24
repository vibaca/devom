<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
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
        string $devotionalId,
        string $title,
        string $content,
        string $authorId,
        string $publisherId,
        array $topicIds,
        ?PassageDefinition $passage
    ) {
        $this->devotionalId = $devotionalId;
        $this->title = $title;
        $this->passage = $passage;
        $this->content = $content;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->topicIds = $topicIds;
    }

    public function devotionalId() : string
    {
        return $this->devotionalId;
    }

    public function title() : string
    {
        return $this->title;
    }

    public function passage() : ?PassageDefinition
    {
        return $this->passage;
    }

    public function content() : string
    {
        return $this->content;
    }

    public function authorId() : string
    {
        return $this->authorId;
    }

    public function publisherId() : string
    {
        return $this->publisherId;
    }

    public function topicIds()
    {
        return $this->topicIds;
    }
}
