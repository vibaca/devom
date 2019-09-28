<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use Appto\Shared\Application\Command\Command;

class CreateDevotionalCommand implements Command
{
    private $devotionalId;
    private $title;
    private $passage;
    private $content;
    private $authorId;
    private $publisherId;
    private $topics;

    /**
     * @var null|TopicDefinition[] $topics
     */
    public function __construct(
        string $devotionalId,
        string $title,
        string $content,
        string $authorId,
        string $publisherId,
        ?PassageDefinition $passage,
        ?array $topics
    ) {
        $this->devotionalId = $devotionalId;
        $this->title        = $title;
        $this->passage      = $passage;
        $this->content      = $content;
        $this->authorId     = $authorId;
        $this->publisherId  = $publisherId;
        $this->topics       = $topics;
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

    /**
     * @return null|TopicDefinition[]
     */
    public function topics(): ?array
    {
        return $this->topics;
    }
}
