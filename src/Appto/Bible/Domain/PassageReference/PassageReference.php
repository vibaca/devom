<?php

namespace Appto\Devotional\Domain\BibleReference;


use Appto\Devotional\Domain\Bible\BookName;
use Appto\Devotional\Domain\Bible\VersionId;
use Appto\Devotional\Domain\BibleReference\ChapterNumber;
use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Devotional\Domain\Passage\Exception\NotFoundVerseReferenceException;

class PassageReference
{
    private $bookName;
    private $chapterNumber;
    private $verseReference;
    private $versionId;

    /** Doctrine mapping verseReference */
    /** @var VerseNumberReference */
    private $verseNumber;
    //** @var  VerseNumberCollection*/
    private $verseNumbers;
    /** @var RangeOfVerseNumbers */
    private $rangeOfVerseNumbers;

    public function __construct(
        BookName $bookName,
        ChapterNumber $chapterNumber,
        VerseReference $verseReference,
        VersionId $versionId
    ) {
        $this->bookName       = $bookName;
        $this->chapterNumber  = $chapterNumber;
        $this->verseReference = $verseReference;
        $this->versionId      = $versionId;

        $this->setDoctrineVerseReference($verseReference);
    }

    /**
     * JUST to Initialize Doctrine mapping
     */
    private function setDoctrineVerseReference(VerseReference $verseReference) : void
    {
        if ($verseReference instanceof VerseNumberReference) {
            $this->verseNumber = $verseReference;
        } elseif ($verseReference instanceof RangeOfVerseNumbers) {
            $this->rangeOfVerseNumbers = $verseReference;
        } elseif ($verseReference instanceof VerseNumberCollection) {
            $this->verseNumbers = json_encode($verseReference->toArray());
        }
    }

    private function getDoctrineVerseReference() : VerseReference
    {
        $verseNum = $this->verseNumber->verseNumber();
        if (isset($verseNum->value)) {
            return $this->verseNumber;
        } elseif (isset($this->verseNumbers)) {
            $objects = array_map(function (int $number) {
                return new VerseNumberReference(new VerseNumber($number));
            },
                json_decode($this->verseNumbers));

            return new VerseNumberCollection($objects);

        } elseif (isset($this->rangeOfVerseNumbers)) {
            return $this->rangeOfVerseNumbers;
        }

        throw new NotFoundVerseReferenceException();
    }

    public function bookName() : BookName
    {
        return $this->bookName;
    }

    public function chapterNumber() : ChapterNumber
    {
        return $this->chapterNumber;
    }

    public function verseReference() : VerseReference
    {
        if (!$this->verseReference instanceof VerseReference) {
            $this->verseReference = $this->getDoctrineVerseReference();
        }

        return $this->verseReference;
    }

    public function versionId() : VersionId
    {
        return $this->versionId;
    }
}
