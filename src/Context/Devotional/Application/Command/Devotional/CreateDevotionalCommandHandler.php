<?php

namespace Appto\Devotional\Application\Command\Devotional;

use Appto\Devotional\Application\Command\Devotional\Definition\PassageDefinition;
use Appto\Devotional\Domain\Bible\BookName;
use Appto\Devotional\Domain\Bible\VersionId;
use Appto\Devotional\Domain\BibleReference\ChapterNumber;
use Appto\Devotional\Domain\Devotional\Content;
use Appto\Devotional\Domain\Devotional\Devotional;
use Appto\Devotional\Domain\Devotional\DevotionalId;
use Appto\Devotional\Domain\Devotional\DevotionalRepository;
use Appto\Devotional\Domain\Devotional\Title;
use Appto\Devotional\Domain\Passage\Passage;
use Appto\Devotional\Domain\Passage\PassageReference;
use Appto\Devotional\Domain\Passage\PassageText;
use Appto\Devotional\Domain\Passage\RangeOfVerseNumbers;
use Appto\Devotional\Domain\Passage\VerseNumberReference;
use Appto\Devotional\Domain\Passage\VerseReference;
use Appto\Devotional\Domain\Publisher\AuthorId;
use Appto\Devotional\Domain\Publisher\PublisherId;
use Appto\Devotional\Domain\Topic\TopicId;
use Appto\Shared\Application\Command\AbstractCommandHandler;
use Appto\Shared\Application\Command\Command;
use Appto\Shared\Domain\Exception\DomainException;

class CreateDevotionalCommandHandler extends AbstractCommandHandler
{
    private $devotionalRepository;

    public function __construct(DevotionalRepository $devotionalRepository)
    {
        $this->devotionalRepository = $devotionalRepository;
    }

    /**
     * @param CreateDevotionalCommand $command
     */
    public function handle(Command $command) : void
    {

        $this->devotionalRepository->save(
            new Devotional(
                new DevotionalId($command->devotionalId()),
                new Title($command->title()),
                new Content($command->content()),
                new AuthorId($command->authorId()),
                new PublisherId($command->publisherId()),
                array_map(function (string $topicId) {
                    return new TopicId($topicId);
                }, $command->topicIds()),
                !empty($command->passage())
                    ? $this->assemblePassage($command->passage())
                    : null
            )
        );
    }

    private function assemblePassage(PassageDefinition $passageDefinition) : Passage
    {
        $verseReference = null;
        foreach ($this->verseReferenceClasses(VerseReference::class) as $class) {
            try {
                $verseReference = $class::fromString($passageDefinition->reference->verseReference);
                break;
            } catch (DomainException $exception) {

            }
        }

        return new Passage(
            new PassageReference(
                new BookName($passageDefinition->reference->bookName),
                new ChapterNumber($passageDefinition->reference->chapterNumber),
                $verseReference,
                new VersionId($passageDefinition->reference->versionId)
            ),
            new PassageText($passageDefinition->text)
        );
    }

    private function verseReferenceClasses(string $interfaceName)
    {
        return array_filter(
            get_declared_classes(),
            function ($className) use ($interfaceName) {
                return in_array($interfaceName, class_implements($className));
            }
        );
    }
}
