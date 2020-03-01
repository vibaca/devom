<?php

namespace Appto\Tests\Unit\Devotional\Domain\Passage;

use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Tests\Unit\Mother;

class VerseNumberMother extends Mother
{
    public static function random() : VerseNumber
    {
        return new VerseNumber(self::faker()->randomNumber(2)+1);
    }
}
