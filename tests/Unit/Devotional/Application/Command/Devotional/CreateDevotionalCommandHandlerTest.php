<?php

namespace Appto\Tests\Unit\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommand;
use Appto\Devotional\Application\Command\Devotional\CreateDevotionalCommandHandler;
use Appto\Devotional\Domain\Bible\BookName;
use Appto\Devotional\Domain\Bible\ChapterNumber;
use Appto\Devotional\Domain\Bible\VerseNumber;
use Appto\Devotional\Domain\Bible\VersionId;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Passage\BibleReference;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Passage\PassageText;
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
            $devotional->topicIds(),
            $devotional->passage()
        );

        $this->repository->itShouldSave($devotional);

        $this->handle($command);
    }

    public function testCreateDevotionalSuccessWithPassage() : void
    {
//        $devotional = DevotionalMother::randomWithPassage(
//            new Passage(
//                new BibleReference(
//                    new BookName($this->faker->word),
//                    new ChapterNumber($this->faker->randomNumber()),
//                    new VerseNumber($this->faker->randomNumber()),
//                    new VersionId($this->faker->word)
//                ),
//                new PassageText($this->faker->text)
//            )
//        );
        $devotional = DevotionalMother::randomWithPassage();

        $command = new CreateDevotionalCommand(
            $devotional->id(),
            $devotional->title(),
            $devotional->content(),
            $devotional->authorId(),
            $devotional->publisherId(),
            $devotional->topicIds(),
            $devotional->passage()
        );

        $this->repository->itShouldSave($devotional);

        $this->handle($command);
    }
}
