<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Devotional\Domain\Topic\Topic;
use Appto\Devotional\Domain\Topic\TopicId;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

class Devotional
{
    private $id;
    private $title;
    private $passage;
    private $content;
    private $authorId;
    private $publisherId;
    private $topics;
    private $status;

    /**
     * @var null|TopicDefinition[] $topics
     */
    public function __construct(
        DevotionalId $id,
        Title $title,
        Content $content,
        AuthorId $authorId,
        PublisherId $publisherId,
        ?Passage $passage,
        ?array $topics
    ) {
        $this->id          = $id;
        $this->title       = $title;
        $this->authorId    = $authorId;
        $this->publisherId = $publisherId;
        $this->content     = $content;
        $this->passage     = $passage;
        $this->status      = DevotionalStatus::created();

        $this->topics = new ArrayCollection();

        if ($topics) {
            array_map(function (TopicDefinition $topicDefinition) {
                $this->addTopic($topicDefinition->id, $topicDefinition->title);
            }, $topics);
        }

        //WIP record DevotionalCreated

    }

    public function addTopic(string $topicId, string $title) : void
    {
//        $this->topics->add(new Topic($topicId, $title));
        $this->topics->set($topicId, new Topic(new TopicId($topicId), $title));

        //WIP: record TopicAdded
    }

    public function removeTopic(TopicId $topicId) : void
    {
        $this->topics->remove($topicId->value());
    }

    public function publish() : void
    {
        if (!$this->status->isApproved()) {
            return;
        }
        $this->status = DevotionalStatus::published();

        //WIP record DevotionalPublished
    }

    public function isPublished() : bool
    {
        return $this->status->isPublished();
    }


    public function id() : DevotionalId
    {
        return $this->id;
    }

    public function title() : Title
    {
        return $this->title;
    }

    public function passage() : ?Passage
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

    /**
     * @return Collection|Topic[]
     */
    public function topics() : ?Collection
    {
        return $this->topics;
    }

    public function status() : DevotionalStatus
    {
        return $this->status;
    }
}
