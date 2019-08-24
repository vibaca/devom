<?php

namespace Appto\Tests\Unit\Shared\Domain;

use Appto\Tests\Unit\Mother;

class SimpleValueObjectMother extends Mother
{
    public static function random(Callable $objectMother)
    {
        return call_user_func($objectMother);
    }
}
