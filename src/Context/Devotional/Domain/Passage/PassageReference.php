<?php

namespace Appto\Devotional\Domain\Passage;


use Appto\Devotional\Domain\Bible\BookName;
use Appto\Devotional\Domain\Bible\VersionId;
use Appto\Devotional\Domain\BibleReference\ChapterNumber;

class PassageReference
{
    private $bookName;
    private $chapterNumber;
    private $verseReference;
    private $versionId;

    public function __construct(
        BookName $bookName,
        ChapterNumber $chapterNumber,
        VerseReference $verseReference,
        VersionId $versionId
    ) {
        $this->bookName = $bookName;
        $this->chapterNumber = $chapterNumber;
        $this->verseReference = $verseReference;
        $this->versionId = $versionId;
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
        return $this->verseReference;
    }

    public function versionId() : VersionId
    {
        return $this->versionId;
    }
}
