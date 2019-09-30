<?php

namespace Appto\Tests\Unit\Shared\Domain\Collection;

use Appto\Tests\Unit\Mother;

class CollectionMother extends Mother
{
    public static function elements(Callable $objectMother, int $count=3)
    {
        $elements = [];
        $i = 0;
        while ($i < $count) {
            $elements[] = call_user_func($objectMother);
            $i++;
        }

        return $elements;
    }

    public static function randomFor(string $collectionFQNS, Callable $objectMother, int $count=10)
    {
//        $objects = [];
//        $i = 0;
//        while ($i < $count) {
//            $objects[] = call_user_func($objectMother);
//            $i++;
//        }

//        return new $collectionFQNS($objects);
        return new $collectionFQNS(self::elements($objectMother, $count));
    }
}
