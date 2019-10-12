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
use Appto\Devotional\Application\Command\Topic\Definition\TopicDefinition;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Topic\Topic;
use Appto\Tests\Unit\Devotional\Domain\Devotional\DevotionalMother;
use Appto\Tests\Unit\Devotional\Infrastructure\Persistence\DevotionalRepositoryMock;
use Appto\Tests\Unit\HandlerUnitTest;
use Doctrine\Common\Collections\Collection;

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

    public function testShouldCreateDevotionalWithoutPassage() : void
    {
        $devotional = DevotionalMother::random();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->authorId(),
            $devotional->publisherId(),
            null,
            $this->topicDefinitions($devotional->topics())
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalWithAllData() : void
    {
        $devotional = DevotionalMother::randomWithPassage();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageDefinition(
                new PassageReferenceDefinition(
                    $devotional->passage()->reference()->bookName(),
                    $devotional->passage()->reference()->chapterNumber()->value(),
                    $devotional->passage()->reference()->verseReference(),
                    $devotional->passage()->reference()->versionId()
                ),
                $devotional->passage()->text()
            ),
            $this->topicDefinitions($devotional->topics())
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    private function topicDefinitions(Collection $topics) : array
    {
        return array_map(function (Topic $topic) {
            return new TopicDefinition($topic->id(), $topic->title());
        }, $topics->toArray());
    }
}
