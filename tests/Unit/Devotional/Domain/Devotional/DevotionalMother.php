<?php

namespace Appto\Tests\Unit\Devotional\Domain\Devotional;

use Appto\Devotional\Domain\Bible\BookName;
use Appto\Devotional\Domain\Bible\VersionId;
use Appto\Devotional\Domain\BibleReference\ChapterNumber;
use Appto\Devotional\Domain\Devotional\Content;
use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Devotional\Title;
use Appto\Devotional\Domain\Passage\PassageReference;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Passage\PassageText;
use Appto\Devotional\Domain\Passage\VerseNumberCollection;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Devotional\Domain\Topic\TopicId;
use Appto\Tests\Unit\Devotional\Domain\Passage\RangeOfVerseNumbersMother;
use Appto\Tests\Unit\Devotional\Domain\Passage\VerseNumberMother;
use Appto\Tests\Unit\Devotional\Domain\Passage\VerseNumberReferenceMother;
use Appto\Tests\Unit\Mother;
use Appto\Tests\Unit\Shared\Domain\Collection\CollectionMother;

class DevotionalMother extends Mother
{
    public static function create(
        string $id,
        string $title,
        string $content,
        string $authorId,
        string $publisherId,
        array $topicIds,
        ?Passage $passage
    ) : Devotional {
        return new Devotional(
            new DevotionalId($id),
            new Title($title),
            new Content($content),
            new AuthorId($authorId),
            new PublisherId($publisherId),
            array_map(
                function (string $uuid) {
                    return new TopicId($uuid);
                },
                $topicIds
            ),
            $passage
        );
    }

    public static function random() : Devotional
    {
        return self::create(
            self::faker()->uuid,
            self::faker()->title,
            self::faker()->paragraph,
            self::faker()->uuid,
            self::faker()->uuid,
            [
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
            ],
            null
        );
    }

    public static function randomWithPassage(?Passage $passage = null) : Devotional
    {
        return self::create(
            self::faker()->uuid,
            self::faker()->title,
            self::faker()->paragraph,
            self::faker()->uuid,
            self::faker()->uuid,
            [
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
                self::faker()->unique()->uuid,
            ],
            $passage ??
            new Passage(
                new PassageReference(
                    new BookName(self::faker()->word),
                    new ChapterNumber(self::faker()->randomNumber()),
                    self::faker()->randomElement(
                        [
                            VerseNumberReferenceMother::random(),
                            RangeOfVerseNumbersMother::random(),
                            CollectionMother::randomFor(
                                VerseNumberCollection::class,
                                [VerseNumberReferenceMother::class, 'random']
                            ),
                        ]
                    ),
                    new VersionId(self::faker()->word)
                ),
                new PassageText(self::faker()->text)
            )
        );
    }
}
