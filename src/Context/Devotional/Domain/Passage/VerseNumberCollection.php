<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Devotional\Domain\Bible\VerseNumber;

class VerseNumberCollection implements VerseReference
{
    private $objects;

    /**
     * @var VerseNumber[] $objects
     */
    public function __construct(array $objects)
    {
        //WIP Guard
        $this->objects[] = $objects;
    }


    public function __toString() : string
    {
        return implode(',' ,$this->objects);
    }
}
