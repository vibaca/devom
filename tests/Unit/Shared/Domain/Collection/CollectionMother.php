<?php

namespace Appto\Tests\Unit\Shared\Domain\Collection;

use Appto\Tests\Unit\Mother;

class CollectionMother extends Mother
{
    public static function elements(Callable $objectMother, $args, int $count=3)
    {
        $elements = [];
        $i = 0;
        while ($i < $count) {
            $elements[] = call_user_func($objectMother, $args);
            $i++;
        }

        return $elements;
    }

    public static function randomFor(string $collectionFQNS, Callable $objectMother, int $count=10)
    {
        return new $collectionFQNS(self::elements($objectMother, null,$count));
    }
}
