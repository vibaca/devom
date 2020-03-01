<?php

namespace Appto\Bible\Domain\BibleReference;

use Appto\Devotional\Domain\BibleReference\VerseNumber;
use Appto\Devotional\Domain\Passage\Exception\InvalidRangeOfVerseNumbersReferenceAsStringException;

class RangeOfVerseNumbers implements VerseReference
{
    private const DELIMITER = '-';
    private $from;
    private $to;

    public function __construct(VerseNumberReference $from, VerseNumberReference $to)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    public static function fromString(string $verseReference) : VerseReference
    {
        if (strpos($verseReference, self::DELIMITER) == false) {
            throw new InvalidRangeOfVerseNumbersReferenceAsStringException($verseReference);
        }

        try {
            $range = explode(self::DELIMITER, $verseReference);

            return new self(
                new VerseNumberReference(new VerseNumber((int)$range[0])),
                new VerseNumberReference(new VerseNumber((int)$range[1]))
            );
        } catch (\Exception $exception) {
            throw new InvalidRangeOfVerseNumbersReferenceAsStringException($verseReference);
        }
    }

    public function from() : VerseNumberReference
    {
        return $this->from;
    }

    public function to() : VerseNumberReference
    {
        return $this->to;
    }

    public function __toString() : string
    {
        return $this->from.SELF::DELIMITER.$this->to;
    }
}
