<?php

namespace Appto\Tests\Unit\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommandHandler;
use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Topic\Topic;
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
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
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
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics(),
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalAudioUrlWithHttp() : void
    {
        $devotional = DevotionalMother::randomWithAudioUrl('http://www.bible.com');

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics(),
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }

    public function testShouldCreateDevotionalAudioUrlWithHttps() : void
    {
        $devotional = DevotionalMother::randomWithAudioUrl('https://www.bible.com');

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->bibleReading(),
            $devotional->audioUrl(),
            $devotional->authorId(),
            $devotional->publisherId(),
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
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
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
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
            new PassageDefinition($devotional->passage()->text(), $devotional->passage()->reference()),
            $devotional->topics()
        );

        $this->repository->itShouldSave($devotional);

        ($this->handler)($command);
    }
}
