<?php

namespace Appto\Tests\Unit\Bible\Domain\PassageReference;

use Appto\Bible\Domain\BibleReference\VerseNumber;
use Appto\Bible\Domain\PassageReference\RangeOfVerseNumbers;
use Appto\Bible\Domain\PassageReference\VerseNumberReference;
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
