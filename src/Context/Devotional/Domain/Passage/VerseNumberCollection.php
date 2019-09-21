<?php

namespace Appto\Devotional\Domain\Passage;

use Appto\Devotional\Domain\Passage\Exception\InvalidVerseNumberCollectionException;

class VerseNumberCollection implements VerseReference
{
    private $objects;

    /**
     * @var VerseNumber[] $objects
     */
    public function __construct(array $objects)
    {
        foreach ($objects as $object) {
            if (!$object instanceof VerseNumberReference) {
                throw new InvalidVerseNumberCollectionException();
            }
            $this->objects[] = $objects;
        }
    }

    public function className() : string
    {
        return VerseNumberReference::class;
    }

    public function __toString() : string
    {
        return implode(',', $this->objects);
    }

    public function toArray() : array
    {
        return array_map(function (VerseNumberReference $verseNumberReference) {
            return $verseNumberReference->verseNumber()->value();
        }, $this->objects);
    }
}
