<?php

namespace Appto\Devotional\Domain\BibleReference;

use Appto\Devotional\Domain\BibleReference\Exception\InvalidChapterNumberException;
use Appto\Shared\Domain\IntegerValueObject;

class ChapterNumber extends IntegerValueObject
{
    protected function guard(int $value) : void
    {
        if($value <= 0){
            throw new InvalidChapterNumberException($value);
        }
    }
}
