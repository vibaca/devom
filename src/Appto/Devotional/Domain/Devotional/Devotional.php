<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Devotional;

use Appto\Common\Domain\EventSource\AggregateRoot;
use Appto\Common\Domain\Nullable;
use Appto\Common\Domain\Url\Url;
use Appto\Common\Domain\DateTime\DateTime;

class Devotional extends AggregateRoot
{
    private $id;
    private Title $title;
    private Passage $passage;
    private Content $content;
    private $bibleReading;
    private $audioUrl;
    private $authorId;
    private $publisherId;
    private $topics;
    private $status;
    private $createdAt;
    private $updatedAt;

    /**
     * @var TopicId[] $topics
     */
    public function __construct(
        DevotionalId $id,
        Title $title,
        Content $content,
        ?BibleReference $bibleReading,
        ?Url $audioUrl,
        AuthorId $authorId,
        PublisherId $publisherId,
        Passage $passage,
        ?array $topics,
        ?DateTime $createdAt = null
    ) {
        $createdAt = $createdAt ?? DateTime::now();

        $this->record(new DevotionalCreated(
            $id,
            $title,
            $content,
            $bibleReading,
            $audioUrl,
            $authorId,
            $publisherId,
            $passage,
            $topics,
            DevotionalStatus::created(),
            $createdAt
        ));
    }

    protected function applyDevotionalCreated(DevotionalCreated $event): void
    {
        $this->id = $event->id();
        $this->title = $event->title();
        $this->authorId = $event->authorId();
        $this->publisherId = $event->publisherId();
        $this->content = $event->content();
        $this->bibleReading = $event->bibleReading();
        $this->audioUrl = $event->audioUrl();
        $this->passage = $event->passage();
        $this->status = $event->status();
        $this->createdAt = $event->createdAt();
        $this->updatedAt = $event->createdAt();

        $this->topics = [];
        array_map(function (TopicId $topicId) {
            $this->topics[$topicId->value()] = $topicId;
        },
            $event->topics());
    }

    public function addTopic(TopicId $topicId): void
    {
        if ($this->hasTopic($topicId)) {
            return;
        }
        $this->topics[$topicId->value()] = $topicId;
        $this->updateDate();
        //WIP: record TopicAdded
    }

    public function removeTopic(TopicId $topicId): void
    {
        unset($this->topics[$topicId->value()]);
    }

    public function changeTitle(Title $title): void
    {
        if ($this->title->equals($title)) {
            return;
        }
        $this->title = $title;
        $this->updateDate();
    }

    public function changePassage(Passage $passage): void
    {
        if ($this->passage->equals($passage)) {
            return;
        }
        $this->passage = $passage;
        $this->updateDate();
    }

    public function changeContent(Content $content): void
    {
        if ($this->content->equals($content)) {
            return;
        }
        $this->content = $content;
        $this->updateDate();
    }

    public function changeBibleReading(BibleReference $reference): void
    {
        if ($this->bibleReading() && $this->bibleReading()->equals($reference)) {
            return;
        }
        $this->bibleReading = $reference;
        $this->updateDate();
    }

    private function updateDate(): void
    {
        $this->updatedAt = DateTime::now();
    }

    private function hasTopic(TopicId $topicId): bool
    {
        return isset($this->topics[$topicId->value()]);
    }

    public function publish(): void
    {
        if (!$this->status->isApproved()) {
            return;
        }
        $this->status = DevotionalStatus::published();

        //WIP record DevotionalPublished
    }

    public function isPublished(): bool
    {
        return $this->status->isPublished();
    }

    public function doctrinePrePersist(): void
    {
        $this->topics = array_map(
            function (TopicId $topicId) {
                return $topicId->value();
            },
            array_values($this->topics)
        );
    }

    public function doctrinePostLoad(): void
    {
        $topics = $this->topics;
        $this->topics = [];
        array_map(
            function (string $topicId) {
                $this->topics[$topicId] = new TopicId($topicId);
            },
            $topics
        );

        if ($this->audioUrl instanceof Nullable && $this->audioUrl()->isNull()) {
            $this->audioUrl = null;
        }
        if ($this->bibleReading instanceof Nullable && $this->bibleReading()->isNull()) {
            $this->bibleReading = null;
        }
    }

    public function id(): DevotionalId
    {
        return $this->id;
    }

    public function title(): Title
    {
        return $this->title;
    }

    public function passage(): Passage
    {
        return $this->passage;
    }

    public function authorId(): AuthorId
    {
        return $this->authorId;
    }

    public function publisherId(): PublisherId
    {
        return $this->publisherId;
    }

    public function content(): Content
    {
        return $this->content;
    }

    public function bibleReading(): ?BibleReference
    {
        return $this->bibleReading;
    }

    public function audioUrl(): ?Url
    {
        return $this->audioUrl;
    }

    /**
     * @return TopicId[]
     */
    public function topics(): array
    {
        return $this->topics;
    }

    public function status(): DevotionalStatus
    {
        return $this->status;
    }

    public function createdAt(): DateTime
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTime
    {
        return $this->updatedAt;
    }
}
