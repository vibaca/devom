<?php

namespace Appto\Bible\Domain\BibleReference;

use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Devotional\Domain\Passage\Exception\InvalidVerseNumberReferenceObjectCollectionException;
use Appto\Devotional\Domain\Passage\Exception\InvalidVerseNumberReferenceCollectionAsStringException;
use Appto\Shared\Domain\Exception\DomainException;

class VerseNumberCollection implements VerseReference
{
    private const DELIMITER = ',';

    private $objects;

    /**
     * @var VerseNumberReference[] $objects
     */
    public function __construct(array $objects)
    {
        foreach ($objects as $object) {
            if (!$object instanceof VerseNumberReference) {
                throw new InvalidVerseNumberReferenceObjectCollectionException();
            }
            $this->objects[] = $object;
        }
    }

    public static function fromString(string $verseReference) : VerseReference
    {
        if (strpos($verseReference, self::DELIMITER) == false) {
            throw new InvalidVerseNumberReferenceCollectionAsStringException($verseReference);
        }

        try {
            $range   = explode(self::DELIMITER, $verseReference);
            $objects = array_map(function (string $verseNumber) {
                return new VerseNumberReference(new VerseNumber((int)$verseNumber));
            }, $range);

            return new self($objects);
        } catch (DomainException $exception) {
            throw new InvalidVerseNumberReferenceCollectionAsStringException($verseReference);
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
