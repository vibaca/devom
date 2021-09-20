<?php

declare(strict_types=1);

namespace Appto\Devotional\Domain\Plan;

use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\Domain\Devotional\AuthorId;
use Appto\Devotional\Domain\Devotional\PublisherId;
use Appto\Devotional\Domain\Plan\Exception\DevotionalIdAlreadyExistsException;
use Appto\Devotional\Domain\Plan\Exception\CannotRemoveDevotionalDoesNotTheLastException;
use Appto\Devotional\Domain\Plan\Exception\InvalidDevotionalDayException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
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
        $this->dailyDevotionals = new ArrayCollection();
    }

    public function addDailyDevotional(DevotionalId $devotionalId, ?int $day = null): void
    {
        $dailyDevotional = new DailyDevotional($devotionalId, $day ? new Day($day) : $this->nextDay());
        $this->assertDailyDevotional($dailyDevotional);
        $this->dailyDevotionals->add($dailyDevotional);
    }

    private function nextDay(): Day
    {
        $nextDay = $this->dailyDevotionals->last()
            ? $this->dailyDevotionals->last()->day()->add(1)
            : new Day(1);

        return $nextDay;
    }

    private function assertDailyDevotional(DailyDevotional $dailyDevotional): void
    {
        $this->assertDay($dailyDevotional);

        /** @var DailyDevotional $devotional */
        foreach ($this->dailyDevotionals as $devotional) {
            if ($devotional->devotionalId()->equals($dailyDevotional->devotionalId())) {
                throw new DevotionalIdAlreadyExistsException($dailyDevotional->devotionalId());
            }
        }
    }

    private function assertDay(DailyDevotional $dailyDevotional): void
    {
        if ($this->dailyDevotionals->isEmpty() && $dailyDevotional->day()->value() != 1) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }
        if (
            $this->dailyDevotionals()->last()
            && $this->dailyDevotionals()->last()->day()->value() != $dailyDevotional->day()->value() - 1
        ) {
            throw new InvalidDevotionalDayException($dailyDevotional->day());
        }
    }

    public function removeDailyDevotional(DevotionalId $devotionalId): void
    {
        /** @var DailyDevotional $dailyDevotional */
        $dailyDevotional = $this->dailyDevotionals()->last();

        if (false === $dailyDevotional) {
            throw new DailyDevotionalNotFoundException($devotionalId->toString());
        }

        if ($dailyDevotional->devotionalId()->equals($devotionalId)) {
            $this->dailyDevotionals()->removeElement($dailyDevotional);
            return;
        }

        $dailyDevotional = $this->dailyDevotional($devotionalId);
        throw new CannotRemoveDevotionalDoesNotTheLastException($dailyDevotional->devotionalId());
    }

    private function dailyDevotional(DevotionalId $devotionalId): DailyDevotional
    {
        foreach ($this->dailyDevotionals as $dailyDevotional) {
            if ($dailyDevotional->devotionalId()->equals($devotionalId)) {
                return $dailyDevotional;
            }
        }

        throw new DailyDevotionalNotFoundException($devotionalId->toString());
    }

    public function doctrinePostLoad(): void
    {
        if ($this->coverPhotoUrl instanceof Nullable && $this->coverPhotoUrl->isNull()) {
            $this->coverPhotoUrl = null;
        }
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
     * @return DailyDevotional[]|Collection
     */
    public function dailyDevotionals(): Collection
    {
        return $this->dailyDevotionals;
    }
}
