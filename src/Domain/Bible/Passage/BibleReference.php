<?php

namespace Appto\Domain\Bible\Passage;

use Appto\Domain\Bible\BookName;
use Appto\Domain\Bible\ChapterNumber;
use Appto\Domain\Bible\Translation;

class BibleReference
{
    private $bookName;
    private $chapterNumber;
    private $verseReference;
    private $translation;

    public function __construct(
        BookName $bookName,
        ChapterNumber $chapterNumber,
        VerseReference $verseReference,
        Translation $translation
    ) {
        $this->bookName = $bookName;
        $this->chapterNumber = $chapterNumber;
        $this->verseReference = $verseReference;
        $this->translation = $translation;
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

    public function translation() : Translation
    {
        return $this->translation;
    }
}
