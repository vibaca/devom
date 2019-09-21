<?php

namespace Appto\Tests\Unit\Shared\Domain\Identity;

use Appto\Tests\Unit\Mother;

class UuidMother extends Mother
{
    public static function random(string $uuidFQNS)
    {
        return new $uuidFQNS(self::$faker->uuid());
    }
}
