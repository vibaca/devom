<?php

declare(strict_types=1);

namespace Test\Unit\Appto\Devotional\Domain\Plan;

use Appto\Common\Domain\DateTime\Year;
use Appto\Common\Infrastructure\PHPUnit\Mother;
use Appto\Devotional\Domain\Devotional\TopicId;
use Appto\Devotional\Domain\Plan\PlanId;
use Appto\Devotional\Domain\Plan\YearlyPlan;
use Appto\Devotional\Domain\Plan\Title;
use Appto\Devotional\Domain\Devotional\AuthorId;
use Appto\Devotional\Domain\Devotional\PublisherId;
use Appto\Common\Domain\Url\Url;

class YearlyPlanMother extends Mother
{
    public static function create(
        string $id,
        string $title,
        string $description,
        string $authorId,
        string $publisherId,
        string $topicId,
        ?string $coverPhotoUrl
    ): YearlyPlan {
        return new YearlyPlan(
            new PlanId($id),
            new Title($title),
            $description,
            new AuthorId($authorId),
            new PublisherId($publisherId),
            new TopicId($topicId),
            $coverPhotoUrl ? new Url($coverPhotoUrl) : null
        );
    }

    public static function random(): YearlyPlan
    {
        return self::create(
            self::faker()->uuid,
            self::faker()->title,
            self::faker()->paragraph,
            self::faker()->uuid,
            self::faker()->uuid,
            self::faker()->uuid,
            self::faker()->url
        );
    }
}
