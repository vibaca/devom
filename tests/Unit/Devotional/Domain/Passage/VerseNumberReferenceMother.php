<?php

namespace Appto\Tests\Unit\Devotional\Domain\Passage;

use Appto\Devotional\Domain\Passage\VerseNumberReference;
use Appto\Tests\Unit\Mother;

class VerseNumberReferenceMother extends Mother
{
    public static function random() : VerseNumberReference
    {
        return new VerseNumberReference(VerseNumberMother::random());
    }
}
