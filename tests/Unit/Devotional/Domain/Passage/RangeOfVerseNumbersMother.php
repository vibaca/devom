<?php

namespace Appto\Tests\Unit\Devotional\Domain\Passage;

use Appto\Devotional\Domain\Bible\VerseNumber;
use Appto\Devotional\Domain\Passage\RangeOfVerseNumbers;
use Appto\Tests\Unit\Mother;

class RangeOfVerseNumbersMother extends Mother
{
    public static function random() : RangeOfVerseNumbers
    {
        return new RangeOfVerseNumbers(
            new VerseNumber(self::faker()->randomNumber(1)+1),
            new VerseNumber(self::faker()->randomNumber(2)+1)
        );
    }
}
