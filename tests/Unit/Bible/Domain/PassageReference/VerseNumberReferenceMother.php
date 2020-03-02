<?php

namespace Appto\Tests\Unit\Bible\Domain\PassageReference;

use Appto\Bible\Domain\PassageReference\VerseNumberReference;
use Appto\Tests\Unit\Mother;

class VerseNumberReferenceMother extends Mother
{
    public static function random() : VerseNumberReference
    {
        return new VerseNumberReference(VerseNumberMother::random());
    }
}
