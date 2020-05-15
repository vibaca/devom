<?php

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\Nullable;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Devotional\Domain\Topic\TopicId;

class Devotional
{
    private $id;
    private $title;
    private $passage;
    private $content;
    private $bibleReading;
    private $audioUrl;
    private $authorId;
    private $publisherId;
    private $topics;
    private $status;

    /**
     * @var TopicId[] $topics
     */
    public function __construct(
        DevotionalId $id,
        Title $title,
        Content $content,
        ?string $bibleReading,
        ?Url $audioUrl,
        AuthorId $authorId,
        PublisherId $publisherId,
        Passage $passage,
        ?array $topics
) {
        $this->id = $id;
        $this->title = $title;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->content = $content;
        $this->bibleReading = $bibleReading;
        $this->audioUrl = $audioUrl;
        $this->passage = $passage;
        $this->status = DevotionalStatus::created();

        $this->topics = [];

        array_map(
            function (TopicId $topicId) {
                $this->addTopic($topicId);
            },
            $topics
        );

        //WIP record DevotionalCreated

    }

    public function addTopic(TopicId $topicId) : void
    {
        if (in_array($topicId, $this->topics)) {
            return;
        }
        array_push($this->topics, $topicId);

        //WIP: record TopicAdded
    }

    public function removeTopic(TopicId $topicId) : void
    {
        unset($this->topics[$topicId->value()]);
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

    public function doctrinePrePersist() : void
    {
        $this->topics = array_map(
            function (TopicId $topicId) {
                return $topicId->value();
            },
            $this->topics
        );
    }

    public function doctrinePostLoad() : void
    {
        $this->topics = array_map(
            function (string $topicId) {
                return new TopicId($topicId);
            },
            $this->topics
        );

        if($this->audioUrl instanceof Nullable && $this->audioUrl->isNull()){
            $this->audioUrl =  null;
        }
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

    public function bibleReading() : ?string
    {
        return $this->bibleReading;
    }

    public function audioUrl() : ?Url
    {
        return $this->audioUrl;
    }

    /**
     * @return TopicId[]
     */
    public function topics() : array
    {
        return $this->topics;
    }

    public function status() : DevotionalStatus
    {
        return $this->status;
    }
}
