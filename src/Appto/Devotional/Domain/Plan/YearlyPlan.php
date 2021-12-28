<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\Domain\Devotional\AuthorId;
use Appto\Devotional\Domain\Devotional\PublisherId;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Appto\Common\Domain\Nullable;
use Appto\Common\Domain\Url\Url;

class YearlyPlan
{
    private $id;
    private $title;
    private $description;
    private $coverPhotoUrl;
    private $status;
    private $topicId;
    private $authorId;
    private $publisherId;
    private $dailyDevotionals;

    public function __construct(
        PlanId $id,
        Title $title,
        string $description,
        AuthorId $authorId,
        PublisherId $publisherId,
        TopicId $topicId,
        ?Url $coverPhotoUrl
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->coverPhotoUrl = $coverPhotoUrl;
        $this->status = PlanStatus::created();
        $this->topicId = $topicId;
        $this->authorId = $authorId;
        $this->publisherId = $publisherId;
        $this->dailyDevotionals = [];
    }

    public function unpublish(): void
    {
        if ($this->status()->isPublished()) {
            $this->status = PlanStatus::unpublished();
            return;
        }
        throw new CannotUnpublishPlanException($this);
    }

    public function publish(): void
    {
        if (
            $this->status()->isCreated()
            || $this->status()->isUnpublished()
        ) {
            $this->status = PlanStatus::published();
            return;
        }

        throw new CannotPublishPlanException($this);
    }

    public function addDailyDevotional(DevotionalId $devotionalId, ?int $day = null): void
    {
        $dailyDevotional = new DailyDevotional($devotionalId, $day ? new Day($day) : $this->nextDay());
        $this->assertDailyDevotional($dailyDevotional);
        $this->dailyDevotionals[$devotionalId->toString()] = $dailyDevotional;
    }

    private function nextDay(): Day
    {
        return $this->lastDailyDevotional()
            ? $this->lastDailyDevotional()->day()->add(1)
            : new Day(1);
    }

    private function lastDailyDevotional(): ?DailyDevotional
    {
        $this->doctrineCollectionToIndexedArray();

        $dailyDevotional = end($this->dailyDevotionals);
        return $dailyDevotional ? $dailyDevotional : null;
    }

    private function assertDailyDevotional(DailyDevotional $dailyDevotional): void
    {
        if ($this->dailyDevotional($dailyDevotional->devotionalId())) {
            throw new DevotionalIdAlreadyExistsException($dailyDevotional->devotionalId());
        }
        if (!$dailyDevotional->day()->equals($this->nextDay())) {
            throw new InvalidDevotionalDayException($dailyDevotional->day(), $this->nextDay());
        }
    }

    public function removeDailyDevotional(DevotionalId $devotionalId): void
    {
        if (!$this->dailyDevotional($devotionalId)) {
            throw new DailyDevotionalNotFoundException($devotionalId->toString());
        }

        if (
            $this->lastDailyDevotional()
            && $this->lastDailyDevotional()->devotionalId()->equals($devotionalId)
        ) {
            unset($this->dailyDevotionals[$devotionalId->toString()]);
            return;
        }

        $dailyDevotional = $this->dailyDevotional($devotionalId);
        unset($this->dailyDevotionals[$devotionalId->toString()]);

        /** @var DailyDevotional $item */
        foreach ($this->dailyDevotionals as $idx => $item) {
            if ($item->day()->greaterThan($dailyDevotional->day())) {
                $this->dailyDevotionals[$idx] = new DailyDevotional($item->devotionalId(), $item->day()->decrement());
            }
        }
    }

    public function dailyDevotional(DevotionalId $devotionalId): ?DailyDevotional
    {
        $this->doctrineCollectionToIndexedArray();
        return $this->dailyDevotionals[$devotionalId->toString()] ?? null;
    }

    public function doctrinePostLoad(): void
    {
        if ($this->coverPhotoUrl instanceof Nullable && $this->coverPhotoUrl->isNull()) {
            $this->coverPhotoUrl = null;
        }
    }

    private function doctrineCollectionToIndexedArray(): void
    {
        if (is_array($this->dailyDevotionals)) {
            return;
        }

        $items = $this->dailyDevotionals;
        $this->dailyDevotionals = [];
        /** @var DailyDevotional $item */
        foreach ($items as $item) {
            $this->dailyDevotionals[$item->devotionalId()->toString()] = $item;
        }
    }

    public function changeTitle(Title $title): void
    {
        if ($this->title->equals($title)) {
            return;
        }
        $this->title = $title;
    }

    public function changeDescription(string $description): void
    {
        if ($this->description == $description) {
            return;
        }
        $this->description = $description;
    }

    public function changeTopic(TopicId $topicId): void
    {
        if ($this->topicId->equals($topicId)) {
            return;
        }
        $this->topicId = $topicId;
    }

    public function changeCoverPhotoUrl(Url $coverPhotoUrl): void
    {
        if ($this->coverPhotoUrl() && $this->coverPhotoUrl()->equals($coverPhotoUrl)) {
            return;
        }
        $this->coverPhotoUrl = $coverPhotoUrl;
    }

    public function id(): PlanId
    {
        return $this->id;
    }

    public function title(): Title
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    public function coverPhotoUrl(): ?Url
    {
        return $this->coverPhotoUrl;
    }

    public function status(): PlanStatus
    {
        return $this->status;
    }

    public function topicId(): TopicId
    {
        return $this->topicId;
    }

    public function authorId(): AuthorId
    {
        return $this->authorId;
    }

    public function publisherId(): PublisherId
    {
        return $this->publisherId;
    }

    /**
     * @return DailyDevotional[]
     */
    public function dailyDevotionals(): array
    {
        return $this->dailyDevotionals;
    }
}
