<?php

namespace Appto\Devotional\Domain\Passage;

interface VerseReference
{
    public function __toString() : string;
    public static function fromString(string $verseReference): self;
}
