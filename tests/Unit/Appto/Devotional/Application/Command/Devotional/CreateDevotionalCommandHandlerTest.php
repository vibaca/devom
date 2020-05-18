<?php

namespace Test\Unit\Appto\Devotional\Application\Command\Devotional;

use Appto\Common\Infrastructure\PHPUnit\HandlerUnitTest;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommandHandler;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Topic\Topic;
use Appto\Devotional\View\Devotional\PassageView;
use Test\Unit\Appto\Devotional\Domain\Devotional\DevotionalMother;
use Test\Unit\Appto\Devotional\Infrastructure\Persistence\DevotionalRepositoryMock;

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

    public function testShouldCreateDevotionalWithoutTopics() : void
    {
        $devotional = DevotionalMother::randomWithTopics([]);

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics(),
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalWithoutBibleReading() : void
    {
        $devotional = DevotionalMother::randomWithBibleReading(null);

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics(),
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalWithoutAudioUrl() : void
    {
        $devotional = DevotionalMother::randomWithAudioUrl(null);

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics(),
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalWithAllData() : void
    {
        $devotional = DevotionalMother::random();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageView($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics()
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }
}
