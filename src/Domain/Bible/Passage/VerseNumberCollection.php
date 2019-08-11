<?php

namespace Appto\Domain\Bible\Passage;

use Appto\Domain\Bible\VerseNumber;

class VerseNumberCollection implements VerseReference
{
    private $objects;

    /**
     * @var VerseNumber[] $objects
     */
    public function __construct(array $objects)
    {
        $this->objects[] = $objects;
    }


    public function __toString() : string
    {
        return implode(',' ,$this->objects);
    }
}
