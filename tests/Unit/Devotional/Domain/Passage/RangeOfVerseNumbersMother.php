<?php

namespace Appto\Tests\Unit\Devotional\Domain\Passage;

use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Devotional\Domain\Passage\RangeOfVerseNumbers;
use Appto\Devotional\Domain\Passage\VerseNumberReference;
use Appto\Tests\Unit\Mother;

class RangeOfVerseNumbersMother extends Mother
{
    public static function random() : RangeOfVerseNumbers
    {
        return new RangeOfVerseNumbers(
            new VerseNumberReference(new VerseNumber(self::faker()->randomNumber(1)+1)),
            new VerseNumberReference(new VerseNumber(self::faker()->randomNumber(2)+1))
        );
    }
}
