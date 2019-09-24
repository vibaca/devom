<?php

namespace Appto\Tests\Unit\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommandHandler;
use Appto\Bible\Domain\Bible\BookName;
use Appto\Bible\Domain\Bible\ChapterNumber;
use Appto\Bible\Domain\Bible\VerseNumber;
use Appto\Bible\Domain\Bible\VersionId;
use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
use Appto\Devotional\Application\Command\Devotional\Definition\PassageReferenceDefinition;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Passage\PassageReference;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Passage\PassageText;
use Appto\Devotional\Domain\Topic\TopicId;
use Appto\Tests\Unit\Devotional\Domain\Devotional\DevotionalMother;
use Appto\Tests\Unit\Devotional\Infrastructure\Persistence\DevotionalRepositoryMock;
use Appto\Tests\Unit\HandlerUnitTest;

class CreateDevotionalCommandHandlerTest extends HandlerUnitTest
{
    protected $repository;

    protected function setUp() : void
    {
        $this->repository = $this->repository
            ? $this->repository
            : new DevotionalRepositoryMock($this->getMockBuilder(DevotionalRepository::class));

        $this->handler = $this->handler
            ? $this->handler
            : new CreateDevotionalCommandHandler($this->repository->mock());

        parent::setUp();
    }

    public function testCreateDevotionalSuccess() : void
    {
        $devotional = DevotionalMother::random();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->authorId(),
            $devotional->publisherId(),
            array_map(function (TopicId $topicId) {
                return $topicId->value();
            }, $devotional->topicIds()),
            null
        );

        $this->repository->itShouldSave($devotional);

        $this->handle($command);
    }

    public function testCreateDevotionalSuccessWithPassage() : void
    {
        $devotional = DevotionalMother::randomWithPassage();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->authorId(),
            $devotional->publisherId(),
            $devotional->topicIds(),
            new PassageDefinition(
                new PassageReferenceDefinition(
                    $devotional->passage()->reference()->bookName(),
                    $devotional->passage()->reference()->chapterNumber()->value(),
                    $devotional->passage()->reference()->verseReference(),
                    $devotional->passage()->reference()->versionId()
                ),
                $devotional->passage()->text()
            )
        );

        $this->repository->itShouldSave($devotional);

        $this->handle($command);
    }
}
